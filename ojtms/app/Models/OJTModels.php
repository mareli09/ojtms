<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DTRRecord extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'date_worked', 'hours_rendered', 'file_path'];

    protected $casts = ['date_worked' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
}

class WeeklyReport extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'file_path', 'status', 'validated_by'];

    public function student() { return $this->belongsTo(Student::class); }
    public function validator() { return $this->belongsTo(Faculty::class, 'validated_by'); }
}

class MonthlyAppraisal extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'file_path', 'status', 'validated_by'];

    public function student() { return $this->belongsTo(Student::class); }
    public function validator() { return $this->belongsTo(Faculty::class, 'validated_by'); }
}

class InternshipCalendar extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'date', 'is_holiday', 'no_report'];

    protected $casts = ['date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
}

class IncidentReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'description', 'evidence_path',
        'date_reported', 'status',
    ];

    protected $casts = ['date_reported' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
}

class Reflection extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'internship_experience', 'problems_encountered',
        'suggestions', 'feedback',
    ];

    public function student() { return $this->belongsTo(Student::class); }
}

class AIAnalytics extends Model
{
    use HasFactory;

    protected $fillable = ['input_data', 'summary'];
}

class ChatbotLog extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'question', 'answer'];

    public function user() { return $this->belongsTo(User::class); }
}
