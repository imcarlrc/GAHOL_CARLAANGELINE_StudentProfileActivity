<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Point this model to the users table we just updated
    protected $table = 'users';
    protected $primaryKey = 'id';
    
    // Add all the new profile columns so CodeIgniter is allowed to save them
    protected $allowedFields = [
        'fullname', 'username', 'password', 'role', // Existing fields
        'name', 'email', 'student_id', 'course', 
        'year_level', 'section', 'phone', 'address', 'profile_image' // New profile fields
    ];

    /**
     * Hahanapin ang user base sa 'username' column (email ang laman nito)
     * Ginagamit ito ng AuthController line 31
     */
    public function findByEmail(string $email)
    {
        return $this->where('username', $email)->first();
    }

    /**
     * Kunin ang lahat ng students para sa API
     * Depende sa setup mo, karaniwang 'role' number ang ginagamit pahanap.
     */
    public function getStudents()
    {
        // Kung ang '1' ay role para sa student sa database mo:
        return $this->where('role', 1)->findAll();
    }

    /**
     * Kunin ang isang student base sa ID para sa GET /api/v1/students/{id}
     */
    public function getStudentById(int $id)
    {
        return $this->where('id', $id)->first();
    }

    // Add the custom updateProfile method required by your activity
    public function updateProfile(int $userId, array $data): bool
    {
        return $this->update($userId, $data);
    }
}