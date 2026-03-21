@extends('layouts.app')

@section('title', 'Students in ' . $section)

@section('sidebar')
    <a href="/faculty/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/faculty/students" class="nav-link"><i class="bi bi-person-video3"></i> My Students</a>
    <a href="/faculty/documents" class="nav-link"><i class="bi bi-file-earmark"></i> Documents</a>
    <a href="/faculty/incidents" class="nav-link"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
    <a href="/faculty/analytics" class="nav-link"><i class="bi bi-bar-chart"></i> Analytics</a>
    <hr class="my-2">
    <a href="/faculty/sections" class="nav-link active"><i class="bi bi-diagram-3"></i> Sections</a>
    <a href="/faculty/approvals/registrations" class="nav-link"><i class="bi bi-check-circle"></i> Registration Approvals</a>
    <a href="/faculty/approvals/reports" class="nav-link"><i class="bi bi-check-circle"></i> Report Approvals</a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Students in Section: <strong class="text-danger">{{ $section }}</strong></h2>
        <a href="/faculty/sections" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Sections
        </a>
    </div>

    @if ($students->isEmpty())
        <div class="alert alert-info text-center">
            <h5>No students in this section yet.</h5>
            <p class="mb-0">Students will appear here once they register with this section.</p>
        </div>
    @else
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Students Registered ({{ $students->count() }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Date Enrolled</th>
                            <th>Class Schedule</th>
                            <th>Registration Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $registrationCard)
                        <tr>
                            <td class="fw-bold">{{ $registrationCard->student->name }}</td>
                            <td>{{ $registrationCard->student->email }}</td>
                            <td>{{ $registrationCard->student->company->name ?? 'N/A' }}</td>
                            <td>{{ $registrationCard->date_enrolled->format('M d, Y') }}</td>
                            <td>
                                <small class="badge bg-info">{{ $registrationCard->ojt_class_schedule }}</small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $registrationCard->status === 'Approved' ? 'success' : ($registrationCard->status === 'Rejected' ? 'danger' : 'warning') }}">
                                    {{ $registrationCard->status }}
                                </span>
                            </td>
                            <td>
                                <a href="/faculty/students/{{ $registrationCard->student->id }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
