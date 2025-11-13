<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Ebook;
use App\Models\Reservation;
use App\Models\Announcement;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FacultyController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $borrowedCount = Borrow::where('user_id', $user->id)
            ->where('status', 'borrowed')
            ->count();
            
        $pendingRequests = Reservation::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();
            
        $unreadAnnouncements = Announcement::where('is_active', true)
            ->count();
            
        $totalEbooks = Ebook::count();

        return view('faculty.dashboard', compact(
            'borrowedCount',
            'pendingRequests',
            'unreadAnnouncements',
            'totalEbooks'
        ));
    }

    public function books()
    {
        $popularBooks = Book::where('available', '>', 0)
            ->latest()
            ->take(8)
            ->get();
            
        $popularEbooks = Ebook::latest()
            ->take(8)
            ->get();
            
        return view('faculty.books', compact('popularBooks', 'popularEbooks'));
    }

    public function allBooks()
    {
        $books = Book::where('available', '>', 0)->paginate(12);
        return view('faculty.all_book', compact('books'));
    }

    public function allEbooks()
    {
        $ebooks = Ebook::paginate(12);
        return view('faculty.all_ebooks', compact('ebooks'));
    }

    public function myBorrowedBooks()
    {
        $user = Auth::user();
        $borrowedBooks = Borrow::where('user_id', $user->id)
            ->with('book')
            ->latest()
            ->get();
            
        return view('faculty.myborrowedbook', compact('borrowedBooks'));
    }

    public function requestBook()
    {
        $books = Book::where('available', '>', 0)->get();
        return view('faculty.requestbook', compact('books'));
    }

    public function notifications()
    {
        $user = Auth::user();
        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->paginate(10);
            
        return view('faculty.notification', compact('notifications'));
    }

    public function announcements()
    {
        $announcements = Announcement::where('is_active', true)
            ->latest()
            ->get();
            
        return view('faculty.announcement', compact('announcements'));
    }
}
