@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('sidebar')
    <a href="/admin/dashboard" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/users" class="nav-link"><i class="bi bi-people"></i> User Management</a>
    <a href="/admin/cms" class="nav-link"><i class="bi bi-gear"></i> CMS Settings</a>
    <a href="/admin/cms/announcements" class="nav-link"><i class="bi bi-megaphone"></i> Announcements</a>
    <a href="/admin/reports" class="nav-link"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Total Users</h5>
                    <h3 class="text-primary">{{ $totalUsers }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Admins</h5>
                    <h3 class="text-info">{{ $admins }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Faculty</h5>
                    <h3 class="text-warning">{{ $faculty }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">Students</h5>
                    <h3 class="text-success">{{ $students }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">User Registration Trend</div>
                <div class="card-body">
                    <canvas id="registrationChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">User Distribution</div>
                <div class="card-body">
                    <canvas id="distributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <a href="/admin/users/create" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add New User</a>
            <a href="/admin/reports" class="btn btn-secondary"><i class="bi bi-download"></i> Download Reports</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Registration trend chart
    const ctx1 = document.getElementById('registrationChart').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: @json($usersPerMonth->pluck('month')),
            datasets: [{
                label: 'New Users',
                data: @json($usersPerMonth->pluck('count')),
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Distribution chart
    const ctx2 = document.getElementById('distributionChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Admin', 'Faculty', 'Student'],
            datasets: [{
                data: [{{ $admins }}, {{ $faculty }}, {{ $students }}],
                backgroundColor: ['#667eea', '#764ba2', '#f39c12'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endpush
@endsection
