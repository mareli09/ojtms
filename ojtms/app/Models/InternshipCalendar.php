<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternshipCalendar extends Model
{
    use HasFactory;

    protected $table = 'internship_calendar';

    protected $fillable = ['student_id', 'date', 'is_holiday', 'no_report'];

    protected $casts = ['date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
}
