<?php

namespace App\Models;

use CodeIgniter\Model;

/** Property Custodian (staff) model for authentication and admin staff management. */
class PropertyCustodianModel extends Model
{
    protected $table         = 'property_custodian';
    protected $primaryKey    = 'staff_id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $allowedFields = [
        'first_name',
        'middle_name',
        'last_name',
        'contact_number',
        'email',
        'address',
        'password',
        'status',
    ];
}