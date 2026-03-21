@extends('layouts.app')

@section('title', 'Create DTR Record')

@section('sidebar')
    <a href="/student/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/student/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/student/dtr" class="nav-link active"><i class="bi bi-calendar-check"></i> DTR Records</a>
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
            <h2 class="mb-4">Log Daily Time Record</h2>

            <div class="card">
                <div class="card-body">
                    <form action="/student/dtr" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Date Worked</label>
                            <input type="date" name="date_worked" class="form-control @error('date_worked') is-invalid @enderror" required>
                            @error('date_worked') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Hours Rendered</label>
                            <input type="number" name="hours_rendered" class="form-control @error('hours_rendered') is-invalid @enderror" step="0.5" min="0" max="24" required>
                            @error('hours_rendered') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload DTR File (signed by supervisor)</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.doc,.docx" required>
                            @error('file') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Submit DTR</button>
                            <a href="/student/dtr" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
