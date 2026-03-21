<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\RegistrationCard;
use App\Models\MedicalCertificate;
use App\Models\OJTKitReceipt;
use App\Models\Waiver;
use App\Models\ODTReport;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    // Registration Card Submission
    public function registerShow()
    {
        $student = $this->getCurrentStudent();
        $registration = $student->registrationCard;
        return view('student.submissions.register', compact('student', 'registration'));
    }

    public function registerStore(Request $request)
    {
        $student = $this->getCurrentStudent();

        // Check if already submitted (one-time only)
        if ($student->registrationCard) {
            return back()->with('error', 'Registration card has already been submitted.');
        }

        $request->validate([
            'date_enrolled' => 'required|date',
            'ojt_class_schedule' => 'required|string|max:255',
            'section' => 'required|string|max:100',
            'assigned_faculty_id' => 'nullable|exists:faculty,id',
        ]);

        RegistrationCard::create([
            'student_id' => $student->id,
            'date_enrolled' => $request->date_enrolled,
            'ojt_class_schedule' => $request->ojt_class_schedule,
            'section' => $request->section,
            'assigned_faculty_id' => $request->assigned_faculty_id,
        ]);

        return redirect('/student/submissions/medical')->with('success', 'Registration card submitted. Next: Medical Certificate');
    }

    // Medical Certificate
    public function medicalShow()
    {
        $student = $this->getCurrentStudent();
        if (!$student->registrationCard) {
            return redirect('/student/submissions/register')->with('error', 'Please submit registration card first.');
        }
        $medical = $student->medicalCertificate;
        return view('student.submissions.medical', compact('student', 'medical'));
    }

    public function medicalStore(Request $request)
    {
        $student = $this->getCurrentStudent();

        $request->validate([
            'date_of_medical' => 'required|date',
            'file' => 'required|file|mimes:pdf,jpg,png|max:5120',
        ]);

        if ($student->medicalCertificate) {
            $student->medicalCertificate->delete();
        }

        $path = $request->file('file')->store('medical');
        MedicalCertificate::create([
            'student_id' => $student->id,
            'date_of_medical' => $request->date_of_medical,
            'file_path' => $path,
        ]);

        return redirect('/student/submissions/ojt-kit')->with('success', 'Medical certificate submitted. Next: OJT Kit Receipt');
    }

    // OJT Kit Receipt
    public function kitShow()
    {
        $student = $this->getCurrentStudent();
        if (!$student->registrationCard || !$student->medicalCertificate) {
            return redirect('/student/submissions/medical')->with('error', 'Please complete previous steps.');
        }
        $kit = $student->ojtKitReceipt;
        return view('student.submissions.kit', compact('student', 'kit'));
    }

    public function kitStore(Request $request)
    {
        $student = $this->getCurrentStudent();

        $request->validate([
            'payment_date' => 'required|date',
            'file' => 'required|file|mimes:pdf,jpg,png|max:5120',
        ]);

        if ($student->ojtKitReceipt) {
            $student->ojtKitReceipt->delete();
        }

        $path = $request->file('file')->store('ojt_kit');
        OJTKitReceipt::create([
            'student_id' => $student->id,
            'payment_date' => $request->payment_date,
            'file_path' => $path,
        ]);

        return redirect('/student/submissions/waiver')->with('success', 'OJT Kit receipt submitted. Next: Waiver Upload');
    }

    // Waiver Upload
    public function waiverShow()
    {
        $student = $this->getCurrentStudent();
        if (!$student->registrationCard || !$student->medicalCertificate || !$student->ojtKitReceipt) {
            return redirect('/student/submissions/kit')->with('error', 'Please complete previous steps.');
        }
        $waiver = $student->waiver;
        return view('student.submissions.waiver', compact('student', 'waiver'));
    }

    public function waiverStore(Request $request)
    {
        $student = $this->getCurrentStudent();

        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,png|max:5120',
        ]);

        if ($student->waiver) {
            $student->waiver->delete();
        }

        $path = $request->file('file')->store('waivers');
        Waiver::create([
            'student_id' => $student->id,
            'file_path' => $path,
        ]);

        return redirect('/student/submissions/reports')->with('success', 'Waiver uploaded. You can now submit reports.');
    }

    // Reports (Multiple uploads allowed)
    public function reportsShow()
    {
        $student = $this->getCurrentStudent();
        if (!$student->waiver) {
            return redirect('/student/submissions/waiver')->with('error', 'Please upload waiver first.');
        }

        $weeklyReports = $student->reports()->byType('Weekly')->get();
        $monthlyReports = $student->reports()->byType('Monthly')->get();
        $moa = $student->reports()->byType('MOA')->first();

        return view('student.submissions.reports', compact('student', 'weeklyReports', 'monthlyReports', 'moa'));
    }

    public function reportStore(Request $request)
    {
        $student = $this->getCurrentStudent();

        $request->validate([
            'type' => 'required|in:Weekly,Monthly,MOA',
            'file' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'remarks' => 'nullable|string|max:500',
        ]);

        $path = $request->file('file')->store('reports');
        ODTReport::create([
            'student_id' => $student->id,
            'type' => $request->type,
            'file_path' => $path,
            'remarks' => $request->remarks,
        ]);

        return back()->with('success', ucfirst($request->type) . ' report submitted.');
    }

    public function reportDelete($id)
    {
        $report = ODTReport::findOrFail($id);
        $student = $this->getCurrentStudent();

        if ($report->student_id !== $student->id) {
            abort(403);
        }

        if (!$report->editable) {
            return back()->with('error', 'This report cannot be deleted.');
        }

        $report->delete();
        return back()->with('success', 'Report deleted.');
    }
}
