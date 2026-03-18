<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';

    protected $allowedFields = [
        'first_name',
        'last_name',
        'class_name',
        'gender'
    ];

    protected $useTimestamps = true;

    public function getTotalStudents()
    {
        return $this->countAllResults();
    }



    public function getStudentsByGender()
    {
        return $this->select('gender, COUNT(*) as total')
                    ->groupBy('gender')
                    ->findAll();
    }
}
