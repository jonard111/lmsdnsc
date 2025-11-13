# Database Tables Summary

## Complete List of Database Tables

This document provides a quick reference of all database tables created for the Library Management System.

### Core Tables (11 Tables)

1. **users** - User accounts and authentication
   - Stores all system users (admin, student, faculty, head, assistant)
   - Fields: id, name, firstName, lastName, email, password, role, email_verified_at, remember_token, timestamps

2. **books** - Physical books in the library
   - Stores information about physical books
   - Fields: id, title, author, isbn, description, cover_image, quantity, available, category, publication_year, publisher, timestamps

3. **ebooks** - Digital books
   - Stores information about electronic books
   - Fields: id, title, author, isbn, description, cover_image, file_path, category, publication_year, publisher, downloads, timestamps

4. **borrows** - Book borrowing transactions
   - Tracks when books are borrowed and returned
   - Fields: id, user_id, book_id, borrow_date, due_date, return_date, status, notes, timestamps

5. **reservations** - Book reservation requests
   - Tracks book reservation requests
   - Fields: id, user_id, book_id, reservation_date, expiry_date, status, notes, timestamps

6. **announcements** - System announcements
   - Stores library announcements and notices
   - Fields: id, title, content, type, user_id, is_active, timestamps

7. **notifications** - User notifications
   - Stores user-specific notifications
   - Fields: id, user_id, title, message, type, is_read, link, timestamps

8. **fines** - Fine records
   - Tracks fines for overdue books or violations
   - Fields: id, user_id, borrow_id, amount, reason, status, due_date, paid_date, notes, timestamps

9. **categories** - Book categories
   - Manages book and ebook categories
   - Fields: id, name, description, slug, is_active, timestamps

10. **user_profiles** - Extended user information
    - Stores additional user profile details
    - Fields: id, user_id, phone, address, student_id, employee_id, department, profile_image, bio, timestamps

11. **activity_logs** - System activity tracking
    - Logs all system activities for auditing
    - Fields: id, user_id, action, model_type, model_id, description, ip_address, user_agent, timestamps

### Laravel Framework Tables (3 Tables)

12. **password_reset_tokens** - Password reset tokens
    - Laravel default table for password resets

13. **sessions** - User sessions
    - Laravel default table for session management

14. **cache** - Application cache
    - Laravel default table for caching

15. **jobs** - Queue jobs
    - Laravel default table for job queue

## Migration Files

All migrations are located in `database/migrations/`:

1. `0001_01_01_000000_create_users_table.php` - Users, password_reset_tokens, sessions
2. `0001_01_01_000001_create_cache_table.php` - Cache table
3. `0001_01_01_000002_create_jobs_table.php` - Jobs table
4. `2025_11_13_061008_add_role_to_users_table.php` - Add role, firstName, lastName to users
5. `2025_11_13_061013_create_books_table.php` - Books table
6. `2025_11_13_061014_create_announcements_table.php` - Announcements table
7. `2025_11_13_061014_create_ebooks_table.php` - Ebooks table
8. `2025_11_13_061015_create_borrows_table.php` - Borrows table
9. `2025_11_13_061016_create_notifications_table.php` - Notifications table
10. `2025_11_13_061016_create_reservations_table.php` - Reservations table
11. `2025_11_13_062144_create_fines_table.php` - Fines table
12. `2025_11_13_062153_create_categories_table.php` - Categories table
13. `2025_11_13_062200_create_user_profiles_table.php` - User profiles table
14. `2025_11_13_062205_create_activity_logs_table.php` - Activity logs table
15. `2025_11_13_062226_add_indexes_to_existing_tables.php` - Performance indexes

## Relationships Summary

- **Users** → Borrows (1:N)
- **Users** → Reservations (1:N)
- **Users** → Announcements (1:N)
- **Users** → Notifications (1:N)
- **Users** → Fines (1:N)
- **Users** → UserProfile (1:1)
- **Books** → Borrows (1:N)
- **Books** → Reservations (1:N)
- **Borrows** → Fines (1:1, optional)

## Status

✅ All migrations are complete and ready to run
✅ All foreign key relationships are properly defined
✅ All indexes are added for performance optimization
✅ All tables follow Laravel conventions

## Next Steps

To create all tables in your database, run:

```bash
php artisan migrate
```

To rollback all migrations:

```bash
php artisan migrate:rollback
```

To see migration status:

```bash
php artisan migrate:status
```

