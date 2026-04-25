# Quick Reference - Authentication & RBAC System

## Test Accounts

| Role  | Email               | Password   |
| ----- | ------------------- | ---------- |
| Admin | `admin@example.com` | `password` |
| User  | `user@example.com`  | `password` |

## Key Files Modified/Created

| File                                                                | Type       | Purpose                             |
| ------------------------------------------------------------------- | ---------- | ----------------------------------- |
| `app/Models/User.php`                                               | Model      | Added role field and helper methods |
| `app/Http/Middleware/CheckAdmin.php`                                | Middleware | Role verification                   |
| `app/Http/Controllers/ProductController.php`                        | Controller | Added authorization checks          |
| `routes/web.php`                                                    | Routes     | Added auth and admin middleware     |
| `resources/views/products/index.blade.php`                          | View       | Added role-based UI                 |
| `database/migrations/2026_04_25_054034_add_role_to_users_table.php` | Migration  | Added role column                   |
| `database/factories/UserFactory.php`                                | Factory    | Added role factory methods          |
| `database/seeders/DatabaseSeeder.php`                               | Seeder     | Added test user seeding             |
| `bootstrap/app.php`                                                 | Bootstrap  | Registered admin middleware         |

## User Model Methods

```php
// Check if user is admin
auth()->user()->isAdmin()  // returns bool

// Check if user is regular user
auth()->user()->isUser()   // returns bool

// Get all user info
auth()->user()             // returns User model instance
auth()->user()->name       // user's name
auth()->user()->email      // user's email
auth()->user()->role       // user's role ('admin' or 'user')
```

## Route Protection

```
GET    /products                 → View products (auth required)
GET    /products/create         → Show create form (auth + admin required)
POST   /products                → Create product (auth + admin required)
GET    /products/{id}/edit      → Show edit form (auth + admin required)
PATCH  /products/{id}           → Update product (auth + admin required)
DELETE /products/{id}           → Delete product (auth + admin required)
GET    /products/export/excel   → Export Excel (auth required)
GET    /products/export/pdf     → Export PDF (auth required)
```

## Authorization Quick Checks

In Controllers:

```php
// Check if admin
if (!auth()->user()->isAdmin()) {
    abort(403, 'Unauthorized');
}

// Check if authenticated
if (!auth()->check()) {
    abort(403, 'Not authenticated');
}
```

In Blade Templates:

```blade
@if (auth()->check())
    <!-- User is logged in -->
@endif

@if (auth()->user()->isAdmin())
    <!-- User is admin -->
@endif

@guest
    <!-- User is not logged in -->
@endguest

@auth('admin')
    <!-- Requires admin middleware on route -->
@endauth
```

## Artisan Commands

```bash
# Reset everything
php artisan migrate:fresh --seed

# Create new user
php artisan tinker
>>> User::create(['name' => 'Name', 'email' => 'email@example.com', 'password' => Hash::make('password'), 'role' => 'user'])

# Promote user to admin
>>> User::where('email', 'email@example.com')->update(['role' => 'admin'])

# Make regular user
>>> User::where('email', 'email@example.com')->update(['role' => 'user'])

# Exit tinker
>>> exit
```

## Features by Role

### Admin Access

- ✅ View Products List
- ✅ Create New Products
- ✅ Edit Products
- ✅ Delete Products
- ✅ Export to Excel
- ✅ Export to PDF
- ✅ Edit Own Profile
- ✅ Reset Own Password

### User Access

- ✅ View Products List
- ✅ Export to Excel
- ✅ Export to PDF
- ✅ Edit Own Profile
- ✅ Reset Own Password
- ❌ Create Products
- ❌ Edit Products
- ❌ Delete Products

## Common Tasks

### Log in as Admin

1. Visit `/login`
2. Email: `admin@example.com`
3. Password: `password`

### Add New Product (Admin Only)

1. Click "Tambah Produk Baru" on products page
2. Fill in product details
3. Click Submit

### Export Data (All Users)

1. Go to products page
2. Click "Excel" for spreadsheet
3. Click "PDF" for PDF document

### Manage User Profile

1. Click on your name in navigation
2. Click "Profile"
3. Update information

### Create New User

1. Click "Register" link
2. Fill in registration form
3. New account created with "user" role

### Update User Role (Admin)

Via tinker:

```bash
php artisan tinker
>>> $user = User::find(5)
>>> $user->role = 'admin'
>>> $user->save()
```

## Middleware Reference

### auth

- Requires user to be logged in
- Redirects to login if not authenticated

### admin

- Custom middleware
- Checks if user.role === 'admin'
- Returns 403 if not admin

### verified

- Requires email to be verified
- Optional by default

## Database Role Values

```
'admin' - Administrator (full CRUD access)
'user'  - Regular User (read-only access)
```

## Error Codes

| Code | Message               | Meaning                     |
| ---- | --------------------- | --------------------------- |
| 403  | Unauthorized          | You don't have permission   |
| 403  | Admin access required | Only admins can do this     |
| 401  | Not authenticated     | You must log in first       |
| 302  | Redirect to login     | Session expired or required |

## Useful Routes for Navigation

```
/                          → Welcome page
/login                     → Login page
/register                  → Registration page
/forgot-password          → Password reset request
/reset-password/{token}   → Password reset form
/dashboard                → Dashboard (auth required)
/profile                  → Profile edit (auth required)
/products                 → Products list (auth required)
/products/create          → Create product form (auth + admin required)
/products/{id}/edit       → Edit product form (auth + admin required)
/logout                   → Logout (via form POST)
```

## Session & Cookie Info

- **Driver:** Database
- **Lifetime:** Configured in `config/session.php`
- **Secure:** Set in .env (HTTPS only in production)
- **HttpOnly:** Enabled by default
- **SameSite:** Lax by default

## Important Reminders

⚠️ **Password:** Never share user passwords
⚠️ **CSRF:** Always include @csrf in forms
⚠️ **Authorization:** Check permissions at both route and controller level
⚠️ **Session:** Users must have cookies enabled
⚠️ **Email:** For production, configure mail driver in .env

---

For full documentation, see `AUTHENTICATION_RBAC_README.md`
