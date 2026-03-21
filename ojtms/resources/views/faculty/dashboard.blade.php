@extends('layouts.app')

@section('title', 'Faculty Dashboard')

@section('sidebar')
    <a href="/faculty/dashboard" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/faculty/students" class="nav-link"><i class="bi bi-person-video3"></i> My Students</a>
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
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Faculty Dashboard</h2>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Students</h5>
                    <h3 class="text-primary">{{ $students }}</h3>
                    <a href="/faculty/students" class="btn btn-sm btn-outline-primary mt-2">View All</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Pending Documents</h5>
                    <h3 class="text-warning">{{ $pendingDocuments }}</h3>
                    <a href="/faculty/documents" class="btn btn-sm btn-outline-warning mt-2">Review</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Pending Incidents</h5>
                    <h3 class="text-danger">{{ $pendingIncidents }}</h3>
                    <a href="/faculty/incidents" class="btn btn-sm btn-outline-danger mt-2">Resolve</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Quick Actions</div>
                <div class="card-body">
                    <a href="/faculty/students" class="btn btn-sm btn-primary mb-2 w-100"><i class="bi bi-person-video3"></i> Monitor Students</a>
                    <a href="/faculty/documents" class="btn btn-sm btn-info mb-2 w-100"><i class="bi bi-file-earmark"></i> Approve Documents</a>
                    <a href="/faculty/incidents" class="btn btn-sm btn-warning mb-2 w-100"><i class="bi bi-exclamation-triangle"></i> Handle Incidents</a>
                    <a href="/faculty/analytics" class="btn btn-sm btn-secondary w-100"><i class="bi bi-bar-chart"></i> View Analytics</a>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Status Summary</div>
                <div class="card-body">
                    <p><strong>Active Students:</strong> <span class="badge bg-success">{{ $students }}</span></p>
                    <p><strong>Documents Awaiting Review:</strong> <span class="badge bg-warning">{{ $pendingDocuments }}</span></p>
                    <p><strong>Incident Reports:</strong> <span class="badge bg-danger">{{ $pendingIncidents }}</span></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
