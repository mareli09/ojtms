<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $table = 'faculty';

    protected $fillable = [
        'user_id', 'faculty_id', 'first_name', 'middle_name', 'last_name',
        'department', 'email', 'contact',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function students() { return $this->hasMany(Student::class); }
    public function sectionAssignments() { return $this->hasMany(FacultySectionAssignment::class); }
    public function documentValidations() { return $this->hasMany(StudentDocument::class, 'validated_by'); }
}
