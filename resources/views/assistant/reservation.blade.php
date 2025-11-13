@extends('layouts.app')

@section('title', 'Reservation')

@section('page-title', 'Reservation')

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
    <a href="{{ route('assistant.reservation') }}" class="nav-link active">
        <i class="fas fa-bookmark me-2"></i><span>Reservation</span>
    </a>
    <a href="{{ route('assistant.notifications') }}" class="nav-link">
        <i class="fas fa-solid fa-bell me-2"></i><span>Notification</span>
    </a>
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <h3 class="mb-0">Manage Reservation</h3>
        <div class="col-md-6 col-lg-3">
            <div class="card card-wrapper position-relative dashboard-card shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Active Reservation</p>
                            <h3 class="mb-0">{{ $activeReservations ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-bookmark fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-wrapper position-relative dashboard-card shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Pending</p>
                            <h3 class="mb-0">{{ $pendingReservations ?? 0 }}</h3>
                        </div>
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Reservations</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Book</th>
                            <th>Reservation Date</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations ?? [] as $reservation)
                        <tr>
                            <td>{{ $reservation->user->name ?? 'N/A' }}</td>
                            <td>{{ $reservation->book->title ?? 'N/A' }}</td>
                            <td>{{ $reservation->reservation_date->format('M d, Y') }}</td>
                            <td>{{ $reservation->expiry_date->format('M d, Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $reservation->status === 'approved' ? 'success' : ($reservation->status === 'cancelled' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($reservation->status) }}
                                </span>
                            </td>
                            <td>
                                @if($reservation->status === 'pending')
                                <button class="btn btn-sm btn-success">Approve</button>
                                <button class="btn btn-sm btn-danger">Cancel</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No reservations found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

