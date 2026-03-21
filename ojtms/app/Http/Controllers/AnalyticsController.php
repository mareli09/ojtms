<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Faculty;
use App\Models\RegistrationCard;
use App\Models\ODTReport;
use App\Models\StudentDocument;
use App\Models\IncidentReport;

class AnalyticsController extends Controller
{
    public function index()
    {
        $faculty = $this->getCurrentFaculty();
        $sections = $faculty->sectionAssignments()->pluck('section');
        
        // Get students in faculty's sections
        $studentIds = RegistrationCard::whereIn('section', $sections)->pluck('student_id');
        
        // Statistics
        $totalStudents = RegistrationCard::whereIn('section', $sections)->count();
        $registeredStudents = RegistrationCard::whereIn('section', $sections)
            ->where('status', 'Approved')->count();
        $pendingReports = ODTReport::whereIn('student_id', $studentIds)
            ->where('status', 'Pending')->count();
        $approvedReports = ODTReport::whereIn('student_id', $studentIds)
            ->where('status', 'Approved')->count();
        
        // Reports by type
        $weeklyReports = ODTReport::whereIn('student_id', $studentIds)
            ->where('type', 'Weekly')->count();
        $monthlyReports = ODTReport::whereIn('student_id', $studentIds)
            ->where('type', 'Monthly')->count();
        $moaReports = ODTReport::whereIn('student_id', $studentIds)
            ->where('type', 'MOA')->count();
        
        // Sections
        $assignedSections = $sections->count();
        
        // Documents
        $documentsReview = StudentDocument::whereIn('student_id', $studentIds)
            ->where('status', 'Pending')->count();
        
        // Incidents
        $incidentsOpen = IncidentReport::whereIn('student_id', $studentIds)
            ->where('status', 'Under Review')->count();

        return view('faculty.analytics.index', compact(
            'totalStudents',
            'registeredStudents',
            'pendingReports',
            'approvedReports',
            'weeklyReports',
            'monthlyReports',
            'moaReports',
            'assignedSections',
            'documentsReview',
            'incidentsOpen'
        ));
    }
}
