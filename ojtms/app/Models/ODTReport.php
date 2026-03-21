<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ODTReport extends Model
{
    protected $table = 'odt_reports';
    protected $fillable = ['student_id', 'type', 'file_path', 'remarks', 'status', 'editable', 'approved_by'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function approvedByFaculty()
    {
        return $this->belongsTo(Faculty::class, 'approved_by');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}
