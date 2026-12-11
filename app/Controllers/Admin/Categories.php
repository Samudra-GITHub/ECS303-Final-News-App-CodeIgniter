<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    public function index()
    {
        helper(['form', 'news']);
        $categoryModel = new CategoryModel();

        $errors = [];
        $editId = (int) ($this->request->getGet('edit') ?: 0);
        $name   = '';

        if ($editId > 0) {
            $cat = $categoryModel->find($editId);
            if (!$cat) {
                return redirect()->to(base_url('admin/categories'))->with('warning', 'Category not found.');
            }
            $name = $cat['name'];
        }

        if ($this->request->is('post')) {
            $action = (string) $this->request->getPost('action');

            if ($action === 'delete') {
                $id = (int) $this->request->getPost('id');
                if (!$id) {
                    return redirect()->to(base_url('admin/categories'))->with('warning', 'Category not found.');
                }
                if ($categoryModel->hasArticles($id)) {
                    return redirect()->to(base_url('admin/categories'))->with('danger', 'This category still has articles. Move or delete them first.');
                }
                $categoryModel->delete($id);
                return redirect()->to(base_url('admin/categories'))->with('success', 'Category deleted.');
            }

            // Add or Edit
            $name = trim((string) $this->request->getPost('name'));
            $id   = $action === 'edit' ? (int) $this->request->getPost('id') : 0;

            if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
                $errors[] = 'Category name must be 2 to 100 characters.';
            } else {
                $slugCandidate = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-');
                $builder = $categoryModel->builder()
                    ->groupStart()
                        ->where('name', $name)
                        ->orWhere('slug', $slugCandidate)
                    ->groupEnd();
                if ($id > 0) {
                    $builder->where('id !=', $id);
                }
                if ($builder->countAllResults() > 0) {
                    $errors[] = 'A category with this name already exists.';
                }
            }

            if (empty($errors)) {
                if ($action === 'edit' && $id > 0) {
                    // Slug stays the same so existing links keep working
                    $categoryModel->update($id, ['name' => $name]);
                    return redirect()->to(base_url('admin/categories'))->with('success', 'Category renamed.');
                }

                $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-');
                $slug = $slug !== '' ? $slug : 'category';
                $categoryModel->insert([
                    'name' => $name,
                    'slug' => $slug,
                ]);
                return redirect()->to(base_url('admin/categories'))->with('success', 'Category added.');
            }

            $editId = ($action === 'edit') ? $id : 0;
        }

        $rows = $categoryModel->getCategoriesWithCount();

        return view('admin/categories/index', [
            'adminTitle' => 'Categories',
            'rows'       => $rows,
            'editId'     => $editId,
            'name'       => $name,
            'errors'     => $errors,
        ]);
    }
}

