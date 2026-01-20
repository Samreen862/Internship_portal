<?php

namespace App\Models;

use CodeIgniter\Model;

class InternshipModel extends Model
{
    protected $table = 'internships';
    protected $primaryKey = 'id';
    protected $allowedFields = ['company_id', 'title', 'description', 'requirements', 'location', 'duration', 'stipend', 'deadline', 'status'];
    protected $useTimestamps = false;

    // Get internships by company
    public function getInternshipsByCompany($companyId)
    {
        return $this->where('company_id', $companyId)
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }

    // Search internships
    public function searchInternships($keyword, $companyId = null)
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
