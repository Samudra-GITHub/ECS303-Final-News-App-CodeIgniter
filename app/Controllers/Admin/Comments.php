<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommentModel;

/** Comment moderation (editors and admins). */
class Comments extends BaseController
{
    public function index()
    {
        helper(['form', 'news']);
        $comments = new CommentModel();

        if ($this->request->is('post')) {
            $id     = (int) $this->request->getPost('id');
            $action = (string) $this->request->getPost('action');

            if ($id && in_array($action, ['approved', 'rejected'], true)) {
                $comments->update($id, ['status' => $action]);
            } elseif ($id && $action === 'delete') {
                $comments->delete($id);
            }

            return redirect()->to(base_url('admin/comments'))->with('success', 'Comment updated.');
        }

        return view('admin/comments/index', ['adminTitle' => 'Comments', 'rows' => $comments->forModeration()]);
    }
}
