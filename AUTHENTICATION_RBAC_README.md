# Authentication & Role-Based Access Control (RBAC) Implementation

## Overview

This document describes the authentication and role-based access control system implemented using Laravel Breeze for the Sistem Inventori Elektronik application.

## Features Implemented

### 1. **Authentication System**

- Laravel Breeze authentication with Blade templates
- User registration and login pages
- Email verification support
- Session-based authentication
- Password reset functionality
- Profile management

### 2. **Role-Based Access Control (RBAC)**

- Two user roles: **Admin** and **User**
- Role-based middleware for route protection
- Controller-level authorization checks
- View-level conditional rendering based on user roles

### 3. **Product Management Access Control**

#### **Admin Users Can:**

✅ View all products (Read)
✅ Create new products (Create)
✅ Edit existing products (Update)
✅ Delete products (Delete)
✅ Export products to Excel
✅ Export products to PDF

#### **Regular Users Can:**

✅ View all products (Read-only)
✅ Export products to Excel
✅ Export products to PDF
❌ Cannot create, edit, or delete products

## Project Structure

### Models

- **User** (`app/Models/User.php`): Enhanced with role field and helper methods
    - `isAdmin()`: Check if user is an admin
    - `isUser()`: Check if user is a regular user

### Controllers

- **ProductController** (`app/Http/Controllers/ProductController.php`): Updated with authorization checks
- **ProfileController** (`app/Http/Controllers/ProfileController.php`): For user profile management
- **AuthenticatedSessionController**: Login/logout functionality (provided by Breeze)

### Middleware

- **CheckAdmin** (`app/Http/Middleware/CheckAdmin.php`): Verifies if authenticated user has admin role
    - Redirects unauthenticated users to login
    - Returns 403 Forbidden for non-admin users

### Routes

- **Protected Routes** (`routes/web.php`):
    - All product routes require authentication (`auth` middleware)
    - CRUD operations require admin role (`admin` middleware)
    - Export routes available to all authenticated users

### Database Migrations

- **Users Table Migration** (`database/migrations/0001_01_01_000000_create_users_table.php`)
    - Standard Laravel user table
- **Add Role to Users** (`database/migrations/2026_04_25_054034_add_role_to_users_table.php`)
    - Adds `role` enum field ('admin' or 'user', default: 'user')

### Views

- **Product Index** (`resources/views/products/index.blade.php`):
    - Shows role information alert
    - Conditionally displays create/edit/delete buttons based on user role
    - Shows "Read-only" indicator for regular users
    - Updated navigation with user info and logout button

- **Authentication Views** (provided by Breeze):
    - `resources/views/auth/login.blade.php`: Login page
    - `resources/views/auth/register.blade.php`: Registration page
    - `resources/views/auth/forgot-password.blade.php`: Password reset request
    - `resources/views/auth/reset-password.blade.php`: Password reset form

## Test Accounts

The system comes with pre-seeded test accounts:

### Admin Account

- **Email:** `admin@example.com`
- **Password:** `password`
- **Role:** Admin (full CRUD access)

### Regular User Account

- **Email:** `user@example.com`
- **Password:** `password`
- **Role:** User (read-only access)

### Additional Test Users

The database includes 3 additional regular users with generated credentials.

## Usage Guide

### 1. **Starting the Application**

```bash
# Navigate to project directory
cd c:\laragon\www\bnsp-serkom

# Start Laravel development server
php artisan serve

# In another terminal, start Vite for asset compilation
npm run dev
```

### 2. **Logging In**

1. Navigate to the application URL (typically `http://localhost:8000`)
2. Click on the login link in the navigation
3. Enter credentials for either admin or regular user account
4. Click "Remember Me" to stay logged in
5. Submit the form

### 3. **Accessing Products Page**

- After login, click on "Products" or navigate to `/products`
- You'll see the role information alert showing your current role
- Admin users will see all action buttons (Create, Edit, Delete)
- Regular users will see only read-only access indicators

### 4. **Admin Operations (Admin Only)**

**Create Product:**

- Click "Tambah Produk Baru" (Add New Product)
- Fill in product details
- Submit the form

**Edit Product:**

- Click "Edit" button on any product row
- Update product information
- Submit the form

**Delete Product:**

- Click "Hapus" (Delete) button on any product row
- Confirm the deletion in the modal
- Product will be permanently deleted

### 5. **Export Operations (All Authenticated Users)**

**Export to Excel:**

- Click the "Excel" button
- File will download automatically with format: `products-YYYY-MM-DD-His.xlsx`

**Export to PDF:**

- Click the "PDF" button
- File will download automatically with format: `products-YYYY-MM-DD-His.pdf`

### 6. **User Profile Management**

- Click on your name/avatar in the navigation
- Click "Profile" to access profile edit page
- Update your name, email, or password
- Changes are saved immediately

### 7. **Logging Out**

- Click the "Logout" button in the navigation
- You'll be redirected to the welcome page
- Your session will be terminated

## Authorization Flow

### Route-Level Authorization

```
GET /products → auth middleware → Shows product list
GET /products/create → auth middleware → admin middleware → Show create form
POST /products → auth middleware → admin middleware → Create product
```

### Controller-Level Authorization

Additional authorization checks in ProductController methods:

- `create()`: Checks if user is admin
- `store()`: Checks if user is admin
- `edit()`: Checks if user is admin
- `update()`: Checks if user is admin
- `destroy()`: Checks if user is admin
- `exportExcel()`: Checks if user is authenticated
- `exportPdf()`: Checks if user is authenticated

