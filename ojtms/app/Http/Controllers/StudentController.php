<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentDocument;
use App\Models\DTRRecord;
use App\Models\IncidentReport;
use App\Models\Reflection;
use App\Models\Internship;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function dashboard()
    {
        $student = $this->getCurrentStudent();
        $remainingHours = $student->remainingHours();
        $totalHours = $student->totalHoursRendered();
        $documents = $student->documents()->count();
        $pendingDocuments = $student->documents()->where('status', 'Pending')->count();

        return view('student.dashboard', compact('student', 'remainingHours', 'totalHours', 'documents', 'pendingDocuments'));
    }

    public function documentsIndex()
    {
        $student = $this->getCurrentStudent();
        $documents = $student->documents()->with('documentType')->paginate(10);
        return view('student.documents.index', compact('documents'));
    }

    public function documentsUpload()
    {
        $student = $this->getCurrentStudent();
        if (!$student->registration_card_approved_at) {
            return back()->with('error', 'Registration card must be approved first.');
        }
        return view('student.documents.upload', compact('student'));
    }

    public function documentsStore(Request $request)
    {
        $student = $this->getCurrentStudent();
        $request->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ]);

        $path = $request->file('file')->store('documents');
        StudentDocument::create([
            'student_id' => $student->id,
            'document_type_id' => $request->document_type_id,
            'file_path' => $path,
            'status' => 'Pending',
        ]);

        return redirect('/student/documents')->with('success', 'Document uploaded successfully. Awaiting faculty approval.');
    }

    public function dtrIndex()
    {
        $student = $this->getCurrentStudent();
        $records = $student->dtrRecords()->latest()->paginate(10);
        return view('student.dtr.index', compact('records'));
    }

    public function dtrCreate()
    {
        return view('student.dtr.create');
    }

    public function dtrStore(Request $request)
    {
        $student = $this->getCurrentStudent();
        $request->validate([
            'date_worked' => 'required|date',
            'hours_rendered' => 'required|numeric|min:0|max:24',
            'file' => 'required|file|mimes:pdf,doc,docx',
        ]);

        $path = $request->file('file')->store('dtr');
        DTRRecord::create([
            'student_id' => $student->id,
            'date_worked' => $request->date_worked,
            'hours_rendered' => $request->hours_rendered,
            'file_path' => $path,
        ]);

        return redirect('/student/dtr')->with('success', 'DTR record saved.');
    }

    public function calendarIndex()
    {
        $student = $this->getCurrentStudent();
        $internship = $student->internship;
        return view('student.calendar.index', compact('student', 'internship'));
    }

    public function incidentsIndex()
    {
        $student = $this->getCurrentStudent();
        $incidents = $student->incidentReports()->latest()->paginate(10);
        return view('student.incidents.index', compact('incidents'));
    }

    public function incidentsCreate()
    {
        return view('student.incidents.create');
    }

    public function incidentsStore(Request $request)
    {
        $student = $this->getCurrentStudent();
        $request->validate([
            'description' => 'required|string|min:10',
            'evidence' => 'nullable|file|mimes:pdf,doc,docx,jpg,png',
        ]);

        $path = $request->file('evidence') ? $request->file('evidence')->store('incidents') : null;
        IncidentReport::create([
            'student_id' => $student->id,
            'description' => $request->description,
            'evidence_path' => $path,
            'date_reported' => now(),
        ]);

        return redirect('/student/incidents')->with('success', 'Incident reported.');
    }

    public function reflectionsIndex()
    {
        $student = $this->getCurrentStudent();
        $reflection = $student->reflections()->latest()->first();
        return view('student.reflections.index', compact('reflection'));
    }

    public function reflectionsCreate()
    {
        return view('student.reflections.create');
    }

    public function reflectionsStore(Request $request)
    {
        $student = $this->getCurrentStudent();
        $request->validate([
            'internship_experience' => 'required|string|min:20',
            'problems_encountered' => 'required|string|min:20',
            'suggestions' => 'required|string|min:20',
            'feedback' => 'required|string|min:20',
        ]);

        Reflection::create([
            'student_id' => $student->id,
            'internship_experience' => $request->internship_experience,
            'problems_encountered' => $request->problems_encountered,
            'suggestions' => $request->suggestions,
            'feedback' => $request->feedback,
        ]);

        return redirect('/student/reflections')->with('success', 'Reflection submitted.');
    }
}
