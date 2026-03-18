<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reflection extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'internship_experience', 'problems_encountered',
        'suggestions', 'feedback',
    ];

    public function student() { return $this->belongsTo(Student::class); }
}
