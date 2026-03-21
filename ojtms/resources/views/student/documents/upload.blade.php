@extends('layouts.app')

@section('title', 'Upload Document')

@section('sidebar')
    <a href="/student/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/student/documents" class="nav-link active"><i class="bi bi-file-earmark"></i> Documents</a>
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
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <h2 class="mb-4">Upload Document</h2>

            @if (!$student->registration_card_approved_at)
                <div class="alert alert-warning">
                    <strong>Note:</strong> Your registration card must be approved before uploading documents.
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form action="/student/documents" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Document Type*</label>
                            <select name="document_type_id" class="form-control @error('document_type_id') is-invalid @enderror" required>
                                <option value="">-- Select Document Type --</option>
                                @foreach (\App\Models\DocumentType::all() as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                            @error('document_type_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload File*</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.doc,.docx,.jpg,.png" required>
                            @error('file') <small class="text-danger">{{ $message }}</small> @enderror
                            <small class="text-muted">Accepted: PDF, DOC, DOCX, JPG, PNG</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Upload Document</button>
                            <a href="/student/documents" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">Required Documents</div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><i class="bi bi-check-circle text-success"></i> Parent Waiver</li>
                        <li class="list-group-item"><i class="bi bi-check-circle text-success"></i> MOA (Notarized)</li>
                        <li class="list-group-item"><i class="bi bi-check-circle text-success"></i> Daily Time Record (DTR)</li>
                        <li class="list-group-item"><i class="bi bi-check-circle text-success"></i> Weekly Report</li>
                        <li class="list-group-item"><i class="bi bi-check-circle text-success"></i> Monthly Appraisal</li>
                        <li class="list-group-item"><i class="bi bi-check-circle text-success"></i> Certificate of Completion</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
