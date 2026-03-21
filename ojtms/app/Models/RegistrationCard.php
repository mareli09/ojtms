<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationCard extends Model
{
    protected $fillable = ['student_id', 'date_enrolled', 'ojt_class_schedule', 'section', 'assigned_faculty_id', 'status', 'approved_by'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function assignedFaculty()
    {
        return $this->belongsTo(Faculty::class, 'assigned_faculty_id');
    }

    public function approvedByFaculty()
    {
        return $this->belongsTo(Faculty::class, 'approved_by');
    }
}
