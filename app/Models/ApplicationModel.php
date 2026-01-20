<?php

namespace App\Models;

use CodeIgniter\Model;

class ApplicationModel extends Model
{
    protected $table = 'applications';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'internship_id', 'job_id', 'status'];
    protected $useTimestamps = false;

    // Get application with student details
    public function getApplicationWithStudent($applicationId)
    {
        return $this->select('applications.*, students.name as student_name, students.email as student_email')
                    ->join('students', 'students.id = applications.student_id')
                    ->where('applications.id', $applicationId)
                    ->first();
    }

    // Get all applications for a company with student details
    public function getApplicationsForCompany($companyId)
    {
        return $this->select('applications.*, students.name as student_name, students.email as student_email, internships.title as internship_title, jobs.title as job_title')
                    ->join('students', 'students.id = applications.student_id')
                    ->join('internships', 'internships.id = applications.internship_id', 'left')
                    ->join('jobs', 'jobs.id = applications.job_id', 'left')
                    ->where('internships.company_id', $companyId)
                    ->orWhere('jobs.company_id', $companyId)
                    ->findAll();
    }

    // Get all applications for a student with company details
    public function getApplicationsForStudent($studentId)
    {
        return $this->select('applications.*, internships.title as internship_title, jobs.title as job_title, companies.name as company_name')
                    ->join('internships', 'internships.id = applications.internship_id', 'left')
                    ->join('jobs', 'jobs.id = applications.job_id', 'left')
                    ->join('companies', 'companies.id = COALESCE(internships.company_id, jobs.company_id)', 'left')
                    ->where('applications.student_id', $studentId)
                    ->orderBy('applications.id', 'DESC')
                    ->findAll();
    }

    // Save detailed application data
    public function saveApplicationDetails($applicationId, $details)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('application_details');
        
        $data = [
            'application_id' => $applicationId,
            'full_name' => $details['full_name'],
            'email' => $details['email'],
            'phone' => $details['phone'],
            'location' => $details['location'],
            'university' => $details['university'],
            'degree' => $details['degree'],
            'graduation_year' => $details['graduation_year'],
            'gpa' => $details['gpa'],
            'skills' => $details['skills'],
            'experience' => $details['experience'],
            'availability' => $details['availability'],
            'expected_salary' => $details['expected_salary']
        ];
        
        return $builder->insert($data);
    }

    // Get application details for a specific application
    public function getApplicationDetails($applicationId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('application_details');
        
        return $builder->where('application_id', $applicationId)->get()->getRow();
    }

    // Get all applications with details for admin
    public function getAllApplicationsWithDetails()
    {
        return $this->select('applications.*, students.name as student_name, students.email as student_email, internships.title as internship_title, jobs.title as job_title, companies.name as company_name')
                    ->join('students', 'students.id = applications.student_id')
                    ->join('internships', 'internships.id = applications.internship_id', 'left')
                    ->join('jobs', 'jobs.id = applications.job_id', 'left')
                    ->join('companies', 'companies.id = internships.company_id', 'left')
                    ->orderBy('applications.id', 'DESC')
                    ->findAll();
    }

    // Delete application details
    public function deleteApplicationDetails($applicationId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('application_details');
        
        return $builder->where('application_id', $applicationId)->delete();
    }
}