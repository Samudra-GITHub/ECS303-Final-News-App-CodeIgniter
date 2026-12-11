<?php

namespace App\Controllers\Api\V1;

use App\Models\ApiTokenModel;
use App\Models\UserModel;

class Auth extends BaseApi
{
    public function login()
    {
        // At most 5 tries per minute from one address.
        if (!service('throttler')->check(md5('api-login' . $this->request->getIPAddress()), 5, MINUTE)) {
            return $this->failTooManyRequests('Too many attempts. Please wait a minute.');
        }

        $input    = $this->input();
        $email    = trim((string) ($input['email'] ?? ''));
        $password = (string) ($input['password'] ?? '');

        if ($email === '' || $password === '') {
            return $this->failValidationErrors('Email and password are required.');
        }

        $users = new UserModel();
        $user  = $users->findByEmail($email);

        if (!$user || !$users->verifyPassword($password, $user['password'])) {
            return $this->failUnauthorized('Wrong email or password.');
        }

        return $this->respond([
            'token' => (new ApiTokenModel())->issue((int) $user['id']),
            'user'  => ['id' => (int) $user['id'], 'name' => $user['name'], 'role' => $user['role']],
        ]);
    }

    public function logout()
    {
        (new ApiTokenModel())->revoke($this->request->getHeaderLine('Authorization'));

        return $this->respondDeleted(['message' => 'Logged out.']);
    }
}
