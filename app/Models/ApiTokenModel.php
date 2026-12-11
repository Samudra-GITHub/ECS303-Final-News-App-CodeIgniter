<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiTokenModel extends Model
{
    protected $table         = 'api_tokens';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'token_hash', 'expires_at'];

    /** Creates a token valid for one day and returns it. Only its hash is saved. */
    public function issue(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $this->insert([
            'user_id'    => $userId,
            'token_hash' => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', time() + DAY),
        ]);

        return $token;
    }

    /** The user who owns the token in an Authorization header, or null. */
    public function userFromHeader(string $header): ?array
    {
        if (!preg_match('/^Bearer\s+([a-f0-9]{64})$/i', $header, $m)) {
            return null;
        }

        return $this->db->table('api_tokens t')
            ->select('u.id, u.name, u.email, u.role')
            ->join('users u', 'u.id = t.user_id')
            ->where('t.token_hash', hash('sha256', $m[1]))
            ->where('t.expires_at >', date('Y-m-d H:i:s'))
            ->get()->getRowArray();
    }

    public function revoke(string $header): void
    {
        $this->where('token_hash', hash('sha256', trim(substr($header, 7))))->delete();
    }
}
