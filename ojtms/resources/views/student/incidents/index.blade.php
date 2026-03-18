@extends('layouts.app')

@section('title', 'Student Incidents')

@section('sidebar')
    <a href="/student/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/student/incidents" class="nav-link active"><i class="bi bi-exclamation-triangle"></i> Incidents</a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-exclamation-triangle"></i> My Incident Reports</h2>
        <a href="/student/incidents/create" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Report Incident</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Date Reported</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($incidents as $incident)
                            <tr>
                                <td>{{ $incident->date_reported->format('M d, Y') }}</td>
                                <td>{{ substr($incident->description, 0, 50) }}...</td>
                                <td><span class="badge bg-{{ $incident->status === 'Resolved' ? 'success' : 'warning' }}">{{ $incident->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No incidents reported</td>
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
