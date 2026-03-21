@extends('layouts.app')

@section('title', 'OJT Kit Receipt')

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
    <h2 class="mb-4">OJT Kit Receipt Submission</h2>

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
                    <h5 class="mb-0"><i class="bi bi-box"></i> Upload OJT Kit Receipt</h5>
                </div>
                <div class="card-body">
                    @if ($kit)
                        <div class="alert alert-info">
                            <strong>✓ Submitted</strong> - OJT Kit receipt uploaded on {{ $kit->created_at->format('M d, Y') }}
                            <span class="badge bg-{{ $kit->status === 'Approved' ? 'success' : ($kit->status === 'Rejected' ? 'danger' : 'warning') }}">
                                {{ $kit->status }}
                            </span>
                        </div>
                    @endif

                    <form action="/student/submissions/ojt-kit" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Payment Date*</label>
                            <input type="date" name="payment_date" class="form-control @error('payment_date') is-invalid @enderror" value="{{ $kit->payment_date ?? '' }}" required>
                            @error('payment_date') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Receipt*</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.jpg,.png" required>
                            @error('file') <small class="text-danger">{{ $message }}</small> @enderror
                            <small class="text-muted">Accepted: PDF, JPG, PNG (Max 5MB)</small>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/student/submissions/medical" class="btn btn-secondary">Back</a>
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
                    <h5 class="mb-0">Step 3 of 5</h5>
                </div>
                <div class="card-body">
                    <div class="progress mb-4">
                        <div class="progress-bar bg-danger" style="width: 60%;"></div>
                    </div>

                    <h6 class="fw-bold mb-3">Remaining Steps:</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">✓ Step 1: Registration Card</li>
                        <li class="mb-2">✓ Step 2: Medical Certificate</li>
                        <li class="mb-2"><strong>⚑ Step 3: OJT Kit Receipt</strong></li>
                        <li class="mb-2">Step 4: Waiver Upload</li>
                        <li>Step 5: Reports Submission</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
