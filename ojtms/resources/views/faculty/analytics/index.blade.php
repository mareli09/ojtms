@extends('layouts.app')

@section('title', 'Analytics')

@section('sidebar')
    <a href="/faculty/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/faculty/students" class="nav-link"><i class="bi bi-person-video3"></i> My Students</a>
    <a href="/faculty/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/faculty/incidents" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/faculty/analytics" class="nav-link active"><i class="bi bi-bar-chart"></i> Analytics</a>
    <hr class="my-2">
    <a href="/faculty/sections" class="nav-link"><i class="bi bi-diagram-3"></i> Sections</a>
    <a href="/faculty/approvals/registrations" class="nav-link"><i class="bi bi-check-circle"></i> Registration Approvals</a>
    <a href="/faculty/approvals/reports" class="nav-link"><i class="bi bi-check-circle"></i> Report Approvals</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-bar-chart"></i> Analytics Dashboard</h2>

    <!-- STATISTICS CARDS -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Total Students</h5>
                    <h3 class="text-primary">{{ $totalStudents }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Registered</h5>
                    <h3 class="text-success">{{ $registeredStudents }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Sections Assigned</h5>
                    <h3 class="text-info">{{ $assignedSections }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Open Issues</h5>
                    <h3 class="text-warning">{{ $incidentsOpen }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- REPORTS STATISTICS -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-file-text"></i> Reports Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h6 class="text-muted">Weekly</h6>
                            <h4 class="text-info">{{ $weeklyReports }}</h4>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted">Monthly</h6>
                            <h4 class="text-secondary">{{ $monthlyReports }}</h4>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted">MOA</h6>
                            <h4 class="text-success">{{ $moaReports }}</h4>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-md-6">
                            <h6 class="text-muted">Pending Approval</h6>
                            <h5 class="text-warning">{{ $pendingReports }}</h5>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Approved</h6>
                            <h5 class="text-success">{{ $approvedReports }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- WORKFLOW STATUS -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-checklist"></i> Workflow Status</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Registration Submissions</span>
                            <span class="badge bg-primary">{{ $totalStudents }}</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: {{ $totalStudents > 0 ? ($registeredStudents / $totalStudents * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    <small class="text-muted">{{ $registeredStudents }} of {{ $totalStudents }} students registered</small>

                    <hr>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Reports Approval</span>
                            <span class="badge bg-info">{{ $approvedReports + $pendingReports }}</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($approvedReports + $pendingReports) > 0 ? ($approvedReports / ($approvedReports + $pendingReports) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    <small class="text-muted">{{ $approvedReports }} of {{ $approvedReports + $pendingReports }} reports approved</small>

                    <hr>

                    <div class="alert alert-info small mb-0">
                        <i class="bi bi-info-circle"></i>
                        <strong>Documents Pending:</strong> {{ $documentsReview }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INFORMATION -->
    <div class="card mt-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-info-circle"></i> Key Metrics</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Student Management</h6>
                    <ul class="list-unstyled small">
                        <li><strong>Total Students:</strong> {{ $totalStudents }}</li>
                        <li><strong>Registered:</strong> {{ $registeredStudents }}</li>
                        <li><strong>Pending Registration:</strong> {{ $totalStudents - $registeredStudents }}</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Submission & Approval</h6>
                    <ul class="list-unstyled small">
                        <li><strong>Total Reports:</strong> {{ $weeklyReports + $monthlyReports + $moaReports }}</li>
                        <li><strong>Pending Review:</strong> {{ $pendingReports }}</li>
                        <li><strong>Awaiting Action:</strong> {{ $documentsReview }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
