<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\StudentModel;
use App\Models\CompanyModel;
use App\Models\InternshipModel;
use App\Models\JobModel;
use App\Models\ApplicationModel;
use CodeIgniter\Controller;

class Admin extends Controller
{
    protected function checkAdmin()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }
    }

    public function dashboard()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $studentModel = new StudentModel();
        $companyModel = new CompanyModel();
        $internshipModel = new InternshipModel();
        $jobModel = new JobModel();
        $applicationModel = new ApplicationModel();

        $data['total_students'] = $studentModel->countAll();
        $data['total_companies'] = $companyModel->countAll();
        $data['total_internships'] = $internshipModel->countAll();
        $data['total_jobs'] = $jobModel->countAll();
        $data['total_applications'] = $applicationModel->countAll();

        return view('admin/dashboard', $data);
    }

    public function students()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $studentModel = new StudentModel();
        $data['students'] = $studentModel->findAll();

        return view('admin/students', $data);
    }

    public function companies()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $companyModel = new CompanyModel();
        $data['companies'] = $companyModel->findAll();

        return view('admin/companies', $data);
    }

    public function internships()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $internshipModel = new InternshipModel();
        $companyModel = new CompanyModel();
        
        $internships = $internshipModel->findAll();
        foreach ($internships as &$internship) {
            $company = $companyModel->find($internship['company_id']);
            $internship['company_name'] = $company ? $company['name'] : 'Unknown';
        }

        $data['internships'] = $internships;

        return view('admin/internships', $data);
    }

    public function jobs()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $jobModel = new JobModel();
        $companyModel = new CompanyModel();
        
        $jobs = $jobModel->findAll();
        foreach ($jobs as &$job) {
            $company = $companyModel->find($job['company_id']);
            $job['company_name'] = $company ? $company['name'] : 'Unknown';
        }

        $data['jobs'] = $jobs;

        return view('admin/jobs', $data);
    }

    public function applications()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $applicationModel = new ApplicationModel();
        $studentModel = new StudentModel();
        $companyModel = new CompanyModel();
        
        $applications = $applicationModel->findAll();
        foreach ($applications as &$app) {
            $student = $studentModel->find($app['student_id']);
            $app['student_name'] = $student ? $student['name'] : 'Unknown';
            
            if ($app['internship_id']) {
                $internshipModel = new InternshipModel();
                $internship = $internshipModel->find($app['internship_id']);
                if ($internship) {
                    $company = $companyModel->find($internship['company_id']);
                    $app['opportunity_title'] = $internship['title'];
                    $app['company_name'] = $company ? $company['name'] : 'Unknown';
                }
            } elseif ($app['job_id']) {
                $jobModel = new JobModel();
                $job = $jobModel->find($app['job_id']);
                if ($job) {
                    $company = $companyModel->find($job['company_id']);
                    $app['opportunity_title'] = $job['title'];
                    $app['company_name'] = $company ? $company['name'] : 'Unknown';
                }
            }
        }

        $data['applications'] = $applications;

        return view('admin/applications', $data);
    }

    public function deleteStudent($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $studentModel = new StudentModel();
        if ($studentModel->delete($id)) {
            return redirect()->to('admin/students')->with('success', 'Student deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete student');
        }
    }

    public function deleteCompany($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $companyModel = new CompanyModel();
        if ($companyModel->delete($id)) {
            return redirect()->to('admin/companies')->with('success', 'Company deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete company');
        }
    }

    public function deleteInternship($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $internshipModel = new InternshipModel();
        if ($internshipModel->delete($id)) {
            return redirect()->to('admin/internships')->with('success', 'Internship deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete internship');
        }
    }

    public function deleteJob($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $jobModel = new JobModel();
        if ($jobModel->delete($id)) {
            return redirect()->to('admin/jobs')->with('success', 'Job deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete job');
        }
    }

    public function deleteApplication($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('auth/login');
        }

        $applicationModel = new ApplicationModel();
        if ($applicationModel->delete($id)) {
            return redirect()->to('admin/applications')->with('success', 'Application deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete application');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('auth/login')->with('success', 'Logged out successfully');
    }
}
