@extends('layouts.app')

@section('title', 'Student Details')

@section('sidebar')
    <a href="/faculty/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/faculty/students" class="nav-link active"><i class="bi bi-person-video3"></i> My Students</a>
    <a href="/faculty/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/faculty/incidents" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/faculty/analytics" class="nav-link"><i class="bi bi-bar-chart"></i> Analytics</a>
    <hr class="my-2">
    <a href="/faculty/sections" class="nav-link"><i class="bi bi-diagram-3"></i> Sections</a>
    <a href="/faculty/approvals/registrations" class="nav-link"><i class="bi bi-check-circle"></i> Registration Approvals</a>
    <a href="/faculty/approvals/reports" class="nav-link"><i class="bi bi-check-circle"></i> Report Approvals</a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-person-video3"></i> Student Details</h2>
        <a href="/faculty/students" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">Personal Information</div>
                <div class="card-body">
                    <p><strong>Student ID:</strong> {{ $student->student_id }}</p>
                    <p><strong>Name:</strong> {{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</p>
                    <p><strong>Email:</strong> {{ $student->email }}</p>
                    <p><strong>Contact:</strong> {{ $student->contact }}</p>
                    <p><strong>Department:</strong> {{ $student->department }}</p>
                    <p><strong>Company:</strong> {{ $student->company ? $student->company->company_name : 'Not Assigned' }}</p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">OJT Progress</div>
                <div class="card-body">
                    <h6>Hours Completion</h6>
                    @php
                        $totalHours = $student->totalHoursRendered();
                        $percentage = ($totalHours / 500) * 100;
                    @endphp
                    <div class="progress mb-2" style="height: 25px;">
                        <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%" 
                             aria-valuenow="{{ $totalHours }}" aria-valuemin="0" aria-valuemax="500">
                            {{ round($percentage, 1) }}%
                        </div>
                    </div>
                    <small class="text-muted">{{ number_format($totalHours, 1) }} / 500 hours</small>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Documents Status</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Document Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($student->documents as $doc)
                                    <tr>
                                        <td>{{ $doc->documentType->name }}</td>
                                        <td>
                                            @if ($doc->status === 'Approved')
                                                <span class="badge bg-success">{{ $doc->status }}</span>
                                            @elseif ($doc->status === 'Rejected')
                                                <span class="badge bg-danger">{{ $doc->status }}</span>
                                            @else
                                                <span class="badge bg-warning">{{ $doc->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Status</div>
                <div class="card-body text-center">
                    @if ($student->registration_card_approved_at)
                        <span class="badge bg-success" style="font-size: 0.9rem; padding: 10px;">Approved</span>
                        <p class="text-muted mt-2">{{ $student->registration_card_approved_at->format('M d, Y') }}</p>
                    @else
                        <span class="badge bg-warning" style="font-size: 0.9rem; padding: 10px;">Pending Approval</span>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">Incidents</div>
                <div class="card-body">
                    <p><strong>Total Reports:</strong> {{ $student->incidentReports()->count() }}</p>
                    <p><strong>Pending:</strong> {{ $student->incidentReports()->where('status', 'Under Review')->count() }}</p>
                    <p><strong>Resolved:</strong> {{ $student->incidentReports()->where('status', 'Resolved')->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
