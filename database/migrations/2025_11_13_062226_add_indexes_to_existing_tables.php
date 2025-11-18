<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->index('category');
            $table->index('isbn');
            $table->index('title');
            $table->index('available');
        });

        Schema::table('ebooks', function (Blueprint $table) {
            $table->index('category');
            $table->index('isbn');
            $table->index('title');
        });

        Schema::table('borrows', function (Blueprint $table) {
            $table->index('status');
            $table->index('due_date');
            $table->index(['user_id', 'status']);
            $table->index(['book_id', 'status']);
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->index('status');
            $table->index('expiry_date');
            $table->index(['user_id', 'status']);
            $table->index(['book_id', 'status']);
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('type');
            $table->index(['user_id', 'is_active']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index('is_read');
            $table->index('type');
            $table->index(['user_id', 'is_read']);
        });

        Schema::table('fines', function (Blueprint $table) {
            $table->index('status');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        // Index removal would go here if needed
    }
};


