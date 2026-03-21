@extends('layouts.app')

@section('title', 'Submit Reports')

@section('sidebar')
    <a href="/student/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/student/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/student/dtr" class="nav-link"><i class="bi bi-calendar-check"></i> DTR Records</a>
    <a href="/student/calendar" class="nav-link"><i class="bi bi-calendar"></i> My Calendar</a>
    <a href="/student/incidents" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/student/reflections" class="nav-link"><i class="bi bi-chat-left"></i> Reflections</a>
    <a href="/student/chat" class="nav-link"><i class="bi bi-robot"></i> AI Assistant</a>
    <hr class="my-2">
    <a href="/student/submissions/register" class="nav-link active"><i class="bi bi-form-check"></i> Submissions</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Reports Submission</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- UPLOAD FORM -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-upload"></i> Upload Report</h5>
                </div>
                <div class="card-body">
                    <form action="/student/submissions/reports" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Report Type*</label>
                            <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="">-- Select Report Type --</option>
                                <option value="Weekly">Weekly Report</option>
                                <option value="Monthly">Monthly Appraisal</option>
                                <option value="MOA">MOA (Memorandum of Agreement)</option>
                            </select>
                            @error('type') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload File*</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.doc,.docx" required>
                            @error('file') <small class="text-danger">{{ $message }}</small> @enderror
                            <small class="text-muted">Accepted: PDF, DOC, DOCX (Max 5MB)</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Remarks (Optional)</label>
                            <textarea name="remarks" class="form-control" rows="3" placeholder="Any notes or remarks..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-upload"></i> Submit Report
                        </button>
                    </form>
                </div>
            </div>

            <div class="alert alert-info mt-3">
                <h6 class="fw-bold mb-2"><i class="bi bi-info-circle"></i> Report Guidelines</h6>
                <ul class="mb-0 small">
                    <li>Upload multiple weekly & monthly reports</li>
                    <li>Only one MOA document allowed</li>
                    <li>All reports must be approved by faculty</li>
                    <li>Rejected reports can be resubmitted</li>
                </ul>
            </div>
        </div>

        <!-- SUBMITTED REPORTS -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Submitted Reports</h5>
                </div>
                <div class="card-body">
                    @if ($weeklyReports->isEmpty() && $monthlyReports->isEmpty() && !$moa)
                        <div class="alert alert-info text-center">
                            No reports submitted yet. Upload your first report above.
                        </div>
                    @else
                        <!-- WEEKLY REPORTS -->
                        @if ($weeklyReports->isNotEmpty())
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3"><i class="bi bi-calendar-week"></i> Weekly Reports ({{ $weeklyReports->count() }})</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Submitted</th>
                                            <th>Status</th>
                                            <th>Remarks</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($weeklyReports as $report)
                                        <tr>
                                            <td>{{ $report->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <span class="badge bg-{{ $report->status === 'Approved' ? 'success' : ($report->status === 'Rejected' ? 'danger' : 'warning') }}">
                                                    {{ $report->status }}
                                                </span>
                                            </td>
                                            <td>{{ $report->remarks ? Str::limit($report->remarks, 30) : '-' }}</td>
                                            <td>
                                                @if ($report->editable && $report->status === 'Rejected')
                                                    <form action="/student/submissions/reports/{{ $report->id }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this report?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif

                        <!-- MONTHLY REPORTS -->
                        @if ($monthlyReports->isNotEmpty())
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3"><i class="bi bi-calendar-month"></i> Monthly Appraisals ({{ $monthlyReports->count() }})</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Submitted</th>
                                            <th>Status</th>
                                            <th>Remarks</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($monthlyReports as $report)
                                        <tr>
                                            <td>{{ $report->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <span class="badge bg-{{ $report->status === 'Approved' ? 'success' : ($report->status === 'Rejected' ? 'danger' : 'warning') }}">
                                                    {{ $report->status }}
                                                </span>
                                            </td>
                                            <td>{{ $report->remarks ? Str::limit($report->remarks, 30) : '-' }}</td>
                                            <td>
                                                @if ($report->editable && $report->status === 'Rejected')
                                                    <form action="/student/submissions/reports/{{ $report->id }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this report?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif

                        <!-- MOA -->
                        @if ($moa)
                        <div>
                            <h6 class="fw-bold mb-3"><i class="bi bi-file-earmark-text"></i> MOA (Memorandum of Agreement)</h6>
                            <div class="card card-body bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="mb-1"><strong>Submitted:</strong> {{ $moa->created_at->format('M d, Y') }}</p>
                                        <p class="mb-0"><strong>Status:</strong></p>
                                    </div>
                                    <span class="badge bg-{{ $moa->status === 'Approved' ? 'success' : ($moa->status === 'Rejected' ? 'danger' : 'warning') }} fs-6">
                                        {{ $moa->status }}
                                    </span>
                                </div>
                                @if ($moa->remarks)
                                    <p class="mt-2 mb-0"><strong>Faculty Remarks:</strong> {{ $moa->remarks }}</p>
                                @endif
                            </div>
                        </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
