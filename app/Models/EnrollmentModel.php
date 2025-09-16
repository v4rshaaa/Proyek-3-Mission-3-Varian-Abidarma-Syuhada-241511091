<?php

namespace App\Models;

use CodeIgniter\Model;

class EnrollmentModel extends Model
{
    protected $table = 'enrollments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['mahasiswa_id', 'course_id']; // Ubah user_id menjadi mahasiswa_id
}
