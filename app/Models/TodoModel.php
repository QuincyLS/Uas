<?php

namespace App\Models;

use CodeIgniter\Model;

class TodoModel extends Model
{
    protected $table            = 'todos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = ['user_id', 'title', 'description', 'is_done'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';

    protected $validationRules = [
        'title' => 'required|min_length[3]|max_length[255]',
    ];

    public function getForUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function findForUser(int $id, int $userId)
    {
        return $this->where('id', $id)
            ->where('user_id', $userId)
            ->first();
    }
}