@extends('layouts.app')

@section('title', 'All Books')

@section('page-title', 'All Books')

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
    <a href="{{ route('assistant.notifications') }}" class="nav-link">
        <i class="fas fa-solid fa-bell me-2"></i><span>Notification</span>
    </a>
@endsection

@section('content')
    <div class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Search book..." id="searchInput">
            <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-6 g-3">
        @forelse($books ?? [] as $book)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card card-wrapper shadow dashboard-card">
                <span class="badge-status badge-completed">Available: {{ $book->available ?? 0 }}</span>
                <img src="{{ asset('images/' . ($book->cover_image ?? 'bookcover1.jpg')) }}" class="card-img-top" alt="{{ $book->title }}" />
                <div class="card-body p-2">
                    <h5 class="card-title mb-1">{{ $book->title }}</h5>
                    <small class="card-subtitle text-muted">{{ $book->author }}</small>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">No books available.</div>
        </div>
        @endforelse
    </div>
@endsection

