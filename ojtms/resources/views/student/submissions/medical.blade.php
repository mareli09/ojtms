@extends('layouts.app')

@section('title', 'Medical Certificate')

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
    <h2 class="mb-4">Medical Certificate Submission</h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-hospital"></i> Upload Medical Certificate</h5>
                </div>
                <div class="card-body">
                    @if ($medical)
                        <div class="alert alert-info">
                            <strong>✓ Submitted</strong> - Medical certificate uploaded on {{ $medical->created_at->format('M d, Y') }}
                            <span class="badge bg-{{ $medical->status === 'Approved' ? 'success' : ($medical->status === 'Rejected' ? 'danger' : 'warning') }}">
                                {{ $medical->status }}
                            </span>
                        </div>
                    @endif

                    <form action="/student/submissions/medical" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Date of Medical*</label>
                            <input type="date" name="date_of_medical" class="form-control @error('date_of_medical') is-invalid @enderror" value="{{ $medical->date_of_medical ?? '' }}" required>
                            @error('date_of_medical') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Medical Certificate*</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.jpg,.png" required>
                            @error('file') <small class="text-danger">{{ $message }}</small> @enderror
                            <small class="text-muted">Accepted: PDF, JPG, PNG (Max 5MB)</small>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/student/submissions/register" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-upload"></i> Upload & Continue
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Step 2 of 5</h5>
                </div>
                <div class="card-body">
                    <div class="progress mb-4">
                        <div class="progress-bar bg-danger" style="width: 40%;"></div>
                    </div>

                    <h6 class="fw-bold mb-3">Remaining Steps:</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">✓ Step 1: Registration Card</li>
                        <li class="mb-2"><strong>⚑ Step 2: Medical Certificate</strong></li>
                        <li class="mb-2">Step 3: OJT Kit Receipt</li>
                        <li class="mb-2">Step 4: Waiver Upload</li>
                        <li>Step 5: Reports Submission</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
