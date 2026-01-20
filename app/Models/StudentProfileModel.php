<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentProfileModel extends Model
{
    protected $table = 'student_profiles';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'student_id',
        'about',
        'education_institution',
        'education_degree',
        'education_field',
        'education_start_year',
        'education_end_year',
        'experience_position',
        'experience_company',
        'experience_description',
        'experience_start_year',
        'experience_end_year',
        'skills',
        'address',
        'phone',
        'profile_picture'
    ];
    protected $useTimestamps = false;

    /**
     * Get or create profile for student
     */
    public function getOrCreateProfile($student_id)
    {
        try {
            $profile = $this->where('student_id', $student_id)->first();
            
            if (!$profile) {
                // Create empty profile for new student
                $this->insert(['student_id' => $student_id]);
                $profile = $this->where('student_id', $student_id)->first();
            }
            
            return $profile;
        } catch (\Exception $e) {
            // Table doesn't exist yet - return empty profile
            return [];
        }
    }

    /**
     * Update student profile
     */
    public function updateStudentProfile($student_id, $data)
    {
        try {
            $profile = $this->where('student_id', $student_id)->first();
            
            if ($profile) {
                // Update existing profile
                $updated = $this->update($profile['id'], $data);
                if ($updated === false) {
                    log_message('error', 'StudentProfileModel::updateStudentProfile - Update failed for ID ' . $profile['id']);
                    log_message('error', 'Model errors: ' . json_encode($this->errors()));
                }
                return $updated;
            } else {
                // Insert new profile
                $data['student_id'] = $student_id;
                $inserted = $this->insert($data);
                if ($inserted === false) {
                    log_message('error', 'StudentProfileModel::updateStudentProfile - Insert failed for student_id ' . $student_id);
                    log_message('error', 'Model errors: ' . json_encode($this->errors()));
                }
                return $inserted;
            }
        } catch (\Exception $e) {
            log_message('error', 'StudentProfileModel::updateStudentProfile exception - ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return false;
        }
    }
}
