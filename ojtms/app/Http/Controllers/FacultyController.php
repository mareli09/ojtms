<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Student;
use App\Models\StudentDocument;
use App\Models\IncidentReport;
use App\Models\RegistrationCard;
use App\Models\FacultySectionAssignment;
use App\Models\ODTReport;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function dashboard()
    {
        $faculty = $this->getCurrentFaculty();
        $sections = $faculty->sectionAssignments()->pluck('section');
        $students = RegistrationCard::whereIn('section', $sections)->count();
        
        // Count pending documents
        $studentIds = RegistrationCard::whereIn('section', $sections)->pluck('student_id');
        $pendingDocuments = StudentDocument::whereIn('student_id', $studentIds)
            ->where('status', 'Pending')->count();
        
        // Count pending incidents
        $pendingIncidents = IncidentReport::whereIn('student_id', $studentIds)
            ->where('status', 'Under Review')->count();

        return view('faculty.dashboard', compact('students', 'pendingDocuments', 'pendingIncidents'));
    }

    // Section Management
    public function sectionsShow()
    {
        $faculty = $this->getCurrentFaculty();
        $assignedSections = $faculty->sectionAssignments()->get();
        $allSections = RegistrationCard::distinct()->pluck('section');
        $availableSections = $allSections->diff($assignedSections->pluck('section'));
        return view('faculty.sections.index', compact('assignedSections', 'availableSections'));
    }

    public function tagSection(Request $request)
    {
        $faculty = $this->getCurrentFaculty();
        $request->validate(['section' => 'required|string']);

        // Check if already assigned to another faculty
        $existing = FacultySectionAssignment::where('section', $request->section)->first();
        if ($existing && $existing->faculty_id !== $faculty->id) {
            return back()->with('error', 'This section is already assigned to another faculty.');
        }

        // Tag section
        FacultySectionAssignment::firstOrCreate([
            'faculty_id' => $faculty->id,
            'section' => $request->section,
        ]);

        return back()->with('success', 'Section tagged successfully.');
    }

    public function untagSection($section)
    {
        $faculty = $this->getCurrentFaculty();
        FacultySectionAssignment::where('faculty_id', $faculty->id)
            ->where('section', $section)
            ->delete();
        return back()->with('success', 'Section untagged.');
    }

    // Section Students
    public function sectionStudents($section)
    {
        $faculty = $this->getCurrentFaculty();
        $assignment = FacultySectionAssignment::where('faculty_id', $faculty->id)
            ->where('section', $section)
            ->first();
        
        if (!$assignment) {
            abort(403, 'You are not assigned to this section.');
        }

        $students = RegistrationCard::where('section', $section)
            ->with('student')
            ->paginate(15);
        
        return view('faculty.sections.students', compact('section', 'students'));
    }

    public function students()
    {
        $faculty = $this->getCurrentFaculty();
        $sections = $faculty->sectionAssignments()->pluck('section');
        $students = RegistrationCard::whereIn('section', $sections)->with('student')->paginate(10);
        return view('faculty.students.index', compact('students'));
    }

    public function showStudent($id)
    {
        $student = Student::findOrFail($id);
        $registration = $student->registrationCard;
        
        if (!$registration) {
            abort(404, 'Student registration not found.');
        }

        $faculty = $this->getCurrentFaculty();
        $assignment = FacultySectionAssignment::where('faculty_id', $faculty->id)
            ->where('section', $registration->section)
            ->first();
        
        if (!$assignment) {
            abort(403, 'Unauthorized access to this student.');
        }

        return view('faculty.students.show', compact('student', 'registration'));
    }

    // Approve Submissions
    public function approvalsIndex()
    {
        $faculty = $this->getCurrentFaculty();
        $sections = $faculty->sectionAssignments()->pluck('section');
        
        $pendingRegistrations = RegistrationCard::whereIn('section', $sections)
            ->where('status', 'Pending')
            ->with('student')
            ->get();
        $approvedRegistrations = RegistrationCard::whereIn('section', $sections)
            ->where('status', 'Approved')
            ->with('student')
            ->get();
        $rejectedRegistrations = RegistrationCard::whereIn('section', $sections)
            ->where('status', 'Rejected')
            ->with('student')
            ->get();
            
        return view('faculty.approvals.registrations', compact('pendingRegistrations', 'approvedRegistrations', 'rejectedRegistrations'));
    }

    public function approveRegistration(RegistrationCard $registration)
    {
        $faculty = $this->getCurrentFaculty();
        $assignment = FacultySectionAssignment::where('faculty_id', $faculty->id)
            ->where('section', $registration->section)
            ->first();
        
        if (!$assignment) {
            abort(403);
        }

        $registration->update([
            'status' => 'Approved',
            'approved_by' => $faculty->id,
        ]);

        return back()->with('success', 'Registration approved.');
    }

    public function rejectRegistration(RegistrationCard $registration)
    {
        $faculty = $this->getCurrentFaculty();
        $registration->update(['status' => 'Rejected']);
        return back()->with('success', 'Registration rejected.');
    }

    public function documentsIndex()
    {
        $faculty = $this->getCurrentFaculty();
        $documents = StudentDocument::whereIn('student_id', $faculty->students()->pluck('id'))
            ->with('student', 'documentType')
            ->paginate(15);
        return view('faculty.documents.index', compact('documents'));
    }

    public function approveDocument(StudentDocument $document)
    {
        $faculty = $this->getCurrentFaculty();
        $document->update([
            'status' => 'Approved',
            'validated_by' => $faculty->id,
            'locked' => false,
        ]);
        return back()->with('success', 'Document approved.');
    }

    public function rejectDocument(StudentDocument $document)
    {
        $faculty = $this->getCurrentFaculty();
        $document->update([
            'status' => 'Rejected',
            'validated_by' => $faculty->id,
        ]);
        return back()->with('success', 'Document rejected.');
    }

    public function unlockDocument(StudentDocument $document)
    {
        $document->update(['locked' => false]);
        return back()->with('success', 'Document unlocked for resubmission.');
    }

    public function reportsApprovalIndex(Request $request)
    {
        $faculty = $this->getCurrentFaculty();
        $sections = $faculty->sectionAssignments()->pluck('section');
        
        $query = ODTReport::whereIn('student_id', RegistrationCard::whereIn('section', $sections)->pluck('student_id'))
            ->with('student');
        
        // Filter by type if requested
        if ($request->get('type')) {
            $query->where('type', $request->get('type'));
        }
        
        $allReports = $query->get();
        $weeklyReports = $query->where('type', 'Weekly')->get();
        $monthlyReports = $query->where('type', 'Monthly')->get();
        $moaReports = $query->where('type', 'MOA')->get();
        
        $pendingReports = $query->where('status', 'Pending')->get();
        $approvedReports = $query->where('status', 'Approved')->get();
        $rejectedReports = $query->where('status', 'Rejected')->get();
        
        return view('faculty.approvals.reports', compact('pendingReports', 'approvedReports', 'rejectedReports', 'allReports', 'weeklyReports', 'monthlyReports', 'moaReports'));
    }

    public function approveReport(ODTReport $report)
    {
        $faculty = $this->getCurrentFaculty();
        $report->update([
            'status' => 'Approved',
            'approved_by' => $faculty->id,
            'editable' => false,
        ]);
        return back()->with('success', 'Report approved.');
    }

    public function rejectReport(ODTReport $report)
    {
        $faculty = $this->getCurrentFaculty();
        $report->update([
            'status' => 'Rejected',
            'editable' => true,
        ]);
        return back()->with('success', 'Report rejected. Student can resubmit.');
    }

    public function incidentsIndex()
    {
        $faculty = $this->getCurrentFaculty();
        $incidents = IncidentReport::whereIn('student_id', $faculty->students()->pluck('id'))
            ->with('student')
            ->paginate(15);
        return view('faculty.incidents.index', compact('incidents'));
    }

    public function updateIncident(Request $request, IncidentReport $incident)
    {
        $request->validate(['status' => 'required|in:Under Review,Resolved,Student Pulled Out']);
        $incident->update(['status' => $request->status]);
        return back()->with('success', 'Incident status updated.');
    }
}
