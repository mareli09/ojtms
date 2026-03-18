<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Student;
use App\Models\StudentDocument;
use App\Models\IncidentReport;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function dashboard()
    {
        $faculty = $this->getCurrentFaculty();
        $students = $faculty->students()->count();
        $pendingDocuments = StudentDocument::whereIn('student_id', $faculty->students()->pluck('id'))
            ->where('status', 'Pending')->count();
        $pendingIncidents = IncidentReport::whereIn('student_id', $faculty->students()->pluck('id'))
            ->where('status', 'Under Review')->count();

        return view('faculty.dashboard', compact('students', 'pendingDocuments', 'pendingIncidents'));
    }

    public function students()
    {
        $faculty = $this->getCurrentFaculty();
        $students = $faculty->students()->paginate(10);
        return view('faculty.students.index', compact('students'));
    }

    public function showStudent($id)
    {
        $student = Student::findOrFail($id);
        $faculty = $this->getCurrentFaculty();
        if ($student->faculty_id !== $faculty->id) {
            abort(403, 'Unauthorized access to this student.');
        }
        return view('faculty.students.show', compact('student'));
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
