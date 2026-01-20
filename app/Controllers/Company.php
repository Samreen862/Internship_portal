<?php

namespace App\Controllers;

use App\Models\CompanyModel;
use App\Models\InternshipModel;
use App\Models\JobModel;
use App\Models\ApplicationModel;
use App\Models\StudentModel;
use CodeIgniter\Controller;

class Company extends Controller
{
    public function dashboard()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        try {
            $companyModel = new CompanyModel();
            $internshipModel = new InternshipModel();
            $jobModel = new JobModel();
            $applicationModel = new ApplicationModel();

            $company_id = session()->get('user_id');

            $data['internships'] = $internshipModel->where('company_id', $company_id)->findAll();
            $data['jobs'] = $jobModel->where('company_id', $company_id)->findAll();
            
            try {
                $data['applications'] = $applicationModel->getApplicationsForCompany($company_id);
            } catch (\Exception $e) {
                log_message('warning', 'Error loading applications: ' . $e->getMessage());
                $data['applications'] = [];
            }

            return view('company/dashboard', $data);
        } catch (\Throwable $e) {
            log_message('error', 'Dashboard error: ' . $e->getMessage());
            return redirect()->to('auth/login')->with('error', 'Error loading dashboard: ' . $e->getMessage());
        }
    }

    public function postInternship()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        $rules = [
            'title' => 'required|min_length[3]',
            'description' => 'required|min_length[10]',
            'requirements' => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validation failed');
        }

        $internshipModel = new InternshipModel();
        $data = [
            'company_id' => session()->get('user_id'),
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'requirements' => $this->request->getPost('requirements')
        ];

        if ($internshipModel->insert($data)) {
            return redirect()->to('company/dashboard')->with('success', 'Internship posted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to post internship');
        }
    }

    public function postJob()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        $rules = [
            'title' => 'required|min_length[3]',
            'description' => 'required|min_length[10]',
            'requirements' => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validation failed');
        }

        $jobModel = new JobModel();
        $data = [
            'company_id' => session()->get('user_id'),
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'requirements' => $this->request->getPost('requirements')
        ];

        if ($jobModel->insert($data)) {
            return redirect()->to('company/dashboard')->with('success', 'Job posted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to post job');
        }
    }

    public function postOpportunity()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        $rules = [
            'type' => 'required|in_list[internship,job]',
            'title' => 'required|min_length[3]',
            'description' => 'required|min_length[10]',
            'requirements' => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validation failed');
        }

        $type = $this->request->getPost('type');
        $data = [
            'company_id' => session()->get('user_id'),
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'requirements' => $this->request->getPost('requirements')
        ];

        if ($type === 'internship') {
            $internshipModel = new InternshipModel();
            if ($internshipModel->insert($data)) {
                return redirect()->to('company/dashboard')->with('success', 'Internship posted successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to post internship');
            }
        } elseif ($type === 'job') {
            $jobModel = new JobModel();
            if ($jobModel->insert($data)) {
                return redirect()->to('company/dashboard')->with('success', 'Job posted successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to post job');
            }
        }

        return redirect()->back()->with('error', 'Invalid opportunity type');
    }

    public function editInternship($id)
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        try {
            $internshipModel = new InternshipModel();
            $data['internship'] = $internshipModel->find($id);

            if (!$data['internship']) {
                return redirect()->to('company/dashboard')->with('error', 'Internship not found');
            }

            if ($data['internship']['company_id'] != session()->get('user_id')) {
                return redirect()->to('company/dashboard')->with('error', 'Not authorized to edit this internship');
            }

            return view('company/edit_internship', $data);
        } catch (\Throwable $e) {
            log_message('error', 'Edit internship error: ' . $e->getMessage());
            return redirect()->to('company/dashboard')->with('error', 'Error loading internship: ' . $e->getMessage());
        }
    }

    public function updateInternship($id)
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        try {
            $internshipModel = new InternshipModel();
            $internship = $internshipModel->find($id);

            if (!$internship) {
                return redirect()->to('company/dashboard')->with('error', 'Internship not found');
            }

            if ($internship['company_id'] != session()->get('user_id')) {
                return redirect()->to('company/dashboard')->with('error', 'Not authorized to update this internship');
            }

            $data = [
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'requirements' => $this->request->getPost('requirements')
            ];

            if ($internshipModel->update($id, $data)) {
                return redirect()->to('company/dashboard')->with('success', 'Internship updated successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to update internship in database');
            }
        } catch (\Throwable $e) {
            log_message('error', 'Update internship error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating internship: ' . $e->getMessage());
        }
    }

    public function deleteInternship()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        try {
            $id = $this->request->getPost('id');

            if (!$id) {
                return redirect()->to('company/dashboard')->with('error', 'No internship ID provided');
            }

            $internshipModel = new InternshipModel();
            $internship = $internshipModel->find($id);

            if (!$internship) {
                return redirect()->to('company/dashboard')->with('error', 'Internship not found');
            }

            if ($internship['company_id'] != session()->get('user_id')) {
                return redirect()->to('company/dashboard')->with('error', 'Not authorized to delete this internship');
            }

            // Delete related applications first
            $applicationModel = new ApplicationModel();
            $applicationModel->where('internship_id', $id)->delete();

            // Now delete the internship
            if ($internshipModel->delete($id)) {
                return redirect()->to('company/dashboard')->with('success', 'Internship deleted successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to delete internship from database');
            }
        } catch (\Throwable $e) {
            log_message('error', 'Delete internship error: ' . $e->getMessage());
            return redirect()->to('company/dashboard')->with('error', 'Error deleting internship: ' . $e->getMessage());
        }
    }

    public function editJob($id)
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        try {
            $jobModel = new JobModel();
            $data['job'] = $jobModel->find($id);

            if (!$data['job']) {
                return redirect()->to('company/dashboard')->with('error', 'Job not found');
            }

            if ($data['job']['company_id'] != session()->get('user_id')) {
                return redirect()->to('company/dashboard')->with('error', 'Not authorized to edit this job');
            }

            return view('company/edit_job', $data);
        } catch (\Throwable $e) {
            log_message('error', 'Edit job error: ' . $e->getMessage());
            return redirect()->to('company/dashboard')->with('error', 'Error loading job: ' . $e->getMessage());
        }
    }

    public function updateJob($id)
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        try {
            $jobModel = new JobModel();
            $job = $jobModel->find($id);

            if (!$job) {
                return redirect()->to('company/dashboard')->with('error', 'Job not found');
            }

            if ($job['company_id'] != session()->get('user_id')) {
                return redirect()->to('company/dashboard')->with('error', 'Not authorized to update this job');
            }

            $data = [
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'requirements' => $this->request->getPost('requirements')
            ];

            if ($jobModel->update($id, $data)) {
                return redirect()->to('company/dashboard')->with('success', 'Job updated successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to update job in database');
            }
        } catch (\Throwable $e) {
            log_message('error', 'Update job error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating job: ' . $e->getMessage());
        }
    }

    public function deleteJob()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        try {
            $id = $this->request->getPost('id');

            if (!$id) {
                return redirect()->to('company/dashboard')->with('error', 'No job ID provided');
            }

            $jobModel = new JobModel();
            $job = $jobModel->find($id);

            if (!$job) {
                return redirect()->to('company/dashboard')->with('error', 'Job not found');
            }

            if ($job['company_id'] != session()->get('user_id')) {
                return redirect()->to('company/dashboard')->with('error', 'Not authorized to delete this job');
            }

            // Delete related applications first
            $applicationModel = new ApplicationModel();
            $applicationModel->where('job_id', $id)->delete();

            // Now delete the job
            if ($jobModel->delete($id)) {
                return redirect()->to('company/dashboard')->with('success', 'Job deleted successfully');
            } else {
                return redirect()->back()->with('error', 'Failed to delete job from database');
            }
        } catch (\Throwable $e) {
            log_message('error', 'Delete job error: ' . $e->getMessage());
            return redirect()->to('company/dashboard')->with('error', 'Error deleting job: ' . $e->getMessage());
        }
    }

    public function viewApplications()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        $applicationModel = new ApplicationModel();
        $internshipModel = new InternshipModel();
        $jobModel = new JobModel();
        $studentModel = new StudentModel();

        $company_id = session()->get('user_id');

        // Get all internships and jobs for this company
        $internships = $internshipModel->where('company_id', $company_id)->findAll();
        $jobs = $jobModel->where('company_id', $company_id)->findAll();

        $internship_ids = array_column($internships, 'id');
        $job_ids = array_column($jobs, 'id');

        $applications = [];

        if (!empty($internship_ids)) {
            $internship_apps = $applicationModel->whereIn('internship_id', $internship_ids)->findAll();
            $applications = array_merge($applications, $internship_apps);
        }

        if (!empty($job_ids)) {
            $job_apps = $applicationModel->whereIn('job_id', $job_ids)->findAll();
            $applications = array_merge($applications, $job_apps);
        }

        foreach ($applications as &$app) {
            $student = $studentModel->find($app['student_id']);
            $app['student_name'] = $student ? $student['name'] : 'Unknown';
            $app['student_email'] = $student ? $student['email'] : 'Unknown';
        }

        $data['applications'] = $applications;

        return view('company/applications', $data);
    }

    public function updateApplicationStatus($id, $status)
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        $applicationModel = new ApplicationModel();
        $app = $applicationModel->find($id);

        if (!$app) {
            return redirect()->to('company/dashboard')->with('error', 'Application not found');
        }

        if ($applicationModel->update($id, ['status' => $status])) {
            return redirect()->to('company/dashboard')->with('success', 'Application status updated');
        } else {
            return redirect()->to('company/dashboard')->with('error', 'Failed to update status');
        }
    }

    public function deleteApplication($id)
    {
        if (!session()->get('logged_in') || session()->get('role') != 'company') {
            return redirect()->to('auth/login');
        }

        $applicationModel = new ApplicationModel();
        if ($applicationModel->delete($id)) {
            return redirect()->to('company/dashboard')->with('success', 'Application deleted successfully');
        } else {
            return redirect()->to('company/dashboard')->with('error', 'Failed to delete application');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('auth/login')->with('success', 'Logged out successfully');
    }
}
