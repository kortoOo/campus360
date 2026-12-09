<?php

namespace App\Models;

use CodeIgniter\Model;

/** Links a parent account to a student's School ID (one parent can have several children). */
class ParentStudentModel extends Model
{
    protected $table         = 'parent_students';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['parent_id', 'student_school_id'];
}