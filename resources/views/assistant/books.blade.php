@extends('layouts.app')

@section('title', 'Books')

@section('page-title', 'Books')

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
    <a href="{{ route('assistant.books') }}" class="nav-link active">
        <i class="fas fa-book-open me-2"></i><span>Books</span>
    </a>
@endsection

@section('content')
    <section>
        <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h5 class="mb-2 mb-md-0">Most Popular Books</h5>
            <a href="{{ route('assistant.allBooks') }}" class="btn btn-outline-primary btn-sm">View All</a>
        </div>

        <div class="row row-cols-2 row-cols-md-6 g-3">
            @forelse($popularBooks ?? [] as $book)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card card-wrapper position-relative dashboard-card shadow">
                    <span class="badge-status badge-completed">NEW</span>
                    <img src="{{ asset('images/' . ($book->cover_image ?? 'bookcover3.jpg')) }}" class="card-img-top" alt="{{ $book->title }}" />
                    <div class="card-body p-2">
                        <h5 class="card-title mb-1">{{ $book->title }}</h5>
                        <small class="card-subtitle text-muted">{{ $book->author }}</small>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card card-wrapper position-relative dashboard-card shadow">
                    <span class="badge-status badge-completed">NEW</span>
                    <img src="{{ asset('images/bookcover3.jpg') }}" class="card-img-top" alt="Atomic Habits" />
                    <div class="card-body p-2">
                        <h5 class="card-title mb-1">Atomic Habits</h5>
                        <small class="card-subtitle text-muted">James Clear</small>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </section>

    <section>
        <div class="section-header d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h5 class="mb-2 mb-md-0">Most Popular E-Books</h5>
            <a href="{{ route('assistant.allEbooks') }}" class="btn btn-outline-primary btn-sm">View All</a>
        </div>

        <div class="row row-cols-2 row-cols-md-6 g-3">
            @forelse($popularEbooks ?? [] as $ebook)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card card-wrapper position-relative dashboard-card shadow">
                    <span class="badge-status badge-completed">NEW</span>
                    <img src="{{ asset('images/' . ($ebook->cover_image ?? 'bookcover3.jpg')) }}" class="card-img-top" alt="{{ $ebook->title }}" />
                    <div class="card-body p-2">
                        <h5 class="card-title mb-1">{{ $ebook->title }}</h5>
                        <small class="card-subtitle text-muted">{{ $ebook->author }}</small>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card card-wrapper position-relative dashboard-card shadow">
                    <span class="badge-status badge-completed">NEW</span>
                    <img src="{{ asset('images/bookcover3.jpg') }}" class="card-img-top" alt="Atomic Habits" />
                    <div class="card-body p-2">
                        <h5 class="card-title mb-1">Atomic Habits</h5>
                        <small class="card-subtitle text-muted">James Clear</small>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </section>
@endsection

