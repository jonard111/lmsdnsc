# XAMPP MySQL Setup Guide

## Issue
Tables are not showing in XAMPP MySQL database.

## Solution Steps

### Step 1: Verify Database Configuration

Your `.env` file should have:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=libraryms
DB_USERNAME=root
DB_PASSWORD=
```

### Step 2: Create Database in XAMPP

1. Open **phpMyAdmin** in XAMPP (usually at `http://localhost/phpmyadmin`)
2. Click **"New"** on the left sidebar
3. Database name: `libraryms`
4. Collation: `utf8mb4_unicode_ci`
5. Click **"Create"**

### Step 3: Run Migrations on MySQL

After creating the database, run:
```bash
php artisan migrate
```

This will create all tables in your MySQL database.

### Step 4: Verify Tables

In phpMyAdmin:
1. Select `libraryms` database
2. You should see these tables:
   - users
   - books
   - ebooks
   - announcements
   - borrows
   - reservations
   - notifications
   - fines
   - categories
   - user_profiles
   - activity_logs
   - migrations
   - (plus Laravel framework tables)

## Troubleshooting

### If migrations fail:

1. **Check MySQL is running** in XAMPP Control Panel
2. **Verify database exists**: Check phpMyAdmin
3. **Clear config cache**: `php artisan config:clear`
4. **Try again**: `php artisan migrate`

### If tables still don't appear:

1. Check `.env` file has correct MySQL settings
2. Verify database name matches in `.env` and phpMyAdmin
3. Make sure MySQL service is running in XAMPP


