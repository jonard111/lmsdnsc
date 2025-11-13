@extends('layouts.app')

@section('title', 'Announcements')

@section('page-title', 'Announcements')

@section('sidebar-menu')
    <a href="{{ route('head.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i> <span>Dashboard</span>
    </a>
    <a href="{{ route('head.studentRecord') }}" class="nav-link">
        <i class="fas fa-users me-2"></i> <span>Student Record</span>
    </a>
    <a href="{{ route('head.announcements') }}" class="nav-link active">
        <i class="fas fa-bullhorn me-2"></i> <span>Announcements</span>
    </a>
    <a href="{{ route('head.reports') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i> <span>Reports</span>
    </a>
    <a href="{{ route('head.books') }}" class="nav-link">
        <i class="fas fa-book-open me-2"></i> <span>Books</span>
    </a>
    <a href="{{ route('head.borrowReturn') }}" class="nav-link">
        <i class="fas fa-file-import me-2"></i> <span>Borrow/Return</span>
    </a>
    <a href="{{ route('head.reservation') }}" class="nav-link">
        <i class="fas fa-bookmark me-2"></i> <span>Reservation</span>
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
            <div class="alert alert-info">No announcements available.</div>
        </div>
        @endforelse
    </div>
@endsection

