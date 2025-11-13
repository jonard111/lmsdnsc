@extends('layouts.app')

@section('title', 'Announcements')

@section('page-title', 'Announcements')

@section('sidebar-menu')
    <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i> <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.users') }}" class="nav-link">
        <i class="fas fa-users me-2"></i> <span>Manage Users</span>
    </a>
    <a href="{{ route('admin.announcements') }}" class="nav-link active">
        <i class="fas fa-bullhorn me-2"></i><span>Announcements</span>
    </a>
    <a href="{{ route('admin.reports') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i> <span>Reports</span>
    </a>
    <a href="{{ route('admin.books') }}" class="nav-link">
        <i class="fas fa-book-open me-2"></i><span>Books</span>
    </a>
@endsection

@section('content')
    <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h5 class="mb-2 mb-md-0">Announcements</h5>
        <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#createAnnouncementModal">
            <i class="fas fa-plus-circle"></i> Create Announcement
        </button>
    </div>

    <div class="row g-4">
        @forelse($announcements ?? [] as $announcement)
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title">{{ $announcement->title }}</h5>
                        <span class="badge bg-{{ $announcement->is_active ? 'success' : 'secondary' }}">
                            {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <p class="card-text">{{ Str::limit($announcement->content, 150) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Posted: {{ $announcement->created_at->format('M d, Y') }}</small>
                        <div>
                            <button class="btn btn-sm btn-outline-primary">Edit</button>
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">No announcements available. Create one to get started.</div>
        </div>
        @endforelse
    </div>

    <!-- Create Announcement Modal -->
    <div class="modal fade" id="createAnnouncementModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.announcements') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea class="form-control" name="content" rows="5" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="type">
                                <option value="general">General</option>
                                <option value="upcoming">Upcoming</option>
                                <option value="new">New</option>
                                <option value="notice">Notice</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

