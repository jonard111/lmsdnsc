@extends('layouts.app')

@section('title', 'My Borrowed Books')

@section('page-title', 'My Borrowed Books')

@section('sidebar-menu')
    <a href="{{ route('student.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('student.myBorrowedBooks') }}" class="nav-link active">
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
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-4">My Borrowed Books</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowedBooks ?? [] as $borrow)
                        <tr>
                            <td>{{ $borrow->book->title ?? 'N/A' }}</td>
                            <td>{{ $borrow->book->author ?? 'N/A' }}</td>
                            <td>{{ $borrow->borrow_date->format('M d, Y') }}</td>
                            <td>{{ $borrow->due_date->format('M d, Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $borrow->status === 'returned' ? 'success' : ($borrow->status === 'overdue' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($borrow->status) }}
                                </span>
                            </td>
                            <td>
                                @if($borrow->status !== 'returned')
                                <button class="btn btn-sm btn-outline-primary">Return</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No borrowed books found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

