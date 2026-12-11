<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        helper(['form', 'news']);
        $session = session();

        if ($session->get('user_id')) {
            return redirect()->to(base_url('/'));
        }

        $error = '';
        $email = '';

        if ($this->request->is('post')) {
            $email    = trim((string) $this->request->getPost('email'));
            $password = (string) $this->request->getPost('password');

            // Throttling: 5 failed attempts locks for 60 seconds
            $lockedUntil = (int) $session->get('login_locked_until');
            if (time() < $lockedUntil) {
                $error = 'Too many attempts. Please wait a minute and try again.';
            } elseif ($email === '' || $password === '') {
                $error = 'Enter your email and password.';
            } else {
                $userModel = new UserModel();
                $user      = $userModel->findByEmail($email);

                if ($user && $userModel->verifyPassword($password, $user['password'])) {
                    $session->regenerate(true);
                    $session->remove(['login_attempts', 'login_locked_until']);
                    $session->set([
                        'user_id'   => (int) $user['id'],
                        'user_name' => $user['name'],
                    ]);
                    return redirect()->to(base_url('/'));
                }

                // Record failure
                $attempts = (int) $session->get('login_attempts') + 1;
                $session->set('login_attempts', $attempts);
                if ($attempts >= 5) {
                    $session->set('login_locked_until', time() + 60);
                    $session->set('login_attempts', 0);
                }

                $error = 'Wrong email or password.';
            }
        }

        return view('auth/login', [
            'pageTitle' => 'Log in — ' . SITE_NAME,
            'email'     => $email,
            'error'     => $error,
        ]);
    }

    public function signup()
    {
        helper(['form', 'news']);
        $session = session();

        if ($session->get('user_id')) {
            return redirect()->to(base_url('/'));
        }

        $values = ['name' => '', 'email' => ''];
        $errors = [];

        if ($this->request->is('post')) {
            $values['name']   = trim((string) $this->request->getPost('name'));
            $values['email']  = trim((string) $this->request->getPost('email'));
            $password         = (string) $this->request->getPost('password');
            $confirmPassword  = (string) $this->request->getPost('confirm_password');

            if (mb_strlen($values['name']) < 2 || mb_strlen($values['name']) > 100) {
                $errors['name'] = 'Name must be 2 to 100 characters.';
            }
            if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($values['email']) > 150) {
                $errors['email'] = 'Enter a valid email address.';
            }
            if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
                $errors['password'] = 'Password must be at least 8 characters and include a letter and a number.';
            }
            if ($password !== $confirmPassword) {
                $errors['confirm_password'] = 'The two passwords do not match.';
            }

            if (!isset($errors['email'])) {
                $userModel = new UserModel();
                if ($userModel->findByEmail($values['email'])) {
                    $errors['email'] = 'An account with this email already exists. Try logging in.';
                }
            }

            if (empty($errors)) {
                $userModel = new UserModel();
                try {
                    $userModel->registerReader($values['name'], $values['email'], $password);
                    return redirect()->to(base_url('login'))->with('success', 'Account created. You can now log in.');
                } catch (\Exception $e) {
                    $errors['email'] = 'Could not create the account. Please try again.';
                }
            }
        }

        return view('auth/signup', [
            'pageTitle' => 'Sign up — ' . SITE_NAME,
            'values'    => $values,
            'errors'    => $errors,
        ]);
    }

    public function logout()
    {
        if ($this->request->is('post')) {
            $session = session();
            $session->remove(['user_id', 'user_name']);
            $session->regenerate(true);
        }
        return redirect()->to(base_url('/'));
    }
}

