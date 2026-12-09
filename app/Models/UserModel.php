<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'first_name', 'middle_name', 'last_name', 'gender',
        'school_id', 'email', 'parent_mobile', 'role', 'password',
    ];
}