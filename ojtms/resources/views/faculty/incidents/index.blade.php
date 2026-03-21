@extends('layouts.app')

@section('title', 'Incidents Management')

@section('sidebar')
    <a href="/faculty/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/faculty/students" class="nav-link"><i class="bi bi-person-video3"></i> My Students</a>
    <a href="/faculty/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/faculty/incidents" class="nav-link active"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/faculty/analytics" class="nav-link"><i class="bi bi-bar-chart"></i> Analytics</a>
    <hr class="my-2">
    <a href="/faculty/sections" class="nav-link"><i class="bi bi-diagram-3"></i> Sections</a>
    <a href="/faculty/approvals/registrations" class="nav-link"><i class="bi bi-check-circle"></i> Registration Approvals</a>
    <a href="/faculty/approvals/reports" class="nav-link"><i class="bi bi-check-circle"></i> Report Approvals</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-exclamation-triangle"></i> Incident Reports</h2>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Description</th>
                            <th>Date Reported</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($incidents as $incident)
                            <tr>
                                <td><strong>{{ $incident->student->student_id }}</strong></td>
                                <td>{{ substr($incident->description, 0, 40) }}...</td>
                                <td>{{ $incident->date_reported->format('M d, Y') }}</td>
                                <td>
                                    @if ($incident->status === 'Under Review')
                                        <span class="badge bg-warning">Under Review</span>
                                    @elseif ($incident->status === 'Resolved')
                                        <span class="badge bg-success">Resolved</span>
                                    @else
                                        <span class="badge bg-danger">Pulled Out</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="/faculty/incidents/{{ $incident->id }}/update" method="POST" style="display: inline;">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm" style="width: 120px; display: inline-block;">
                                            <option value="Under Review" @selected($incident->status === 'Under Review')>Under Review</option>
                                            <option value="Resolved" @selected($incident->status === 'Resolved')>Resolved</option>
                                            <option value="Student Pulled Out" @selected($incident->status === 'Student Pulled Out')>Pulled Out</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No incident reports</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $incidents->links() }}
        </div>
    </div>
</div>
@endsection
