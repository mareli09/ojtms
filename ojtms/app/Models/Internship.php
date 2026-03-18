<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Internship extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'start_date', 'end_date',
        'include_weekends', 'exclude_weekends', 'holidays', 'no_report_days',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'holidays' => 'array',
        'no_report_days' => 'array',
    ];

    public function student() { return $this->belongsTo(Student::class); }
}
