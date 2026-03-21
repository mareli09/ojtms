@extends('layouts.app')

@section('title', 'My Documents')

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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-file-earmark"></i> My Documents</h2>
        <a href="/student/documents/upload" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Upload Document</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Document Type</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Validated By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $doc)
                            <tr>
                                <td><strong>{{ $doc->documentType->name }}</strong></td>
                                <td>
                                    @if ($doc->status === 'Approved')
                                        <span class="badge bg-success">{{ $doc->status }}</span>
                                    @elseif ($doc->status === 'Rejected')
                                        <span class="badge bg-danger">{{ $doc->status }}</span>
                                    @else
                                        <span class="badge bg-warning">{{ $doc->status }}</span>
                                    @endif
                                </td>
                                <td>{{ $doc->created_at->format('M d, Y') }}</td>
                                <td>{{ $doc->validator ? $doc->validator->last_name : '-' }}</td>
                                <td>
                                    @if (!$doc->locked)
                                        <a href="#" class="btn btn-sm btn-outline-primary">Download</a>
                                    @else
                                        <small class="text-muted">Locked</small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No documents uploaded yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $documents->links() }}
        </div>
    </div>
</div>
@endsection
