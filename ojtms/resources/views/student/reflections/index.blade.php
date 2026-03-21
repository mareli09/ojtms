@extends('layouts.app')

@section('title', 'My Reflections')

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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-chat-left"></i> My Reflections</h2>
        @if (!$reflection)
            <a href="/student/reflections/create" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Submit Reflection</a>
        @endif
    </div>

    @if ($reflection)
        <div class="card">
            <div class="card-header">Submitted on {{ $reflection->created_at->format('M d, Y') }}</div>
            <div class="card-body">
                <h6>Internship Experience</h6>
                <p>{{ $reflection->internship_experience }}</p>

                <h6 class="mt-4">Problems Encountered</h6>
                <p>{{ $reflection->problems_encountered }}</p>

                <h6 class="mt-4">Suggestions for Improvement</h6>
                <p>{{ $reflection->suggestions }}</p>

                <h6 class="mt-4">Feedback</h6>
                <p>{{ $reflection->feedback }}</p>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <strong>No reflection submitted yet.</strong> Please submit your OJT reflection after completing your internship.
            <a href="/student/reflections/create" class="btn btn-primary btn-sm ms-2">Submit Now</a>
        </div>
    @endif
</div>
@endsection
