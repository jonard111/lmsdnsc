<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes to users table
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
        });

        // Add indexes to books table
        Schema::table('books', function (Blueprint $table) {
            $table->index('category');
            $table->index('isbn');
            $table->index('title');
            $table->index('available');
        });

        // Add indexes to ebooks table
        Schema::table('ebooks', function (Blueprint $table) {
            $table->index('category');
            $table->index('isbn');
            $table->index('title');
        });

        // Add indexes to borrows table
        Schema::table('borrows', function (Blueprint $table) {
            $table->index('status');
            $table->index('due_date');
            $table->index(['user_id', 'status']);
            $table->index(['book_id', 'status']);
        });

        // Add indexes to reservations table
        Schema::table('reservations', function (Blueprint $table) {
            $table->index('status');
            $table->index('expiry_date');
            $table->index(['user_id', 'status']);
            $table->index(['book_id', 'status']);
        });

        // Add indexes to announcements table
        Schema::table('announcements', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('type');
            $table->index(['user_id', 'is_active']);
        });

        // Add indexes to notifications table
        Schema::table('notifications', function (Blueprint $table) {
            $table->index('is_read');
            $table->index('type');
            $table->index(['user_id', 'is_read']);
        });

        // Add indexes to fines table
        Schema::table('fines', function (Blueprint $table) {
            $table->index('status');
            $table->index('due_date');
            $table->index(['user_id', 'status']);
        });

        // Add indexes to user_profiles table
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->index('student_id');
            $table->index('employee_id');
        });

        // Add indexes to activity_logs table
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index('action');
            $table->index('model_type');
            $table->index(['model_type', 'model_id']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove indexes from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
        });

        // Remove indexes from books table
        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropIndex(['isbn']);
            $table->dropIndex(['title']);
            $table->dropIndex(['available']);
        });

        // Remove indexes from ebooks table
        Schema::table('ebooks', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropIndex(['isbn']);
            $table->dropIndex(['title']);
        });

        // Remove indexes from borrows table
        Schema::table('borrows', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['due_date']);
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['book_id', 'status']);
        });

        // Remove indexes from reservations table
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['expiry_date']);
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['book_id', 'status']);
        });

        // Remove indexes from announcements table
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['type']);
            $table->dropIndex(['user_id', 'is_active']);
        });

        // Remove indexes from notifications table
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex(['is_read']);
            $table->dropIndex(['type']);
            $table->dropIndex(['user_id', 'is_read']);
        });

        // Remove indexes from fines table
        Schema::table('fines', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['due_date']);
            $table->dropIndex(['user_id', 'status']);
        });

        // Remove indexes from user_profiles table
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropIndex(['student_id']);
            $table->dropIndex(['employee_id']);
        });

        // Remove indexes from activity_logs table
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['action']);
            $table->dropIndex(['model_type']);
            $table->dropIndex(['model_type', 'model_id']);
            $table->dropIndex(['created_at']);
        });
    }
};
