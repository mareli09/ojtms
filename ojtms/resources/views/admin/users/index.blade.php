@extends('layouts.app')

@section('title', 'Users Management')

@section('sidebar')
    <a href="/admin/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/users" class="nav-link active"><i class="bi bi-people"></i> User Management</a>
    <a href="/admin/cms" class="nav-link"><i class="bi bi-gear"></i> CMS Settings</a>
    <a href="/admin/cms/announcements" class="nav-link"><i class="bi bi-megaphone"></i> Announcements</a>
    <a href="/admin/reports" class="nav-link"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people"></i> User Management</h2>
        <a href="/admin/users/create" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add User</a>
    </div>

    <div class="card">
        <div class="card-header">All Users</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td><strong>{{ $user->username }}</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($user->role) }}</span>
                                </td>
                                <td>
                                    @if ($user->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="/admin/users/{{ $user->id }}/edit" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="/admin/users/{{ $user->id }}" class="btn btn-sm btn-outline-info">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No users found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
