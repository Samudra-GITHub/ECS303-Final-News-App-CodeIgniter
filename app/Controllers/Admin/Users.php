<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

/** Admin only: change the role of an account. */
class Users extends BaseController
{
    public function index()
    {
        helper(['form', 'news']);
        $users = new UserModel();

        if ($this->request->is('post')) {
            $id   = (int) $this->request->getPost('id');
            $role = (string) $this->request->getPost('role');

            if ($id === (int) session()->get('admin_id')) {
                return redirect()->to(base_url('admin/users'))->with('warning', 'You cannot change your own role.');
            }
            if ($users->find($id) && in_array($role, ['reader', 'reporter', 'editor', 'admin'], true)) {
                $users->update($id, ['role' => $role]);
                return redirect()->to(base_url('admin/users'))->with('success', 'Role updated.');
            }
            return redirect()->to(base_url('admin/users'))->with('warning', 'Invalid request.');
        }

        return view('admin/users/index', [
            'adminTitle' => 'Users',
            'rows'       => $users->select('id, name, email, role')->orderBy('name')->findAll(),
        ]);
    }
}
