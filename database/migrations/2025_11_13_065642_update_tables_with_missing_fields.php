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
        // Update fines table - add missing columns
        Schema::table('fines', function (Blueprint $table) {
            if (!Schema::hasColumn('fines', 'due_date')) {
                $table->date('due_date')->nullable();
            }
            // Add paid_date if it doesn't exist (keeping paid_at if it exists)
            if (!Schema::hasColumn('fines', 'paid_date') && !Schema::hasColumn('fines', 'paid_at')) {
                $table->date('paid_date')->nullable();
            }
        });

        // Update categories table - add missing columns
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'slug')) {
                $table->string('slug')->unique()->nullable();
            }
            if (!Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });

        // Update user_profiles table - add missing columns
        Schema::table('user_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('user_profiles', 'employee_id')) {
                $table->string('employee_id')->nullable();
            }
            if (!Schema::hasColumn('user_profiles', 'bio')) {
                $table->text('bio')->nullable();
            }
        });

        // Update activity_logs table - add missing column
        Schema::table('activity_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('activity_logs', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove added columns from fines table
        Schema::table('fines', function (Blueprint $table) {
            if (Schema::hasColumn('fines', 'due_date')) {
                $table->dropColumn('due_date');
            }
            if (Schema::hasColumn('fines', 'paid_date')) {
                $table->dropColumn('paid_date');
            }
        });

        // Remove added columns from categories table
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'slug')) {
                $table->dropColumn('slug');
            }
            if (Schema::hasColumn('categories', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });

        // Remove added columns from user_profiles table
        Schema::table('user_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('user_profiles', 'employee_id')) {
                $table->dropColumn('employee_id');
            }
            if (Schema::hasColumn('user_profiles', 'bio')) {
                $table->dropColumn('bio');
            }
        });

        // Remove added column from activity_logs table
        Schema::table('activity_logs', function (Blueprint $table) {
            if (Schema::hasColumn('activity_logs', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }
};
