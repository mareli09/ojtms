@extends('layouts.app')

@section('title', 'Manage Announcements')

@section('sidebar')
    <a href="/admin/dashboard" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/admin/users" class="nav-link"><i class="bi bi-people"></i> User Management</a>
    <a href="/admin/cms" class="nav-link"><i class="bi bi-gear"></i> CMS Settings</a>
    <a href="/admin/cms/announcements" class="nav-link active"><i class="bi bi-megaphone"></i> Announcements</a>
@endsection

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Manage Announcements</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Post New Announcement</h5>
                </div>
                <div class="card-body">
                    <form action="/admin/cms/announcements" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Title*</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Announcement title" required>
                            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Content*</label>
                            <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="6" placeholder="Announcement content" required></textarea>
                            @error('content') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-send"></i> Post Announcement
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-list"></i> All Announcements ({{ $announcements->total() }})</h5>
                </div>
                <div class="card-body">
                    @forelse($announcements as $announcement)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">{{ $announcement->title }}</h6>
                                <p class="text-muted small mb-2">{{ $announcement->created_at->format('M d, Y H:i') }}</p>
                                <p class="mb-2">{{ Str::limit($announcement->content, 100) }}</p>
                            </div>
                            <div>
                                <span class="badge @if($announcement->is_active) bg-success @else bg-secondary @endif">
                                    {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>

                        <div class="btn-group btn-group-sm" role="group">
                            <form action="/admin/cms/announcements/{{ $announcement->id }}/toggle" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn @if($announcement->is_active) btn-warning @else btn-success @endif">
                                    <i class="bi bi-toggle-on"></i> {{ $announcement->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>

                            <form action="/admin/cms/announcements/{{ $announcement->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="alert alert-info text-center">
                        No announcements yet. Create one above!
                    </div>
                    @endforelse

                    @if($announcements->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $announcements->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
