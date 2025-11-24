<?php
namespace App\Models;
use CodeIgniter\Model;

class MLogin extends Model
{
    protected $table = 'member_token'; // HARUS login, bukan member
    protected $primaryKey = 'id'; // sesuaikan dengan primary key tabel login
    protected $allowedFields = ['member_id', 'auth_key'];
}