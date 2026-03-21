@extends('layouts.app')

@section('title', 'Registration Card')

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
    <h2 class="mb-4">Registration Card Submission</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($registration)
        <div class="alert alert-info">
            <strong>✓ Submitted</strong> - Registration card has been submitted.
            <span class="badge bg-{{ $registration->status === 'Approved' ? 'success' : ($registration->status === 'Rejected' ? 'danger' : 'warning') }}">
                {{ $registration->status }}
            </span>
        </div>
    @else
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Submit Registration Card</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">This is a <strong>one-time submission</strong>. Please fill in all details carefully.</p>
                        
                        <form action="/student/submissions/register" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Date Enrolled*</label>
                                <input type="date" name="date_enrolled" class="form-control @error('date_enrolled') is-invalid @enderror" required>
                                @error('date_enrolled') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">OJT Class Schedule*</label>
                                <input type="text" name="ojt_class_schedule" class="form-control @error('ojt_class_schedule') is-invalid @enderror" placeholder="e.g., MWF 9AM-12PM" required>
                                @error('ojt_class_schedule') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Section*</label>
                                <input type="text" name="section" class="form-control @error('section') is-invalid @enderror" placeholder="e.g., IT-1A" required>
                                @error('section') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Assigned Faculty (Optional)</label>
                                <input type="text" name="assigned_faculty_id" class="form-control" placeholder="If not applicable, leave blank">
                                <small class="text-muted">Enter faculty ID or leave as N/A</small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-check-circle"></i> Submit Registration Card
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Submission Workflow</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-danger text-white">1</div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold">Registration Card</h6>
                                    <p class="text-muted small">Current Step - Fill out your registration details</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker bg-secondary text-white">2</div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold">Medical Certificate</h6>
                                    <p class="text-muted small">Upload medical clearance with date</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker bg-secondary text-white">3</div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold">OJT Kit Receipt</h6>
                                    <p class="text-muted small">Upload kit receipt with payment date</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker bg-secondary text-white">4</div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold">Waiver Upload</h6>
                                    <p class="text-muted small">Upload parental waiver document</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker bg-secondary text-white">5</div>
                                <div class="timeline-content">
                                    <h6 class="fw-bold">Reports Submission</h6>
                                    <p class="text-muted small">Submit weekly, monthly, and MOA reports</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    display: flex;
    margin-bottom: 30px;
}

.timeline-marker {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 20px;
    flex-shrink: 0;
}

.timeline-content h6 {
    margin-bottom: 5px;
}
</style>
@endsection
