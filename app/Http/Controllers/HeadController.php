<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Reservation;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HeadController extends Controller
{
    public function dashboard()
    {
        $borrowedCount = Borrow::where('status', 'borrowed')->count();
        $returnedCount = Borrow::where('status', 'returned')->count();
        $overdueCount = Borrow::where('status', 'overdue')->count();
        $pendingReservations = Reservation::where('status', 'pending')->count();

        return view('head.dashboard', compact(
            'borrowedCount',
            'returnedCount',
            'overdueCount',
            'pendingReservations'
        ));
    }

    public function books()
    {
        $books = Book::paginate(12);
        return view('head.books', compact('books'));
    }

    public function borrowReturn()
    {
        $borrows = Borrow::with(['user', 'book'])->latest()->paginate(20);
        $borrowedCount = Borrow::where('status', 'borrowed')->count();
        $returnedCount = Borrow::where('status', 'returned')->count();
        $overdueCount = Borrow::where('status', 'overdue')->count();

        return view('head.borrow_return', compact(
            'borrows',
            'borrowedCount',
            'returnedCount',
            'overdueCount'
        ));
    }

    public function reservation()
    {
        $reservations = Reservation::with(['user', 'book'])->latest()->paginate(20);
        return view('head.reservation', compact('reservations'));
    }

    public function reports()
    {
        return view('head.reports');
    }

    public function studentRecord()
    {
        $users = \App\Models\User::where('role', 'student')->latest()->paginate(20);
        return view('head.student_record', compact('users'));
    }

    public function announcements()
    {
        $announcements = Announcement::latest()->paginate(10);
        return view('head.announcements', compact('announcements'));
    }
}
