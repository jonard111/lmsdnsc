@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('page-title', 'Welcome Student')

@section('sidebar-menu')
    <a href="{{ route('student.dashboard') }}" class="nav-link active">
        <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('student.myBorrowedBooks') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i><span> My Borrowed Books</span>
    </a>
    <a href="{{ route('student.requestBook') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i><span>Request Books</span>
    </a>
    <a href="{{ route('student.announcements') }}" class="nav-link">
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
        <div class="col-md-3">
            <div class="dashboard-card dashboard-card-purple text-center">
                <h5 class="card-title">Borrowed Books</h5>
                <p class="stat text-primary fw-bold fs-3">{{ $borrowedCount ?? 4 }}</p>
                <small class="text-muted">Currently borrowed</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card dashboard-card-orange text-center">
                <h5 class="card-title">Requests</h5>
                <p class="stat text-warning fw-bold fs-3">{{ $pendingRequests ?? 1 }}</p>
                <p class="fs-6 text-muted">Pending approvals</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card dashboard-card-blue text-center">
                <h5 class="card-title">Announcements</h5>
                <p class="stat text-primary fw-bold fs-3">{{ $unreadAnnouncements ?? 8 }}</p>
                <p class="fs-6 text-muted">Unread updates</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card dashboard-card-green text-center">
                <h5 class="card-title">E-Books</h5>
                <p class="stat text-warning fw-bold fs-3">{{ $totalEbooks ?? 25 }}</p>
                <p class="fs-6 text-muted">Access available e-books</p>
            </div>
        </div>
    </div>
    <br>

    <section>
        <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h3 class="mb-2 mb-md-0">My Reading List</h3>
        </div>
        <div class="row row-cols-2 row-cols-md-6 g-3">
            @forelse($readingList ?? [] as $book)
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="card card-wrapper shadow dashboard-card">
                    <img src="{{ asset('images/' . ($book->cover_image ?? 'bookcover1.jpg')) }}" class="card-img-top" alt="{{ $book->title }}" />
                    <div class="card-body p-2">
                        <h5 class="card-title mb-1">{{ $book->title }}</h5>
                        <small class="card-subtitle text-muted">{{ $book->author }}</small>
                    </div>
                    <button class="btn btn-outline-success btn-sm m-2">Continue Reading</button>
                </div>
            </div>
            @empty
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="card card-wrapper shadow dashboard-card">
                    <img src="{{ asset('images/bookcover1.jpg') }}" class="card-img-top" alt="How to Study Smart" />
                    <div class="card-body p-2">
                        <h5 class="card-title mb-1">How to Study Smart</h5>
                        <small class="card-subtitle text-muted">Adam Robinson</small>
                    </div>
                    <button class="btn btn-outline-success btn-sm m-2">Continue Reading</button>
                </div>
            </div>
            @endforelse
        </div>
    </section>
@endsection

