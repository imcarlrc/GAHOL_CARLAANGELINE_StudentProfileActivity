<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiTokenModel extends Model
{
    protected $table            = 'api_tokens';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'token', 'expires_at'];

    // Para sa pag-save ng bagong token
    public function createToken(int $userId, string $token, string $expiresAt)
    {
        return $this->insert([
            'user_id'    => $userId,
            'token'      => $token,
            'expires_at' => $expiresAt
        ]);
    }

    // Para sa pag-delete/revoke ng token
    public function deleteByToken(string $token)
    {
        return $this->where('token', $token)->delete();
    }
}