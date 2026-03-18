@extends('layouts.app')

@section('title', 'Internship Calendar')

@section('sidebar')
    <a href="/student/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/student/calendar" class="nav-link active"><i class="bi bi-calendar"></i> Calendar</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-calendar"></i> My Internship Schedule</h2>

    @if ($internship)
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Internship Details</div>
                    <div class="card-body">
                        <p><strong>Start Date:</strong> {{ $internship->start_date->format('M d, Y') }}</p>
                        <p><strong>End Date:</strong> {{ $internship->end_date->format('M d, Y') }}</p>
                        <p><strong>Include Weekends:</strong> {{ $internship->include_weekends ? 'Yes' : 'No' }}</p>
                        <p><strong>Exclude Weekends:</strong> {{ $internship->exclude_weekends ? 'Yes' : 'No' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Duration</div>
                    <div class="card-body">
                        <h3>
                            @php
                                $days = $internship->start_date->diffInDays($internship->end_date);
                                $weeks = floor($days / 7);
                                $months = floor($days / 30);
                            @endphp
                            {{ $weeks }} weeks
                        </h3>
                        <small class="text-muted">{{ $days }} total days · {{ $months }} months</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Calendar View</div>
            <div class="card-body">
                <p class="text-muted text-center py-5">
                    <i class="bi bi-calendar-event" style="font-size: 3rem;"></i>
                    <br>Full calendar integration with holiday marking coming soon
                </p>
            </div>
        </div>
    @else
        <div class="alert alert-warning">
            <strong>No internship schedule assigned yet.</strong> Please contact your faculty coordinator.
        </div>
    @endif
</div>
@endsection
