<?php

namespace App\Controllers;

use App\Models\InternshipModel;
use App\Models\JobModel;
use App\Models\ApplicationModel;
use App\Models\CompanyModel;
use App\Models\StudentProfileModel;
use CodeIgniter\Controller;

class Student extends Controller
{
    public function dashboard()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'student') {
            return redirect()->to('auth/login');
        }

        $internshipModel = new InternshipModel();
        $jobModel = new JobModel();
        $applicationModel = new ApplicationModel();
        $companyModel = new CompanyModel();
        $profileModel = new StudentProfileModel();

        $userId = session()->get('user_id');
        
        $data['internships'] = $internshipModel->findAll();
        $data['jobs'] = $jobModel->findAll();
        $data['applications'] = $applicationModel->getApplicationsForStudent($userId);
        $data['companies'] = $companyModel->findAll();
        
        // Fetch or create student profile from database
        try {
            $data['profile'] = $profileModel->getOrCreateProfile($userId);
        } catch (\Exception $e) {
            // Table doesn't exist yet - use empty profile
            $data['profile'] = [];
        }
        
        // Ensure profile is array (not object)
        if (is_object($data['profile'])) {
            $data['profile'] = (array) $data['profile'];
        }
        if (!is_array($data['profile'])) {
            $data['profile'] = [];
        }

        return view('student/dashboard', $data);
    }

    public function companies()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'student') {
            return redirect()->to('auth/login');
        }

        $companyModel = new CompanyModel();
        $data['companies'] = $companyModel->findAll();

        return view('student/companies', $data);
    }

    public function companyDetails($id)
    {
        if (!session()->get('logged_in') || session()->get('role') != 'student') {
            return redirect()->to('auth/login');
        }

        $companyModel = new CompanyModel();
        $internshipModel = new InternshipModel();
        $jobModel = new JobModel();

        $data['company'] = $companyModel->find($id);
        $data['internships'] = $internshipModel->where('company_id', $id)->findAll();
        $data['jobs'] = $jobModel->where('company_id', $id)->findAll();

        return view('student/company-details', $data);
    }

    public function apply($type, $id)
    {
        if (!session()->get('logged_in') || session()->get('role') != 'student') {
            return redirect()->to('auth/login');
        }

        $internshipModel = new InternshipModel();
        $jobModel = new JobModel();
        $companyModel = new CompanyModel();

        $data = [];

        if ($type == 'internship') {
            $opportunity = $internshipModel->find($id);
            if (!$opportunity) {
                return redirect()->to('student/dashboard')->with('error', 'Internship not found');
            }
            $data['internship'] = $opportunity;
            $data['company'] = $companyModel->find($opportunity['company_id']);
        } else if ($type == 'job') {
            $opportunity = $jobModel->find($id);
            if (!$opportunity) {
                return redirect()->to('student/dashboard')->with('error', 'Job not found');
            }
            $data['job'] = $opportunity;
            $data['company'] = $companyModel->find($opportunity['company_id']);
        } else {
            return redirect()->to('student/dashboard')->with('error', 'Invalid opportunity type');
        }

        $data['type'] = $type;
        $data['opportunity_id'] = $id;

        return view('student/apply-form', $data);
    }

    public function submitApplication()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'student') {
            return redirect()->to('auth/login');
        }

        $applicationModel = new ApplicationModel();
        
        // Validate input
        $validation = $this->validate([
            'full_name' => 'required',
            'email' => 'required|valid_email',
            'phone' => 'required',
            'location' => 'required',
            'university' => 'required',
            'degree' => 'required',
            'graduation_year' => 'required',
            'skills' => 'required',
            'availability' => 'required'
        ]);

        if (!$validation) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'student_id' => session()->get('user_id'),
            'status' => 'pending'
        ];

        $type = $this->request->getPost('type');
        $opportunityId = $this->request->getPost('opportunity_id');

        if ($type == 'internship') {
            $data['internship_id'] = $opportunityId;
        } else {
            $data['job_id'] = $opportunityId;
        }

        try {
            // Debug: Log received data
            log_message('debug', 'Form data received: ' . print_r($this->request->getPost(), true));
            
            // First, save basic application
            if ($applicationModel->insert($data)) {
                $applicationId = $applicationModel->getInsertID();
                
                // Now save detailed application data
                $details = [
                    'full_name' => $this->request->getPost('full_name'),
                    'email' => $this->request->getPost('email'),
                    'phone' => $this->request->getPost('phone'),
                    'location' => $this->request->getPost('location'),
                    'university' => $this->request->getPost('university'),
                    'degree' => $this->request->getPost('degree'),
                    'graduation_year' => $this->request->getPost('graduation_year'),
                    'gpa' => $this->request->getPost('gpa'),
                    'skills' => $this->request->getPost('skills'),
                    'experience' => $this->request->getPost('experience'),
                    'availability' => $this->request->getPost('availability'),
                    'expected_salary' => $this->request->getPost('expected_salary')
                ];
                
                if ($applicationModel->saveApplicationDetails($applicationId, $details)) {
                    return redirect()->to('student/dashboard')->with('success', 'Application submitted successfully!');
                } else {
                    log_message('error', 'Failed to save application details');
                    return redirect()->back()->with('error', 'Failed to save application details. Please try again.');
                }
            } else {
                log_message('error', 'Database insert failed. Data: ' . print_r($data, true));
                return redirect()->back()->with('error', 'Failed to submit application. Please try again.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Database exception: ' . $e->getMessage());
            log_message('error', 'Data being inserted: ' . print_r($data, true));
            return redirect()->back()->with('error', 'An error occurred. Please try again.');
        }
    }

    /**
     * Save/Update student profile
     */
    public function saveProfile()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'student') {
            return $this->response->setJSON(['success' => false, 'error' => 'Unauthorized']);
        }

        try {
            $profileModel = new StudentProfileModel();
            $userId = session()->get('user_id');

            $profileData = [
                'about' => $this->request->getPost('about') ?? '',
                'education_institution' => $this->request->getPost('education_institution') ?? '',
                'education_degree' => $this->request->getPost('education_degree') ?? '',
                'education_field' => $this->request->getPost('education_field') ?? '',
                'education_start_year' => $this->request->getPost('education_start_year') ?: null,
                'education_end_year' => $this->request->getPost('education_end_year') ?: null,
                'experience_position' => $this->request->getPost('experience_position') ?? '',
                'experience_company' => $this->request->getPost('experience_company') ?? '',
                'experience_description' => $this->request->getPost('experience_description') ?? '',
                'experience_start_year' => $this->request->getPost('experience_start_year') ?: null,
                'experience_end_year' => $this->request->getPost('experience_end_year') ?: null,
                'skills' => $this->request->getPost('skills') ?? '',
                'address' => $this->request->getPost('address') ?? '',
                'phone' => $this->request->getPost('phone') ?? ''
            ];

            $result = $profileModel->updateStudentProfile($userId, $profileData);

            if ($result !== false) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Profile updated successfully'
                ]);
            } else {
                $error = $profileModel->errors() ? implode(', ', $profileModel->errors()) : 'Database error';
                log_message('error', 'Profile update failed for user ' . $userId . ': ' . $error);
                return $this->response->setJSON([
                    'success' => false,
                    'error' => $error
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'saveProfile exception: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Exception: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get profile as JSON
     */
    public function getProfileJson()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'student') {
            return $this->response->setJSON(['error' => 'Unauthorized']);
        }

        $profileModel = new StudentProfileModel();
        $userId = session()->get('user_id');
        $profile = $profileModel->getOrCreateProfile($userId);

        return $this->response->setJSON($profile);
    }
}
