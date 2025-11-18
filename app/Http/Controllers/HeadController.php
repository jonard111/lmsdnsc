<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Reservation;
use App\Models\Announcement;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        $popularBooks = Book::where('available', '>', 0)
            ->latest()
            ->take(8)
            ->get();
            
        $popularEbooks = \App\Models\Ebook::latest()
            ->take(8)
            ->get();
            
        return view('head.books', compact('popularBooks', 'popularEbooks'));
    }

    public function allBooks()
    {
        $books = Book::with('category')->paginate(12);
        $categories = Category::where('is_active', true)->get();
        return view('head.all_book', compact('books', 'categories'));
    }

    public function storeBook(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'quantity' => 'required|integer|min:1',
            'category_id' => 'nullable|exists:categories,id',
            'publication_year' => 'nullable|integer|min:1901|max:' . min(2155, date('Y')),
            'publisher' => 'nullable|string|max:255',
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $image = $request->file('cover_image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $validatedData['cover_image'] = $imageName;
        }

        // Set available to quantity initially
        $validatedData['available'] = $validatedData['quantity'];
        $validatedData['borrow_count'] = 0;

        Book::create($validatedData);

        return redirect()->route('head.allBooks')->with('success', 'Book added successfully!');
    }

    public function editBook($id)
    {
        $book = Book::findOrFail($id);
        return response()->json($book);
    }

    public function updateBook(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'quantity' => 'required|integer|min:1',
            'category_id' => 'nullable|exists:categories,id',
            'publication_year' => 'nullable|integer|min:1901|max:' . min(2155, date('Y')),
            'publisher' => 'nullable|string|max:255',
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($book->cover_image && file_exists(public_path('images/' . $book->cover_image))) {
                unlink(public_path('images/' . $book->cover_image));
            }
            
            $image = $request->file('cover_image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $validatedData['cover_image'] = $imageName;
        }

        // Update available quantity if quantity changed
        $quantityDifference = $validatedData['quantity'] - $book->quantity;
        if ($quantityDifference > 0) {
            $validatedData['available'] = $book->available + $quantityDifference;
        } else {
            // If quantity decreased, adjust available (can't have more available than quantity)
            $validatedData['available'] = max(0, $book->available + $quantityDifference);
        }

        $book->update($validatedData);

        return redirect()->route('head.allBooks')->with('success', 'Book updated successfully!');
    }

    public function deleteBook($id)
    {
        $book = Book::findOrFail($id);

        // Delete cover image if exists
        if ($book->cover_image && file_exists(public_path('images/' . $book->cover_image))) {
            unlink(public_path('images/' . $book->cover_image));
        }

        $book->delete();

        return redirect()->route('head.allBooks')->with('success', 'Book deleted successfully!');
    }

    public function storeCategory(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
        ]);

        // Generate slug from name if not provided
        if (empty($validatedData['slug'])) {
            $validatedData['slug'] = Str::slug($validatedData['name']);
            
            // Ensure slug is unique
            $originalSlug = $validatedData['slug'];
            $counter = 1;
            while (Category::where('slug', $validatedData['slug'])->exists()) {
                $validatedData['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        // Set is_active to true by default
        $validatedData['is_active'] = true;

        Category::create($validatedData);

        return redirect()->route('head.allBooks')->with('success', 'Category added successfully!');
    }

    public function allEbooks()
    {
        $ebooks = \App\Models\Ebook::paginate(12);
        return view('head.all_ebooks', compact('ebooks'));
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
