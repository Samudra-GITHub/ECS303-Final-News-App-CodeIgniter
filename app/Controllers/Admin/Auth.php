<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        helper(['form', 'news', 'role']);
        $session = session();

        if ($session->get('admin_id')) {
            return redirect()->to(base_url('admin/articles'));
        }

        $error = '';
        $email = '';

        if ($this->request->is('post')) {
            $email    = trim((string) $this->request->getPost('email'));
            $password = (string) $this->request->getPost('password');

            // Throttling: 5 failed attempts locks for 60 seconds
            $lockedUntil = (int) $session->get('admin_locked_until');
            if (time() < $lockedUntil) {
                $error = 'Too many attempts. Please wait a minute and try again.';
            } elseif ($email === '' || $password === '') {
                $error = 'Enter your email and password.';
            } else {
                $userModel = new UserModel();
                $user      = $userModel->findByEmail($email);

                if ($user && in_array($user['role'], STAFF_ROLES, true) && $userModel->verifyPassword($password, $user['password'])) {
                    $session->regenerate(true);
                    $session->remove(['admin_attempts', 'admin_locked_until']);
                    $session->set([
                        'admin_id'   => (int) $user['id'],
                        'admin_name' => $user['name'],
                        'admin_role' => $user['role'],
                    ]);
                    return redirect()->to(base_url('admin/articles'));
                }

                // Record failure
                $attempts = (int) $session->get('admin_attempts') + 1;
                $session->set('admin_attempts', $attempts);
                if ($attempts >= 5) {
                    $session->set('admin_locked_until', time() + 60);
                    $session->set('admin_attempts', 0);
                }

                $error = 'Wrong email or password.';
            }
        }

        return view('admin/auth/login', [
            'adminTitle' => 'Log in',
            'email'      => $email,
            'error'      => $error,
        ]);
    }

    public function logout()
    {
        if ($this->request->is('post')) {
            $session = session();
            $session->remove(['admin_id', 'admin_name', 'admin_role']);
            $session->regenerate(true);
        }
        return redirect()->to(base_url('admin/login'));
    }
}

