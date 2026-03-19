@extends('layouts.app')

@section('title', 'Edit User')

@section('sidebar')
    <a href="/admin/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/users" class="nav-link active"><i class="bi bi-people"></i> User Management</a>
    <a href="/admin/cms" class="nav-link"><i class="bi bi-gear"></i> CMS Settings</a>
    <a href="/admin/cms/announcements" class="nav-link"><i class="bi bi-megaphone"></i> Announcements</a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <h2 class="mb-4">Edit User</h2>

            <div class="card">
                <div class="card-body">
                    <form action="/admin/users/{{ $user->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ $user->username }}" disabled>
                            <small class="text-muted">Cannot be changed</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <input type="text" name="role" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Account Status</label>
                            <div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" value="1" id="active" @checked($user->status) required>
                                    <label class="form-check-label" for="active">Active</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" value="0" id="inactive" @checked(!$user->status) required>
                                    <label class="form-check-label" for="inactive">Inactive</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Created</label>
                            <input type="text" class="form-control" value="{{ $user->created_at->format('M d, Y H:i') }}" disabled>
                        </div>

                        <div class="alert alert-info">
                            <strong>Info:</strong> Only the status can be changed. To modify other details, delete and recreate the user.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Update Status</button>
                            <a href="/admin/users" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
