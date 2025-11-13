@extends('layouts.app')

@section('title', 'Notifications')

@section('page-title', 'Notifications')

@section('sidebar-menu')
    <a href="{{ route('faculty.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('faculty.myBorrowedBooks') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i><span> My Borrowed Books</span>
    </a>
    <a href="{{ route('faculty.requestBook') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i><span>Request Books</span>
    </a>
    <a href="{{ route('faculty.announcements') }}" class="nav-link">
        <i class="fas fa-bullhorn me-2"></i><span>Announcements</span>
    </a>
    <a href="{{ route('faculty.notifications') }}" class="nav-link active">
        <i class="fas fa-solid fa-bell me-2"></i><span>Notification</span>
    </a>
    <a href="{{ route('faculty.books') }}" class="nav-link">
        <i class="fas fa-book-open me-2"></i><span>Books</span>
    </a>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-4">Notifications</h5>
            <div class="list-group">
                @forelse($notifications ?? [] as $notification)
                <div class="list-group-item {{ !$notification->is_read ? 'list-group-item-warning' : '' }}">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">{{ $notification->title }}</h6>
                        <small>{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                    <p class="mb-1">{{ $notification->message }}</p>
                    @if($notification->link)
                    <a href="{{ $notification->link }}" class="btn btn-sm btn-outline-primary">View</a>
                    @endif
                </div>
                @empty
                <div class="alert alert-info">No notifications available.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

