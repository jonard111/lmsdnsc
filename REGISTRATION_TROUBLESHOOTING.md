# Registration Troubleshooting Guide

## Issue: 419 PAGE EXPIRED Error

This error occurs when Laravel's CSRF token validation fails.

## Solutions Applied

### 1. ✅ Added CSRF Meta Tag
- Added `<meta name="csrf-token" content="{{ csrf_token() }}">` to both login and register pages

### 2. ✅ Improved Error Handling
- Updated `AuthController::register()` to catch and display validation errors properly
- Added try-catch blocks for better error messages

### 3. ✅ Added CSRF Token Verification Script
- JavaScript checks if CSRF token exists and adds it if missing

### 4. ✅ Cleared All Caches
- Configuration cache cleared
- Application cache cleared
- Route cache cleared
- View cache cleared

## Steps to Fix

### Step 1: Clear Browser Data
1. **Clear Cookies and Cache**:
   - Press `Ctrl + Shift + Delete` (Windows) or `Cmd + Shift + Delete` (Mac)
   - Select "Cookies and other site data" and "Cached images and files"
   - Click "Clear data"

2. **Or Use Incognito/Private Window**:
   - Open a new incognito/private browsing window
   - Navigate to `http://127.0.0.1:8000/register`

### Step 2: Verify Session Configuration

Check your `.env` file (or create one if it doesn't exist):

```env
SESSION_DRIVER=file
SESSION_LIFETIME=120
APP_KEY=base64:your-app-key-here
```

If `APP_KEY` is missing, generate it:
```bash
php artisan key:generate
```

### Step 3: Restart Development Server

Stop the current server (Ctrl+C) and restart:
```bash
php artisan serve
```

### Step 4: Test Registration

1. Open browser in **incognito/private mode**
2. Navigate to `http://127.0.0.1:8000/register`
3. Fill in the form:
   - Select a role
   - Enter first name and last name
   - Enter email (must be unique)
   - Enter password (minimum 8 characters)
   - Confirm password (must match)
4. Click "Register"

## Common Issues

### Issue: Still Getting 419 Error

**Solution**: Switch to file-based sessions temporarily:
```env
SESSION_DRIVER=file
```
Then run:
```bash
php artisan config:clear
php artisan cache:clear
```

### Issue: Validation Errors Not Showing

**Solution**: Check browser console for JavaScript errors. The form should display validation errors above the form if validation fails.

### Issue: Database Connection Error

**Solution**: Verify database is accessible:
```bash
php artisan migrate:status
```

## Debug Steps

1. **Check Browser Console**:
   - Press F12 to open developer tools
   - Check Console tab for errors
   - Check Network tab to see if POST request is being sent

2. **Check Laravel Logs**:
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. **Verify CSRF Token**:
   - View page source
   - Search for `_token` - should see a hidden input with a token value
   - Search for `csrf-token` in meta tags

## Expected Behavior

When registration is successful:
- User is created in database
- User is automatically logged in
- User is redirected to their role-specific dashboard

When registration fails:
- User stays on register page
- Validation errors are displayed above the form
- Form fields retain their values (except password)

## Still Having Issues?

1. Check `storage/logs/laravel.log` for detailed error messages
2. Verify all migrations have been run: `php artisan migrate:status`
3. Ensure database tables exist: `php artisan db:show`
4. Try registering with a different email address (must be unique)

