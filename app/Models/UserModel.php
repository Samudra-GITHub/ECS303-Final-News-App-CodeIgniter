<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'email',
        'password',
        'role',
    ];

    // Dates
    protected $useTimestamps = false;

    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?array
    {
        return $this->where('email', trim($email))->first();
    }

    /**
     * Verify password hash (fully compatible with standard PHP password_hash / password_verify).
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Create a new reader account.
     * Role is strictly enforced as 'reader'.
     */
    public function registerReader(string $name, string $email, string $password): int
    {
        $data = [
            'name'     => trim($name),
            'email'    => trim($email),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => 'reader',
        ];

        return (int) $this->insert($data, true);
    }
}

