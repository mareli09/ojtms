@extends('layouts.app')

@section('title', 'My DTR Records')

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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calendar-check"></i> My DTR Records</h2>
        <a href="/student/dtr/create" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add DTR</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Date Worked</th>
                            <th>Hours Rendered</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr>
                                <td>{{ $record->date_worked->format('M d, Y') }}</td>
                                <td><strong>{{ $record->hours_rendered }} hrs</strong></td>
                                <td>{{ $record->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="/student/dtr/{{ $record->id }}/edit" class="btn btn-sm btn-outline-primary">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No DTR records yet. Start logging your hours!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($records->count() > 0)
                <div class="alert alert-info mt-3">
                    <strong>Total Hours:</strong> {{ $records->sum('hours_rendered') }} / 500 hours required
                </div>
            @endif
            {{ $records->links() }}
        </div>
    </div>
</div>
@endsection
