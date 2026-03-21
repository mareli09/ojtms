@extends('layouts.app')

@section('title', 'Manage Sections')

@section('sidebar')
    <a href="/faculty/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/faculty/students" class="nav-link"><i class="bi bi-person-video3"></i> My Students</a>
    <a href="/faculty/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/faculty/incidents" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/faculty/analytics" class="nav-link"><i class="bi bi-bar-chart"></i> Analytics</a>
    <hr class="my-2">
    <a href="/faculty/sections" class="nav-link active"><i class="bi bi-diagram-3"></i> Sections</a>
    <a href="/faculty/approvals/registrations" class="nav-link"><i class="bi bi-check-circle"></i> Registration Approvals</a>
    <a href="/faculty/approvals/reports" class="nav-link"><i class="bi bi-check-circle"></i> Report Approvals</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Section Management</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- ASSIGNED SECTIONS -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-check-circle"></i> Your Assigned Sections</h5>
                </div>
                <div class="card-body">
                    @if ($assignedSections->isEmpty())
                        <div class="alert alert-info text-center">
                            <p class="mb-0">You are not assigned to any section yet.</p>
                            <small class="text-muted">Assign yourself to a section below.</small>
                        </div>
                    @else
                        <div class="list-group">
                            @foreach ($assignedSections as $assignment)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $assignment->section }}</h6>
                                    <a href="/faculty/sections/{{ $assignment->section }}/students" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-people"></i> View Students ({{ $assignment->students()->count() }})
                                    </a>
                                </div>
                                <form action="/faculty/sections/{{ $assignment->section }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove assignment to {{ $assignment->section }}?')">
                                        <i class="bi bi-x-circle"></i> Remove
                                    </button>
                                </form>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- AVAILABLE SECTIONS -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Available Sections</h5>
                </div>
                <div class="card-body">
                    @if ($availableSections->isEmpty())
                        <div class="alert alert-info text-center">
                            <p class="mb-0">All sections are already assigned to faculty.</p>
                        </div>
                    @else
                        <p class="text-muted small mb-3">Click on a section to assign yourself:</p>
                        <div class="list-group">
                            @foreach ($availableSections as $section)
                            <form action="/faculty/sections/tag" method="POST" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                @csrf
                                <input type="hidden" name="section" value="{{ $section }}">
                                <span class="fw-bold">{{ $section }}</span>
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bi bi-plus"></i> Assign
                                </button>
                            </form>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION REFERENCE -->
    <div class="card mt-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-info-circle"></i> How It Works</h5>
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li>Each faculty can manage <strong>one or more sections</strong></li>
                <li>You can only see and approve students in your <strong>assigned sections</strong></li>
                <li>Click "View Students" to see all students in a section</li>
                <li>You will approve their registration cards and reports</li>
                <li>Use "Remove" to unassign yourself from a section</li>
            </ul>
        </div>
    </div>
</div>
@endsection
