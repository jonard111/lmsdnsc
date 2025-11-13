@extends('layouts.app')

@section('title', 'Announcements')

@section('page-title', 'Announcements')

@section('sidebar-menu')
    <a href="{{ route('student.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('student.myBorrowedBooks') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i><span> My Borrowed Books</span>
    </a>
    <a href="{{ route('student.requestBook') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i><span>Request Books</span>
    </a>
    <a href="{{ route('student.announcements') }}" class="nav-link active">
        <i class="fas fa-bullhorn me-2"></i><span>Announcements</span>
    </a>
    <a href="{{ route('student.notifications') }}" class="nav-link">
        <i class="fas fa-solid fa-bell me-2"></i><span>Notification</span>
    </a>
    <a href="{{ route('student.books') }}" class="nav-link">
        <i class="fas fa-book-open me-2"></i><span>Books</span>
    </a>
@endsection

@section('content')
    <div class="row g-4">
        @forelse($announcements ?? [] as $announcement)
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title">{{ $announcement->title }}</h5>
                        <span class="badge bg-{{ $announcement->type === 'upcoming' ? 'info' : ($announcement->type === 'new' ? 'success' : 'warning') }}">
                            {{ ucfirst($announcement->type) }}
                        </span>
                    </div>
                    <p class="card-text">{{ $announcement->content }}</p>
                    <small class="text-muted">Posted: {{ $announcement->created_at->format('M d, Y') }}</small>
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

