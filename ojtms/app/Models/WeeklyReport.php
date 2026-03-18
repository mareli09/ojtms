<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyReport extends Model
{
    use HasFactory;

    protected $table = 'weekly_reports';

    protected $fillable = ['student_id', 'file_path', 'status', 'validated_by'];

    public function student() { return $this->belongsTo(Student::class); }
    public function validator() { return $this->belongsTo(Faculty::class, 'validated_by'); }
}
