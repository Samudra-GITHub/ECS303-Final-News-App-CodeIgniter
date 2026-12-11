<?php

namespace App\Controllers\Api\V1;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Articles extends BaseApi
{
    private const PER_PAGE = 6;

    /** GET /api/v1/articles?page=1&category=sports&q=word */
    public function index()
    {
        $model    = new ArticleModel();
        $page     = max(1, (int) $this->request->getGet('page'));
        $category = (string) $this->request->getGet('category');
        $term     = trim((string) $this->request->getGet('q'));

        $rows  = $model->listPublished($category, $term, self::PER_PAGE, ($page - 1) * self::PER_PAGE);
        $total = $model->countPublished($category, $term);

        return $this->respond([
            'data' => $rows,
            'meta' => ['page' => $page, 'per_page' => self::PER_PAGE, 'total' => $total,
                       'pages' => (int) ceil($total / self::PER_PAGE)],
        ]);
    }

    public function show(string $slug)
    {
        $article = (new ArticleModel())->getArticleBySlugOrId($slug);

        return $article ? $this->respond(['data' => $article]) : $this->failNotFound('Article not found.');
    }

    public function create()
    {
        helper('role');
        $user = $this->user();
        if (!in_array($user['role'], STAFF_ROLES, true)) {
            return $this->failForbidden('Only staff can create articles.');
        }

        return $this->save($user, null);
    }

    public function update(int $id)
    {
        helper('role');
        $user    = $this->user();
        $article = (new ArticleModel())->find($id);

        if (!$article) {
            return $this->failNotFound('Article not found.');
        }
        if (!can_edit_article($user, $article)) {
            return $this->failForbidden('You cannot change this article.');
        }

        return $this->save($user, $article);
    }

    public function delete(int $id)
    {
        helper('role');
        $model   = new ArticleModel();
        $article = $model->find($id);

        if (!$article) {
            return $this->failNotFound('Article not found.');
        }
        if (!can_edit_article($this->user(), $article)) {
            return $this->failForbidden('You cannot delete this article.');
        }
        $model->deleteWithImage($article);

        return $this->respondDeleted(['message' => 'Article deleted.']);
    }

    /** Shared by create and update. Fields not sent keep their old value. */
    private function save(array $user, ?array $article)
    {
        $model = new ArticleModel();
        $input = $this->input() + ($article ?? ['status' => 'draft', 'is_breaking' => 0]);
        $data  = [
            'title'       => trim((string) ($input['title'] ?? '')),
            'category_id' => (int) ($input['category_id'] ?? 0),
            'summary'     => trim((string) ($input['summary'] ?? '')),
            'body'        => trim((string) ($input['body'] ?? '')),
            'status'      => ($input['status'] ?? '') === 'published' ? 'published' : 'draft',
            'is_breaking' => empty($input['is_breaking']) ? 0 : 1,
        ];

        if (!is_editor($user['role']) && $data['status'] === 'published') {
            return $this->failForbidden('Only an editor or admin can publish.');
        }

        $errors = $model->inputErrors($data);
        if ($errors) {
            return $this->failValidationErrors($errors);
        }

        $data['slug'] = $model->makeUniqueSlug($data['title'], $article ? (int) $article['id'] : null);
        if ($data['status'] === 'published' && empty($article['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        if ($article) {
            $model->update($article['id'], $data);
            return $this->respond(['data' => $model->find($article['id'])]);
        }

        $category        = (new CategoryModel())->find($data['category_id']);
        $picture         = 'assets/img/' . $category['slug'] . '-1.svg';
        $data['image']     = is_file(FCPATH . $picture) ? $picture : 'assets/img/world-1.svg';
        $data['author_id'] = (int) $user['id'];
        $id                = $model->insert($data, true);

        return $this->respondCreated(['data' => $model->find($id)]);
    }
}
