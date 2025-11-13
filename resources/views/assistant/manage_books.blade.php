@extends('layouts.app')

@section('title', 'Manage Books')

@section('page-title', 'Manage Books')

@section('sidebar-menu')
    <a href="{{ route('assistant.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('assistant.manageBooks') }}" class="nav-link active">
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
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Manage Books</h5>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBookModal">
            <i class="fas fa-plus"></i> Add New Book
        </button>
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
                <div class="p-2">
                    <button class="btn btn-sm btn-outline-primary w-100 mb-1">Edit</button>
                    <button class="btn btn-sm btn-outline-danger w-100">Delete</button>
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

