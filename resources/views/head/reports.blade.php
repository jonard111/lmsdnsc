@extends('layouts.app')

@section('title', 'Reports')

@section('page-title', 'Reports')

@section('sidebar-menu')
    <a href="{{ route('head.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i> <span>Dashboard</span>
    </a>
    <a href="{{ route('head.studentRecord') }}" class="nav-link">
        <i class="fas fa-users me-2"></i> <span>Student Record</span>
    </a>
    <a href="{{ route('head.announcements') }}" class="nav-link">
        <i class="fas fa-bullhorn me-2"></i> <span>Announcements</span>
    </a>
    <a href="{{ route('head.reports') }}" class="nav-link active">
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
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-0">
            <h5 class="mb-3 fw-bold"><i class="fas fa-chart-line me-2 text-success"></i> Generate Reports</h5>
            <form method="GET" action="{{ route('head.reports') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small">Report Type</label>
                        <select class="form-select" name="report_type">
                            <option value="borrow">Borrow Transactions</option>
                            <option value="return">Return Reports</option>
                            <option value="reservation">Reservation Summary</option>
                            <option value="user">User Activity</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Start Date</label>
                        <input type="date" class="form-control" name="start_date">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">End Date</label>
                        <input type="date" class="form-control" name="end_date">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">&nbsp;</label>
                        <button type="submit" class="btn btn-success w-100">Generate</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Report Results</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Transaction</th>
                            <th>User</th>
                            <th>Book</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData ?? [] as $report)
                        <tr>
                            <td>{{ $report->created_at->format('M d, Y') }}</td>
                            <td>{{ $report->type }}</td>
                            <td>{{ $report->user->name ?? 'N/A' }}</td>
                            <td>{{ $report->book->title ?? 'N/A' }}</td>
                            <td><span class="badge bg-success">Completed</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No report data available. Generate a report to view results.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

