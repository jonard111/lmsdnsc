<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\HeadController;
use App\Http\Controllers\AssistantController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes - Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [AdminController::class, 'books'])->name('books');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/announcements', [AdminController::class, 'announcements'])->name('announcements');
});

// Protected Routes - Student
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [StudentController::class, 'books'])->name('books');
    Route::get('/all-books', [StudentController::class, 'allBooks'])->name('allBooks');
    Route::get('/all-ebooks', [StudentController::class, 'allEbooks'])->name('allEbooks');
    Route::get('/my-borrowed-books', [StudentController::class, 'myBorrowedBooks'])->name('myBorrowedBooks');
    Route::get('/request-book', [StudentController::class, 'requestBook'])->name('requestBook');
    Route::get('/notifications', [StudentController::class, 'notifications'])->name('notifications');
    Route::get('/announcements', [StudentController::class, 'announcements'])->name('announcements');
});

// Protected Routes - Faculty
Route::middleware(['auth', 'role:faculty'])->prefix('faculty')->name('faculty.')->group(function () {
    Route::get('/dashboard', [FacultyController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [FacultyController::class, 'books'])->name('books');
    Route::get('/all-books', [FacultyController::class, 'allBooks'])->name('allBooks');
    Route::get('/all-ebooks', [FacultyController::class, 'allEbooks'])->name('allEbooks');
    Route::get('/my-borrowed-books', [FacultyController::class, 'myBorrowedBooks'])->name('myBorrowedBooks');
    Route::get('/request-book', [FacultyController::class, 'requestBook'])->name('requestBook');
    Route::get('/notifications', [FacultyController::class, 'notifications'])->name('notifications');
    Route::get('/announcements', [FacultyController::class, 'announcements'])->name('announcements');
});

// Protected Routes - Head Librarian
Route::middleware(['auth', 'role:head'])->prefix('head')->name('head.')->group(function () {
    Route::get('/dashboard', [HeadController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [HeadController::class, 'books'])->name('books');
    Route::get('/all-books', [HeadController::class, 'allBooks'])->name('allBooks');
    Route::post('/all-books', [HeadController::class, 'storeBook'])->name('storeBook');
    Route::get('/books/{id}/edit', [HeadController::class, 'editBook'])->name('editBook');
    Route::put('/books/{id}', [HeadController::class, 'updateBook'])->name('updateBook');
    Route::delete('/books/{id}', [HeadController::class, 'deleteBook'])->name('deleteBook');
    Route::post('/categories', [HeadController::class, 'storeCategory'])->name('storeCategory');
    Route::get('/all-ebooks', [HeadController::class, 'allEbooks'])->name('allEbooks');
    Route::get('/borrow-return', [HeadController::class, 'borrowReturn'])->name('borrowReturn');
    Route::get('/reservation', [HeadController::class, 'reservation'])->name('reservation');
    Route::get('/reports', [HeadController::class, 'reports'])->name('reports');
    Route::get('/student-record', [HeadController::class, 'studentRecord'])->name('studentRecord');
    Route::get('/announcements', [HeadController::class, 'announcements'])->name('announcements');
});

// Protected Routes - Assistant
Route::middleware(['auth', 'role:assistant'])->prefix('assistant')->name('assistant.')->group(function () {
    Route::get('/dashboard', [AssistantController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [AssistantController::class, 'books'])->name('books');
    Route::get('/all-books', [AssistantController::class, 'allBooks'])->name('allBooks');
    Route::get('/all-ebooks', [AssistantController::class, 'allEbooks'])->name('allEbooks');
    Route::get('/borrow-return', [AssistantController::class, 'borrowReturn'])->name('borrowReturn');
    Route::get('/reservation', [AssistantController::class, 'reservation'])->name('reservation');
    Route::get('/manage-books', [AssistantController::class, 'manageBooks'])->name('manageBooks');
    Route::get('/student', [AssistantController::class, 'student'])->name('student');
    Route::get('/notifications', [AssistantController::class, 'notifications'])->name('notifications');
});
