@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('sidebar')
    <a href="/student/dashboard" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/student/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/student/dtr" class="nav-link"><i class="bi bi-calendar-check"></i> DTR Records</a>
    <a href="/student/calendar" class="nav-link"><i class="bi bi-calendar"></i> My Calendar</a>
    <a href="/student/incidents" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/student/reflections" class="nav-link"><i class="bi bi-chat-left"></i> Reflections</a>
    <a href="/student/chat" class="nav-link"><i class="bi bi-robot"></i> AI Assistant</a>
    <hr class="my-2">
    <a href="/student/submissions/register" class="nav-link"><i class="bi bi-form-check"></i> Submissions</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Student OJT Dashboard</h2>

    <!-- Progress Tracker -->
    <div class="card mb-4">
        <div class="card-header">OJT Progress Tracker</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h6 class="mb-2">Hours Completion</h6>
                    <div class="progress" style="height: 25px;">
                        @php
                            $percentage = ($totalHours / 500) * 100;
                        @endphp
                        <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%" 
                             aria-valuenow="{{ $totalHours }}" aria-valuemin="0" aria-valuemax="500">
                            {{ round($percentage, 1) }}%
                        </div>
                    </div>
                    <small class="text-muted">{{ number_format($totalHours, 1) }} / 500 hours</small>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-3 bg-light rounded">
                        <h5>Remaining Hours</h5>
                        <h3 class="text-primary">{{ number_format($remainingHours, 1) }}</h3>
                        <small class="text-muted">to complete</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-file-earmark" style="font-size: 2rem; color: #667eea;"></i>
                    <h5 class="text-muted mt-2">Documents</h5>
                    <h3>{{ $documents }}</h3>
                    <small class="text-warning">{{ $pendingDocuments }} pending</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-check" style="font-size: 2rem; color: #28a745;"></i>
                    <h5 class="text-muted mt-2">DTR Records</h5>
                    <h3>{{ $totalHours }}</h3>
                    <small class="text-muted">hours logged</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-calendar" style="font-size: 2rem; color: #f39c12;"></i>
                    <h5 class="text-muted mt-2">Company</h5>
                    <h3 style="font-size: 0.9rem;">{{ $student->company ? substr($student->company->company_name, 0, 15) . '...' : 'N/A' }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-person" style="font-size: 2rem; color: #e74c3c;"></i>
                    <h5 class="text-muted mt-2">Faculty</h5>
                    <h3 style="font-size: 0.9rem;">{{ $student->faculty ? substr($student->faculty->last_name, 0, 10) : 'N/A' }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">Quick Actions</div>
                <div class="card-body">
                    @if ($student->registration_card_approved_at)
                        <a href="/student/documents" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Upload Documents</a>
                    @else
                        <button class="btn btn-secondary btn-sm" disabled>
                            <i class="bi bi-lock"></i> Waiting Registration Approval
                        </button>
                    @endif
                    <a href="/student/dtr/create" class="btn btn-info btn-sm"><i class="bi bi-plus-circle"></i> Log DTR</a>
                    <a href="/student/incidents/create" class="btn btn-warning btn-sm"><i class="bi bi-plus-circle"></i> Report Incident</a>
                    <a href="/student/calendar" class="btn btn-secondary btn-sm"><i class="bi bi-calendar"></i> View Calendar</a>
                    <a href="/student/chat" class="btn btn-success btn-sm"><i class="bi bi-robot"></i> Ask AI</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
