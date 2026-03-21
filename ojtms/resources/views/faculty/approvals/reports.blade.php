@extends('layouts.app')

@section('title', 'Report Approvals')

@section('sidebar')
    <a href="/faculty/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/faculty/students" class="nav-link"><i class="bi bi-person-video3"></i> My Students</a>
    <a href="/faculty/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/faculty/incidents" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/faculty/analytics" class="nav-link"><i class="bi bi-bar-chart"></i> Analytics</a>
    <hr class="my-2">
    <a href="/faculty/sections" class="nav-link"><i class="bi bi-diagram-3"></i> Sections</a>
    <a href="/faculty/approvals/registrations" class="nav-link"><i class="bi bi-check-circle"></i> Registration Approvals</a>
    <a href="/faculty/approvals/reports" class="nav-link active"><i class="bi bi-check-circle"></i> Report Approvals</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-file-text"></i> Report Approvals</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- FILTER BY REPORT TYPE -->
    <div class="mb-4">
        <div class="btn-group" role="group">
            <a href="{{ request()->fullUrlWithQuery(['type' => '']) }}" class="btn btn-{{ request('type') === '' ? 'danger' : 'outline-danger' }}">
                <i class="bi bi-funnel"></i> All Reports ({{ $allReports->count() }})
            </a>
            <a href="{{ request()->fullUrlWithQuery(['type' => 'Weekly']) }}" class="btn btn-{{ request('type') === 'Weekly' ? 'info' : 'outline-info' }}">
                <i class="bi bi-calendar-week"></i> Weekly ({{ $weeklyReports->count() }})
            </a>
            <a href="{{ request()->fullUrlWithQuery(['type' => 'Monthly']) }}" class="btn btn-{{ request('type') === 'Monthly' ? 'info' : 'outline-info' }}">
                <i class="bi bi-calendar-month"></i> Monthly ({{ $monthlyReports->count() }})
            </a>
            <a href="{{ request()->fullUrlWithQuery(['type' => 'MOA']) }}" class="btn btn-{{ request('type') === 'MOA' ? 'info' : 'outline-info' }}">
                <i class="bi bi-file-earmark-text"></i> MOA ({{ $moaReports->count() }})
            </a>
        </div>
    </div>

    <!-- PENDING REPORTS -->
    <div class="card mb-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0 text-dark"><i class="bi bi-exclamation-triangle"></i> Pending Approval ({{ $pendingReports->count() }})</h5>
        </div>
        <div class="card-body">
            @if ($pendingReports->isEmpty())
                <div class="alert alert-info">
                    <i class="bi bi-check-circle"></i> All reports have been reviewed!
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Report Type</th>
                                <th>Submitted</th>
                                <th>Remarks</th>
                                <th>Section</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingReports as $report)
                            <tr>
                                <td class="fw-bold">{{ $report->student->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $report->type === 'Weekly' ? 'info' : ($report->type === 'Monthly' ? 'secondary' : 'success') }}">
                                        {{ $report->type }}
                                    </span>
                                </td>
                                <td><small class="text-muted">{{ $report->created_at->diffForHumans() }}</small></td>
                                <td>
                                    @if ($report->remarks)
                                        <small>{{ Str::limit($report->remarks, 40) }}</small>
                                    @else
                                        <small class="text-muted">-</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $report->student->registrationCard?->section ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <form action="/faculty/reports/{{ $report->id }}/approve" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success" title="Approve" onclick="return confirm('Approve this report?')">
                                                <i class="bi bi-check"></i> Approve
                                            </button>
                                        </form>
                                        <form action="/faculty/reports/{{ $report->id }}/reject" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-danger" title="Reject" onclick="return confirm('Reject this report?')">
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

    <!-- APPROVED REPORTS -->
    @if ($approvedReports->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-check-circle-fill"></i> Approved ({{ $approvedReports->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Report Type</th>
                        <th>Submitted</th>
                        <th>Approved On</th>
                        <th>Section</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($approvedReports as $report)
                    <tr>
                        <td class="fw-bold">{{ $report->student->name }}</td>
                        <td>
                            <span class="badge bg-{{ $report->type === 'Weekly' ? 'info' : ($report->type === 'Monthly' ? 'secondary' : 'success') }}">
                                {{ $report->type }}
                            </span>
                        </td>
                        <td><small class="text-muted">{{ $report->created_at->format('M d, Y') }}</small></td>
                        <td><small class="text-muted">{{ $report->updated_at->format('M d, Y H:i') }}</small></td>
                        <td>
                            <span class="badge bg-primary">{{ $report->student->registrationCard?->section ?? 'N/A' }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- REJECTED REPORTS -->
    @if ($rejectedReports->isNotEmpty())
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="bi bi-x-circle-fill"></i> Rejected ({{ $rejectedReports->count() }})</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Report Type</th>
                        <th>Submitted</th>
                        <th>Rejected On</th>
                        <th>Remarks</th>
                        <th>Editable</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rejectedReports as $report)
                    <tr>
                        <td class="fw-bold">{{ $report->student->name }}</td>
                        <td>
                            <span class="badge bg-{{ $report->type === 'Weekly' ? 'info' : ($report->type === 'Monthly' ? 'secondary' : 'success') }}">
                                {{ $report->type }}
                            </span>
                        </td>
                        <td><small class="text-muted">{{ $report->created_at->format('M d, Y') }}</small></td>
                        <td><small class="text-muted">{{ $report->updated_at->format('M d, Y H:i') }}</small></td>
                        <td>
                            @if ($report->remarks)
                                <small>{{ Str::limit($report->remarks, 30) }}</small>
                            @else
                                <small class="text-muted">-</small>
                            @endif
                        </td>
                        <td>
                            @if ($report->editable)
                                <span class="badge bg-success"><i class="bi bi-check"></i> Yes</span>
                            @else
                                <span class="badge bg-secondary">Locked</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
