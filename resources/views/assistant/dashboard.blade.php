@extends('layouts.app')

@section('title', 'Assistant Dashboard')

@section('page-title', 'Welcome Assistant')

@section('sidebar-menu')
    <a href="{{ route('assistant.dashboard') }}" class="nav-link active">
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
    <div class="row g-4">
        <div class="col-md-3">
            <div class="dashboard-card dashboard-card-blue text-center">
                <div class="dashboard-icon dashboard-icon-blue mx-auto mb-3">
                    <i class="fas fa-book"></i>
                </div>
                <h5 class="card-title">Total Books</h5>
                <p class="stat text-success fw-bold fs-3">{{ $totalBooks ?? 50 }}</p>
                <small class="text-muted">Available in library</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card dashboard-card-green text-center">
                <div class="dashboard-icon dashboard-icon-green mx-auto mb-3">
                    <i class="fas fa-users"></i>
                </div>
                <h5 class="card-title">Student Records</h5>
                <p class="fs-6 text-muted">Manage and update students</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card dashboard-card-purple text-center">
                <div class="dashboard-icon dashboard-icon-purple mx-auto mb-3">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h5 class="card-title">📑 Borrow/Return</h5>
                <p class="fs-6 text-muted">Track borrowing history</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card dashboard-card-orange text-center">
                <div class="dashboard-icon dashboard-icon-orange mx-auto mb-3">
                    <i class="fas fa-laptop"></i>
                </div>
                <h5 class="card-title">E-Books</h5>
                <p class="fs-6 text-muted">Access library e-books</p>
            </div>
        </div>
    </div>

    <div class="card shadow-sm card-body mt-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Recent Library Transactions</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date & Time</th>
                            <th>Activity</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions ?? [] as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('M d, h:i A') }}</td>
                            <td><i class="fas {{ $transaction->icon }} text-primary"></i> {{ $transaction->activity }}</td>
                            <td>{{ $transaction->details }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td>Oct 4, 10:15 AM</td>
                            <td><i class="fas fa-book-reader text-primary"></i> Borrowed</td>
                            <td>John Paul Mendoza borrowed <strong>"I Keep Waking Up At 2 AM"</strong></td>
                        </tr>
                        <tr>
                            <td>Oct 4, 9:30 AM</td>
                            <td><i class="fas fa-undo-alt text-success"></i> Returned</td>
                            <td>Jonard Basillote returned <strong>"Atomic Habits"</strong> <span class="text-danger">(2 days overdue)</span></td>
                        </tr>
                        <tr>
                            <td>Oct 4, 9:35 AM</td>
                            <td><i class="fas fa-wallet text-warning"></i> Fine Paid</td>
                            <td><strong>₱100.00</strong> fine paid by Jonard Basillote.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

