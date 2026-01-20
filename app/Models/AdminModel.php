<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'password'];
    protected $useTimestamps = false;
    
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[255]',
        'email' => 'required|valid_email|is_unique[admin.email,id,{id}]',
        'password' => 'required|min_length[6]'
    ];
    
    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email is already registered as admin.',
        ],
        'password' => [
            'min_length' => 'Password must be at least 6 characters long.',
        ]
    ];
    
    // Hash password before saving
    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    // Verify password
    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }
    
    // Get admin by email
    public function getAdminByEmail($email)
    {
        return $this->where('email', $email)->first();
    }
    
    // Get admin statistics
    public function getAdminStats()
    {
        return [
            'total_admins' => $this->countAll(),
        ];
    }
}