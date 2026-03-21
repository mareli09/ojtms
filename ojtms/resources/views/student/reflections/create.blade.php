@extends('layouts.app')

@section('title', 'Submit Reflection')

@section('sidebar')
    <a href="/student/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/student/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/student/dtr" class="nav-link"><i class="bi bi-calendar-check"></i> DTR Records</a>
    <a href="/student/calendar" class="nav-link"><i class="bi bi-calendar"></i> My Calendar</a>
    <a href="/student/incidents" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/student/reflections" class="nav-link active"><i class="bi bi-chat-left"></i> Reflections</a>
    <a href="/student/chat" class="nav-link"><i class="bi bi-robot"></i> AI Assistant</a>
    <hr class="my-2">
    <a href="/student/submissions/register" class="nav-link"><i class="bi bi-form-check"></i> Submissions</a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="mb-4">OJT Reflection Form</h2>

            <div class="card">
                <div class="card-body">
                    <form action="/student/reflections" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Internship Experience*</label>
                            <textarea name="internship_experience" class="form-control @error('internship_experience') is-invalid @enderror" rows="4" placeholder="Describe your internship experience in detail..." required></textarea>
                            @error('internship_experience') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Problems Encountered*</label>
                            <textarea name="problems_encountered" class="form-control @error('problems_encountered') is-invalid @enderror" rows="4" placeholder="What challenges did you face during your internship?" required></textarea>
                            @error('problems_encountered') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Suggestions for Improvement*</label>
                            <textarea name="suggestions" class="form-control @error('suggestions') is-invalid @enderror" rows="4" placeholder="What improvements would you suggest for the OJT program?" required></textarea>
                            @error('suggestions') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Feedback*</label>
                            <textarea name="feedback" class="form-control @error('feedback') is-invalid @enderror" rows="4" placeholder="General feedback about your experience..." required></textarea>
                            @error('feedback') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="alert alert-info">
                            <strong>Note:</strong> This reflection will help improve our OJT program. Thank you for your valuable feedback!
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Submit Reflection</button>
                            <a href="/student/reflections" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
