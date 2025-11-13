@extends('layouts.app')

@section('title', 'Request Book')

@section('page-title', 'Request Book')

@section('sidebar-menu')
    <a href="{{ route('student.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('student.myBorrowedBooks') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i><span> My Borrowed Books</span>
    </a>
    <a href="{{ route('student.requestBook') }}" class="nav-link active">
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
            <h5 class="card-title mb-4">Request a Book</h5>
            <form method="POST" action="{{ route('student.requestBook') }}">
                @csrf
                <div class="mb-3">
                    <label for="book_id" class="form-label">Select Book</label>
                    <select class="form-select" id="book_id" name="book_id" required>
                        <option value="">Choose a book...</option>
                        @foreach($availableBooks ?? [] as $book)
                        <option value="{{ $book->id }}">{{ $book->title }} by {{ $book->author }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="notes" class="form-label">Notes (Optional)</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-success">Submit Request</button>
            </form>
        </div>
    </div>
@endsection

