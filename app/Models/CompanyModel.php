<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'companies';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'password', 'description', 'status'];
    protected $useTimestamps = false;
}