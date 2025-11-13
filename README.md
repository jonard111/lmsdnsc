# DNSC Library Management System - Laravel

This is the Laravel version of the DNSC Library Management System, migrated from PHP.

## Setup Instructions

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment Configuration
Copy the `.env.example` file to `.env`:
```bash
cp .env.example .env
```

Update the `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lms_db
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Run Migrations
```bash
php artisan migrate
```

### 5. Start Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Project Structure

```
lms/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # All controllers
│   │   └── Middleware/      # Custom middleware
│   └── Models/              # Eloquent models
├── database/
│   └── migrations/          # Database migrations
├── public/
│   ├── css/                 # CSS files (migrated from dnsc_lms)
│   └── images/              # Images (migrated from dnsc_lms)
├── resources/
│   └── views/               # Blade templates
│       ├── auth/            # Login/Register views
│       ├── admin/           # Admin dashboard views
│       ├── student/         # Student views
│       ├── faculty/         # Faculty views
│       ├── head/            # Head Librarian views
│       └── assistant/       # Assistant views
└── routes/
    └── web.php              # Web routes
```

## User Roles

The system supports the following roles:
- **Admin**: Full system access
- **Student**: Can browse books, borrow, request books
- **Faculty**: Similar to students with additional privileges
- **Head Librarian**: Can manage borrows, reservations, reports
- **Library Assistant**: Can manage books, borrows, reservations

## Features Implemented

✅ Authentication (Login/Register)
✅ Role-based access control
✅ Database structure (migrations)
✅ Models with relationships
✅ Basic routing
✅ Home page with announcements
✅ Asset migration (CSS, images)

## Next Steps

1. Convert remaining PHP views to Blade templates (see MIGRATION_SUMMARY.md)
2. Implement controller methods for CRUD operations
3. Add file upload functionality for book covers and ebooks
4. Implement search and filtering
5. Add pagination
6. Create shared layout components
7. Add form validation
8. Implement notifications system

## Original Files Location

The original PHP files are located at:
`C:\Users\jonar\OneDrive\Desktop\library_MS\dnsc_lms`

## Notes

- All CSS and images have been migrated to the `public` directory
- Database structure matches the original application
- Routes are configured for all user roles
- Authentication is fully functional

## Support

For questions or issues, refer to the MIGRATION_SUMMARY.md file for detailed migration information.
