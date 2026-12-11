<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Protects the staff area. With no argument any staff role is allowed;
 * 'adminauth:editor,admin' limits a route to those roles.
 */
class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('role');
        $session = session();
        $id      = $session->get('admin_id');

        // The role is read from the database each time, so a role change applies at once.
        $user = $id ? (new UserModel())->find($id) : null;

        if (!$user || !in_array($user['role'], STAFF_ROLES, true)) {
            $session->remove(['admin_id', 'admin_name', 'admin_role']);
            return redirect()->to(base_url('admin/login'))->with('warning', 'Please log in to access the admin area.');
        }

        $session->set('admin_role', $user['role']);

        if ($arguments && !in_array($user['role'], $arguments, true)) {
            return service('response')->setStatusCode(403)->setBody('403 Forbidden: your role cannot open this page.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
