@extends('layouts.app')

@section('title', 'Registration Approvals')

@section('sidebar')
    <a href="/faculty/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/faculty/students" class="nav-link"><i class="bi bi-person-video3"></i> My Students</a>
    <a href="/faculty/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/faculty/incidents" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/faculty/analytics" class="nav-link"><i class="bi bi-bar-chart"></i> Analytics</a>
    <hr class="my-2">
    <a href="/faculty/sections" class="nav-link"><i class="bi bi-diagram-3"></i> Sections</a>
    <a href="/faculty/approvals/registrations" class="nav-link active"><i class="bi bi-check-circle"></i> Registration Approvals</a>
    <a href="/faculty/approvals/reports" class="nav-link"><i class="bi bi-check-circle"></i> Report Approvals</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-check-circle"></i> Registration Card Approvals</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- PENDING REGISTRATIONS -->
    <div class="card mb-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0 text-dark"><i class="bi bi-exclamation-triangle"></i> Pending Approval ({{ $pendingRegistrations->count() }})</h5>
        </div>
        <div class="card-body">
            @if ($pendingRegistrations->isEmpty())
                <div class="alert alert-info">
                    <i class="bi bi-check-circle"></i> All registration cards have been reviewed!
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Email</th>
                                <th>Company</th>
                                <th>Section</th>
                                <th>Date Enrolled</th>
                                <th>Class Schedule</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingRegistrations as $registration)
                            <tr>
                                <td class="fw-bold">{{ $registration->student->name }}</td>
                                <td>{{ $registration->student->email }}</td>
                                <td>{{ $registration->student->company->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $registration->section }}</span>
                                </td>
                                <td>{{ $registration->date_enrolled->format('M d, Y') }}</td>
                                <td><small>{{ $registration->ojt_class_schedule }}</small></td>
                                <td><small class="text-muted">{{ $registration->created_at->diffForHumans() }}</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <form action="/faculty/registrations/{{ $registration->id }}/approve" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success" title="Approve">
                                                <i class="bi bi-check"></i> Approve
                                            </button>
                                        </form>
                                        <form action="/faculty/registrations/{{ $registration->id }}/reject" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-danger" title="Reject">
                                                <i class="bi bi-x"></i> Reject
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- APPROVED REGISTRATIONS -->
    @if ($approvedRegistrations->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-check-circle-fill"></i> Approved ({{ $approvedRegistrations->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Section</th>
                        <th>Date Enrolled</th>
                        <th>Approved On</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($approvedRegistrations as $registration)
                    <tr>
                        <td class="fw-bold">{{ $registration->student->name }}</td>
                        <td><span class="badge bg-primary">{{ $registration->section }}</span></td>
                        <td>{{ $registration->date_enrolled->format('M d, Y') }}</td>
                        <td>{{ $registration->updated_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- REJECTED REGISTRATIONS -->
    @if ($rejectedRegistrations->isNotEmpty())
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="bi bi-x-circle-fill"></i> Rejected ({{ $rejectedRegistrations->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Section</th>
                        <th>Date Enrolled</th>
                        <th>Rejected On</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rejectedRegistrations as $registration)
                    <tr>
                        <td class="fw-bold">{{ $registration->student->name }}</td>
                        <td><span class="badge bg-primary">{{ $registration->section }}</span></td>
                        <td>{{ $registration->date_enrolled->format('M d, Y') }}</td>
                        <td>{{ $registration->updated_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
