<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentInfoModel extends Model
{
    /**
     * IMPORTANTE: Base sa screenshot mo (image_a01190.png), 
     * ang pangalan ng table ay 'studentinfo'.
     */
    protected $table            = 'students';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    /**
     * Ang mga fields na ito ay dapat mag-match sa columns ng 'studentinfo' table mo.
     */
    protected $allowedFields    = ['name', 'email', 'course', 'description'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    /**
     * Timestamps configuration
     * Para kusa niyang i-update ang created_at tuwing may bagong student.
     */
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation rules (Optional: Pwede mong lagyan kung gusto mo ng strict checking)
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
}