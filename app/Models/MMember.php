<?php

namespace App\Models;

use CodeIgniter\Model;

class MMember extends Model
{
    protected $table      = 'member';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama',
        'email',
        'password',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