### View-Level Authorization

Conditional rendering in Blade templates:

```blade
@if (auth()->check() && auth()->user()->isAdmin())
    <!-- Show admin buttons -->
@else
    <!-- Show read-only indicator -->
@endif
```

## Security Features

1. **CSRF Protection**: All forms include CSRF tokens
2. **Authentication**: Session-based authentication with secure cookies
3. **Authorization**: Role-based access control at multiple levels
4. **Password Hashing**: User passwords are hashed using bcrypt
5. **Email Verification**: Optional email verification during registration
6. **Rate Limiting**: Login attempts are rate-limited by default

## Middleware & Authorization

### Available Middleware

- `auth`: Requires user to be authenticated
- `verified`: Requires email to be verified (optional)
- `admin`: Custom middleware requiring admin role

### Middleware Registration

Middleware is registered in `bootstrap/app.php`:

```php
$middleware->alias([
    'admin' => \App\Http\Middleware\CheckAdmin::class,
]);
```

## Database Schema

### Users Table

```
id (Primary Key)
name (String)
email (String, Unique)
email_verified_at (Timestamp, Nullable)
password (String, Hashed)
role (Enum: 'admin', 'user', Default: 'user')
remember_token (String, Nullable)
created_at (Timestamp)
updated_at (Timestamp)
```

## Configuration

### Environment Variables

Key authentication-related variables in `.env`:

```
APP_NAME=Laravel
APP_URL=http://localhost:8000
SESSION_DRIVER=database
MAIL_DRIVER=log (for development)
```

### Breeze Configuration

- Stack: Blade templates
- Features: Authentication, password reset, email verification
- Located in: `resources/views/auth/`, `app/Http/Controllers/`

## Troubleshooting

### Issue: "Unauthorized. Admin access required."

**Solution:** Log in with admin account (admin@example.com / password)

### Issue: Cannot see Edit/Delete buttons

**Solution:** Your account is a regular user. Ask an admin to promote your account or log in with admin credentials.

### Issue: Redirected to login page on product page

**Solution:** You need to be authenticated. Go to the login page and log in with valid credentials.

### Issue: Authentication not persisting across requests

**Solution:** Ensure cookies are enabled in your browser and SESSION_DRIVER is set correctly in .env

## Adding New Users

### Via Artisan Command

```bash
php artisan tinker
>>> User::create(['name' => 'John Doe', 'email' => 'john@example.com', 'password' => Hash::make('password'), 'role' => 'user'])
>>> exit
```

### Via Registration Page

1. Go to the registration page
2. Fill in the form with user details
3. New users are created with 'user' role by default

### Promoting User to Admin

```bash
php artisan tinker
>>> $user = User::where('email', 'user@example.com')->first()
>>> $user->update(['role' => 'admin'])
>>> exit
```

## Factory & Seeding

### User Factory Methods

- `admin()`: Creates an admin user
- `user()`: Creates a regular user (default)

### Example Seeding

```php
// Create admin
User::factory()->admin()->create(['email' => 'admin@example.com']);

// Create regular users
User::factory(5)->user()->create();
```

### Run Seeding

```bash
php artisan migrate:fresh --seed
```

## Testing the System

### Test Admin Access

1. Log in with `admin@example.com`
2. Navigate to `/products`
3. Verify you see "Create Product" button
4. Verify Edit and Delete buttons are visible
5. Try creating, editing, and deleting a product

### Test User Access

1. Log in with `user@example.com`
2. Navigate to `/products`
3. Verify you see "Read-only" indicator
4. Verify you cannot see Create/Edit/Delete buttons
5. Try accessing `/products/create` directly (should get 403 error)

### Test Export Features

1. Log in as any authenticated user
2. Click Excel or PDF export buttons
3. Verify file downloads correctly

## Advanced Customization

### Adding New Roles

1. Update the migration to add new role values to enum:

```php
$table->enum('role', ['admin', 'user', 'manager'])->default('user');
```

2. Update the User model helper methods:

```php
public function isManager(): bool {
    return $this->role === 'manager';
}
```

3. Create new middleware for the role if needed

### Restricting Export to Admins Only

In ProductController:

```php
public function exportExcel(Request $request) {
    if (!auth()->check() || !auth()->user()->isAdmin()) {
        abort(403);
    }
    // ... rest of code
}
```

## API Security Notes

This implementation uses session-based authentication suitable for web applications. For API-based applications, consider:

- Laravel Sanctum for SPA authentication
- Laravel Passport for OAuth 2.0
- JWT tokens for stateless API authentication

## References

- [Laravel Authentication](https://laravel.com/docs/authentication)
- [Laravel Authorization](https://laravel.com/docs/authorization)
- [Laravel Breeze](https://laravel.com/docs/starter-kits#breeze-and-blade)
- [Middleware Documentation](https://laravel.com/docs/middleware)

## Support & Next Steps

For further enhancements, consider:

1. Implementing permission-based access control (instead of just roles)
2. Adding activity logging to track user actions
3. Implementing two-factor authentication (2FA)
4. Adding role-based API endpoints
5. Implementing audit trails for product changes
6. Adding team/organization support for multi-tenant scenarios

---

**Last Updated:** April 25, 2026
**Implementation Date:** April 25, 2026
**Laravel Version:** 13.0
**PHP Version:** 8.3+
