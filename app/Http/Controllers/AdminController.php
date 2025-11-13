<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ebook;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalReports = 2; // Placeholder - implement reports later
        $activeAnnouncements = Announcement::where('is_active', true)->count();
        $lastAnnouncementDate = Announcement::latest()->first()?->created_at?->format('M d, Y') ?? 'N/A';
        $totalEbooks = Ebook::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalReports',
            'activeAnnouncements',
            'lastAnnouncementDate',
            'totalEbooks'
        ));
    }

    public function books()
    {
        return view('admin.books');
    }

    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function reports()
    {
        return view('admin.reports');
    }

    public function announcements()
    {
        $announcements = Announcement::latest()->paginate(10);
        return view('admin.announcements', compact('announcements'));
    }
}
