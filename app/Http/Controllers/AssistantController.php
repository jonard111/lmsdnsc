<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Reservation;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssistantController extends Controller
{
    public function dashboard()
    {
        $borrowedCount = Borrow::where('status', 'borrowed')->count();
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $totalBooks = Book::count();
        $totalStudents = User::where('role', 'student')->count();

        return view('assistant.dashboard', compact(
            'borrowedCount',
            'pendingReservations',
            'totalBooks',
            'totalStudents'
        ));
    }

    public function books()
    {
        $popularBooks = Book::where('available', '>', 0)
            ->latest()
            ->take(8)
            ->get();
            
        $popularEbooks = \App\Models\Ebook::latest()
            ->take(8)
            ->get();
            
        return view('assistant.books', compact('popularBooks', 'popularEbooks'));
    }

    public function allBooks()
    {
        $books = Book::paginate(12);
        return view('assistant.all_book', compact('books'));
    }

    public function allEbooks()
    {
        $ebooks = \App\Models\Ebook::paginate(12);
        return view('assistant.all_ebooks', compact('ebooks'));
    }

    public function borrowReturn()
    {
        $borrows = Borrow::with(['user', 'book'])->latest()->paginate(20);
        return view('assistant.borrow_return', compact('borrows'));
    }

    public function reservation()
    {
        $reservations = Reservation::with(['user', 'book'])->latest()->paginate(20);
        return view('assistant.reservation', compact('reservations'));
    }

    public function manageBooks()
    {
        $books = Book::latest()->paginate(20);
        return view('assistant.manage_books', compact('books'));
    }

    public function student()
    {
        $students = User::where('role', 'student')->latest()->paginate(20);
        return view('assistant.student', compact('students'));
    }

    public function notifications()
    {
        $user = Auth::user();
        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->paginate(10);
            
        return view('assistant.notification', compact('notifications'));
    }
}
