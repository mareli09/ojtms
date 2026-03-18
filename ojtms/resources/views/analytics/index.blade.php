@extends('layouts.app')

@section('title', 'Faculty Analytics')

@section('sidebar')
    <a href="/faculty/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/faculty/analytics" class="nav-link active"><i class="bi bi-bar-chart"></i> Analytics</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-bar-chart"></i> OJT Analytics</h2>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Most Common Problems</div>
                <div class="card-body">
                    <canvas id="problemsChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Fastest OJT Completions</div>
                <div class="card-body">
                    <canvas id="completionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">AI Generated Summary</div>
        <div class="card-body">
            <p><strong>Report Period:</strong> Current Month</p>
            <p><strong>Most Common Issue:</strong> Delayed document submissions</p>
            <p><strong>Average Completion Time:</strong> 3.5 months</p>
            <p><strong>Students With Incidents:</strong> 2 out of 10</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const ctx1 = document.getElementById('problemsChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: ['Delayed Documents', 'Workload Issues', 'Equipment Problems', 'Safety Concerns'],
            datasets: [{
                label: 'Frequency',
                data: [8, 3, 2, 1],
                backgroundColor: ['#667eea', '#764ba2', '#e74c3c', '#f39c12']
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    const ctx2 = document.getElementById('completionChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['STU-001', 'STU-002', 'STU-003'],
            datasets: [{
                label: 'Days to Complete',
                data: [95, 110, 100],
                backgroundColor: ['#28a745', '#17a2b8', '#6f42c1']
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
</script>
@endpush
@endsection
