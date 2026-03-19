@extends('layouts.app')

@section('title', 'CMS Settings')

@section('sidebar')
    <a href="/admin/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/users" class="nav-link"><i class="bi bi-people"></i> User Management</a>
    <a href="/admin/cms" class="nav-link active"><i class="bi bi-gear"></i> CMS Settings</a>
    <a href="/admin/cms/announcements" class="nav-link"><i class="bi bi-megaphone"></i> Announcements</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">CMS Settings</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-10">
            <form action="/admin/cms/settings" method="POST">
                @csrf

                <!-- About Section -->
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> About OJTMS</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">About Description</label>
                            <textarea name="about" class="form-control @error('about') is-invalid @enderror" rows="5" required>{{ $cms['about'] }}</textarea>
                            @error('about') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                <!-- Mission Section -->
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-target"></i> Mission</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Mission Statement</label>
                            <textarea name="mission" class="form-control @error('mission') is-invalid @enderror" rows="5" required>{{ $cms['mission'] }}</textarea>
                            @error('mission') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                <!-- Vision Section -->
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-eye"></i> Vision</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Vision Statement</label>
                            <textarea name="vision" class="form-control @error('vision') is-invalid @enderror" rows="5" required>{{ $cms['vision'] }}</textarea>
                            @error('vision') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-telephone"></i> Contact Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror" value="{{ $cms['contact_email'] }}" required>
                            @error('contact_email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="contact_phone" class="form-control @error('contact_phone') is-invalid @enderror" value="{{ $cms['contact_phone'] }}" required>
                            @error('contact_phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="contact_address" class="form-control @error('contact_address') is-invalid @enderror" rows="3" required>{{ $cms['contact_address'] }}</textarea>
                            @error('contact_address') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-danger btn-lg">
                        <i class="bi bi-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
