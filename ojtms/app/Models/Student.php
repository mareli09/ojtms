<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'student_id', 'first_name', 'middle_name', 'last_name',
        'department', 'email', 'contact', 'faculty_id', 'company_id',
        'registration_card_approved_at',
    ];

    protected $casts = [
        'registration_card_approved_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function faculty() { return $this->belongsTo(Faculty::class); }
    public function company() { return $this->belongsTo(Company::class); }
    public function documents() { return $this->hasMany(StudentDocument::class); }
    public function dtrRecords() { return $this->hasMany(DTRRecord::class); }
    public function weeklyReports() { return $this->hasMany(WeeklyReport::class); }
    public function monthlyAppraisals() { return $this->hasMany(MonthlyAppraisal::class); }
    public function incidentReports() { return $this->hasMany(IncidentReport::class); }
    public function reflections() { return $this->hasMany(Reflection::class); }
    public function internship() { return $this->hasOne(Internship::class); }
    public function calendarEntries() { return $this->hasMany(InternshipCalendar::class); }

    // Enhanced submission workflow relationships
    public function registrationCard() { return $this->hasOne(RegistrationCard::class); }
    public function medicalCertificate() { return $this->hasOne(MedicalCertificate::class); }
    public function ojtKitReceipt() { return $this->hasOne(OJTKitReceipt::class); }
    public function waiver() { return $this->hasOne(Waiver::class); }
    public function reports() { return $this->hasMany(ODTReport::class); }

    public function remainingHours()
    {
        $required = 500;
        $rendered = $this->dtrRecords()->sum('hours_rendered');
        return max($required - $rendered, 0);
    }

    public function totalHoursRendered()
    {
        return $this->dtrRecords()->sum('hours_rendered');
    }
}
