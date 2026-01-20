<?php

namespace App\Models;

use CodeIgniter\Model;

class JobModel extends Model
{
    protected $table = 'jobs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['company_id', 'title', 'description', 'requirements', 'location', 'salary', 'deadline', 'employment_type', 'status'];
    protected $useTimestamps = false;

    // Get jobs by company
    public function getJobsByCompany($companyId)
    {
        return $this->where('company_id', $companyId)
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }

    // Search jobs
    public function searchJobs($keyword, $companyId = null)
    {
        $builder = $this->like('title', $keyword)
                       ->orLike('description', $keyword)
                       ->orLike('location', $keyword);
        
        if ($companyId) {
            $builder->where('company_id', $companyId);
        }
        
        return $builder->orderBy('id', 'DESC')->findAll();
    }
}
