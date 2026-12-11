<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class SetAdminPassword extends BaseCommand
{
    protected $group       = 'Auth';
    protected $name        = 'admin:password';
    protected $description = 'Set or update the password for the admin account.';
    protected $usage       = 'admin:password [email]';

    public function run(array $params)
    {
        $email = $params[0] ?? 'admin@meridian.test';
        CLI::write("Updating password for {$email}", 'yellow');

        $password = CLI::prompt('Enter new password (min 12 characters, with letters and numbers)', null, 'required');
        $again    = CLI::prompt('Confirm new password', null, 'required');

        if ($password !== $again) {
            CLI::error('The two passwords do not match. Nothing changed.');
            return;
        }

        if (strlen($password) < 12 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            CLI::error('Password must be at least 12 characters and contain both letters and numbers. Nothing changed.');
            return;
        }

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        $hash = password_hash($password, PASSWORD_DEFAULT);

        if ($user) {
            $userModel->update($user['id'], ['password' => $hash, 'role' => 'admin']);
            CLI::write('Admin password updated successfully.', 'green');
        } else {
            $userModel->insert([
                'name'     => 'Site Admin',
                'email'    => $email,
                'password' => $hash,
                'role'     => 'admin',
            ]);
            CLI::write('Admin account created successfully.', 'green');
        }
    }
}

