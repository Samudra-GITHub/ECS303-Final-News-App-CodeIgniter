<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Articles extends BaseController
{
    private const PER_PAGE = 12;

    public function index(): string
    {
        helper(['form', 'news', 'role']);

        // Reporters see only their own articles.
        $authorId     = is_editor((string) session()->get('admin_role')) ? null : (int) session()->get('admin_id');
        $articleModel = new ArticleModel();
        $counts       = $articleModel->getAdminCounts($authorId);

        $total = $counts['total'];
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page  = min($pages, max(1, (int) ($this->request->getGet('page') ?? 1)));

        $rows = $articleModel->getAdminArticles(self::PER_PAGE, ($page - 1) * self::PER_PAGE, $authorId);

        return view('admin/articles/index', [
            'adminTitle' => 'Dashboard',
            'rows'       => $rows,
            'total'      => $total,
            'published'  => $counts['published'],
            'drafts'     => $counts['drafts'],
            'page'       => $page,
            'pages'      => $pages,
        ]);
    }

    public function form(?int $id = null)
    {
        helper(['form', 'news', 'role']);
        $user = $this->staffUser();

        $articleId = $id ?? (int) ($this->request->getGet('id') ?: $this->request->getPost('id'));
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();

        $article = null;
        if ($articleId) {
            $article = $articleModel->find($articleId);
            if (!$article) {
                return redirect()->to(base_url('admin/articles'))->with('warning', 'Article not found.');
            }
            if (!can_edit_article($user, $article)) {
                return $this->denied();
            }
        }

        $categoryRows = $categoryModel->orderBy('name', 'ASC')->findAll();

        $old = [
            'title'       => $article['title'] ?? '',
            'category_id' => $article['category_id'] ?? '',
            'summary'     => $article['summary'] ?? '',
            'body'        => $article['body'] ?? '',
            'status'      => $article['status'] ?? 'draft',
            'is_breaking' => $article['is_breaking'] ?? 0,
        ];
        $errors = [];

        if ($this->request->is('post')) {
            $old['title']       = trim((string) $this->request->getPost('title'));
            $old['category_id'] = (int) $this->request->getPost('category_id');
            $old['summary']     = trim((string) $this->request->getPost('summary'));
            $old['body']        = trim((string) $this->request->getPost('body'));
            $old['status']      = $this->request->getPost('status') === 'published' ? 'published' : 'draft';
            $old['is_breaking'] = $this->request->getPost('is_breaking') ? 1 : 0;

            if (!is_editor($user['role'])) {
                $old['status'] = 'draft'; // reporters cannot publish
            }

            // Server-side validation
            $errors = $articleModel->inputErrors($old);

            // Image upload handling (JPG, PNG, WebP, max 2 MB)
            $imagePath = $article['image'] ?? null;
            $file = $this->request->getFile('image');

            if ($file && $file->isValid() && !$file->hasMoved()) {
                $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getTempName());

                if ($file->getSize() > 2 * 1024 * 1024) {
                    $errors['image'] = 'Upload failed or file is larger than 2 MB.';
                } elseif (!isset($allowed[$mime])) {
                    $errors['image'] = 'Only JPG, PNG or WebP images are allowed.';
                } elseif (empty($errors)) {
                    $uploadsDir = FCPATH . 'uploads';
                    if (!is_dir($uploadsDir)) {
                        mkdir($uploadsDir, 0755, true);
                    }
                    $newName = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
                    $file->move($uploadsDir, $newName);
                    $newImagePath = 'uploads/' . $newName;

                    // Remove old uploaded image if present
                    if ($imagePath && str_starts_with($imagePath, 'uploads/') && is_file(FCPATH . $imagePath)) {
                        @unlink(FCPATH . $imagePath);
                    }
                    $imagePath = $newImagePath;
                }
            } elseif ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                $errors['image'] = 'Upload error: ' . $file->getErrorString();
            }

            if (empty($errors)) {
                if (!$imagePath) {
                    $cat = $categoryModel->find($old['category_id']);
                    $catSlug = $cat['slug'] ?? 'world';
                    $imagePath = 'assets/img/' . $catSlug . '-1.svg';
                }

                $slug = $articleModel->makeUniqueSlug($old['title'], $articleId ?: null);

                $data = [
                    'category_id' => $old['category_id'],
                    'title'       => $old['title'],
                    'slug'        => $slug,
                    'summary'     => $old['summary'],
                    'body'        => $old['body'],
                    'image'       => $imagePath,
                    'status'      => $old['status'],
                    'is_breaking' => $old['is_breaking'],
                ];

                if ($articleId) {
                    if ($old['status'] === 'published' && empty($article['published_at'])) {
                        $data['published_at'] = date('Y-m-d H:i:s');
                    }
                    $articleModel->update($articleId, $data);
                    return redirect()->to(base_url('admin/articles'))->with('success', 'Article updated.');
                }

                $data['author_id']    = (int) session()->get('admin_id');
                $data['published_at'] = ($old['status'] === 'published') ? date('Y-m-d H:i:s') : null;
                $articleModel->insert($data);
                return redirect()->to(base_url('admin/articles'))->with('success', 'Article created.');
            }
        }

        return view('admin/articles/form', [
            'adminTitle'   => $articleId ? 'Edit article' : 'New article',
            'article'      => $article,
            'categoryRows' => $categoryRows,
            'old'          => $old,
            'errors'       => $errors,
            'articleId'    => $articleId,
        ]);
    }

    public function toggle()
    {
        helper('role');
        if ($this->request->is('post')) {
            $id = (int) $this->request->getPost('id');
            $articleModel = new ArticleModel();
            $article = $articleModel->find($id);

            if ($article && is_editor((string) session()->get('admin_role'))) {
                $newStatus = ($article['status'] === 'published') ? 'draft' : 'published';
                $data = ['status' => $newStatus];
                if ($newStatus === 'published' && empty($article['published_at'])) {
                    $data['published_at'] = date('Y-m-d H:i:s');
                }
                $articleModel->update($id, $data);
                session()->setFlashdata('success', 'Article status updated.');
            }
        }

        $page = (int) ($this->request->getPost('page') ?? 1);
        return redirect()->to(base_url('admin/articles?page=' . max(1, $page)));
    }

    public function delete()
    {
        if ($this->request->is('post')) {
            $id = (int) $this->request->getPost('id');
            $articleModel = new ArticleModel();
            $article = $articleModel->find($id);

            if ($article) {
                helper('role');
                if (!can_edit_article($this->staffUser(), $article)) {
                    return $this->denied();
                }
                $articleModel->deleteWithImage($article);
                return redirect()->to(base_url('admin/articles'))->with('success', 'Article deleted.');
            }
            return redirect()->to(base_url('admin/articles'))->with('warning', 'Article not found.');
        }

        return redirect()->to(base_url('admin/articles'));
    }

    private function staffUser(): array
    {
        return ['id' => (int) session()->get('admin_id'), 'role' => (string) session()->get('admin_role')];
    }

    private function denied()
    {
        return $this->response->setStatusCode(403)->setBody('403 Forbidden: you cannot change this article.');
    }
}
