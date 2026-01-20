<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\CompanyModel;
use App\Models\AdminModel;
use CodeIgniter\Controller;
use CodeIgniter\Validation\Validation;

class Auth extends Controller
{
    protected $validation;

    public function __construct()
    {
        $this->validation = \Config\Services::validation();
    }

    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processLogin()
    {
        // Validate input
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Please provide valid email and password');
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Try to find user in admin, student and company tables
        $user = null;
        $role = null;
        $redirect = null;

        // Check admin first
        $adminModel = new AdminModel();
        $user = $adminModel->getAdminByEmail($email);
        if ($user && $adminModel->verifyPassword($password, $user['password'])) {
            $role = 'admin';
            $redirect = 'admin/dashboard';
        } else {
            $user = null;
        }

        // Check students if admin not found
        if (!$user) {
            $studentModel = new StudentModel();
            $user = $studentModel->where('email', $email)->first();
            if ($user && $user['password'] === $password) {
                $role = 'student';
                $redirect = 'student/dashboard';
            } else {
                $user = null;
            }
        }

        // Check companies if student not found
        if (!$user) {
            $companyModel = new CompanyModel();
            $user = $companyModel->where('email', $email)->first();
            if ($user && $user['password'] === $password) {
                $role = 'company';
                $redirect = 'company/dashboard';
            } else {
                $user = null;
            }
        }

        // Check if user exists and password is correct
        if (!$user) {
            return redirect()->back()->with('error', 'User not found or incorrect password');
        }

        // Check account status (skip for admin)
        if ($role !== 'admin' && isset($user['status']) && $user['status'] !== 'active') {
            return redirect()->back()->with('error', 'Account is blocked. Contact administrator.');
        }

        // Set session data
        session()->set([
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'role' => $role,
            'logged_in' => true,
            'last_activity' => time()
        ]);

        return redirect()->to($redirect);
    }

    public function processRegister()
    {
        // Clear any existing flashdata first
        session()->setFlashdata('error', null);
        session()->setFlashdata('success', null);
        
        // Validate input
        $rules = [
            'name' => 'required|min_length[2]|max_length[255]',
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'role' => 'required|in_list[student,company]'
        ];

        // Manual email uniqueness check
        $email = $this->request->getPost('email');
        $role = $this->request->getPost('role');
        
        // Check if email already exists in student and company tables
        $studentModel = new StudentModel();
        $companyModel = new CompanyModel();
        
        $emailExists = false;
        if ($studentModel->where('email', $email)->first()) {
            $emailExists = true;
        } elseif ($companyModel->where('email', $email)->first()) {
            $emailExists = true;
        }
        
        if ($emailExists) {
            return redirect()->back()->with('error', 'This email is already registered.');
        }

        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password'); // Store as plain text
        $role = $this->request->getPost('role');

        $model = null;
        $data = ['name' => $name, 'email' => $email, 'password' => $password];

        try {
            if ($role == 'company') {
                $model = new CompanyModel();
                $data['description'] = $this->request->getPost('description') ?? '';
            } else {
                $model = new StudentModel();
            }

            if ($model && $model->insert($data)) {
                return redirect()->to('auth/login')->with('success', 'Registration successful! Please login.');
            } else {
                // Get the last database error
                $db = \Config\Database::connect();
                $error = $db->error();
                return redirect()->back()->with('error', 'Database error: ' . $error['message']);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('auth/login')->with('success', 'Logged out successfully');
    }
}