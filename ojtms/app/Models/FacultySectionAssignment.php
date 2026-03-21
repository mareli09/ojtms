<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacultySectionAssignment extends Model
{
    protected $table = 'faculty_section_assignments';
    protected $fillable = ['faculty_id', 'section'];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function students()
    {
        return RegistrationCard::where('section', $this->section)->get();
    }
}
