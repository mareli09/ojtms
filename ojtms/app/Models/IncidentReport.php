<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentReport extends Model
{
    use HasFactory;

    protected $table = 'incident_reports';

    protected $fillable = [
        'student_id', 'description', 'evidence_path',
        'date_reported', 'status',
    ];

    protected $casts = ['date_reported' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
}
