<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalCertificate extends Model
{
    protected $fillable = ['student_id', 'date_of_medical', 'file_path', 'status', 'approved_by'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function approvedByFaculty()
    {
        return $this->belongsTo(Faculty::class, 'approved_by');
    }
}
