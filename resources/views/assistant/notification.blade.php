@extends('layouts.app')

@section('title', 'Notifications')

@section('page-title', 'Notifications')

@section('sidebar-menu')
    <a href="{{ route('assistant.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('assistant.manageBooks') }}" class="nav-link">
        <i class="fas fa-book-open me-2"></i><span> Manage Books</span>
    </a>
    <a href="{{ route('assistant.student') }}" class="nav-link">
        <i class="fas fa-users me-2"></i><span>Student Records</span>
    </a>
    <a href="{{ route('assistant.borrowReturn') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i><span>Borrow & Return</span>
    </a>
    <a href="{{ route('assistant.reservation') }}" class="nav-link">
        <i class="fas fa-bookmark me-2"></i><span>Reservation</span>
    </a>
    <a href="{{ route('assistant.notifications') }}" class="nav-link active">
        <i class="fas fa-solid fa-bell me-2"></i><span>Notification</span>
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

