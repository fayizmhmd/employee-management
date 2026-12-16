# Employee Management System

A Laravel 13 admin panel for managing employees and departments: admin authentication, employee and department CRUD, profile photo uploads, search, department filtering, and server-side pagination. The UI is built with Bootstrap 5 and works on desktop, tablet and mobile.

## Features

- **Authentication**: admin login/logout, "remember me", and login throttling (5 failed attempts per minute). Every management route sits behind the `auth` middleware, and guests are redirected to `/login`.
- **Dashboard**: total employees, departments, employees added this month, empty departments, recently added employees, a per-department breakdown and a gender breakdown.
- **Employees**: create, view, edit and delete. Profile photos (JPG/PNG/WEBP, up to 2 MB) are stored on the `public` disk. Replacing or removing a photo deletes the old file, and deleting an employee deletes their photo.
- **Employee listing**: shows photo, name, phone, age (calculated from the date of birth), date of birth, department and actions. You can search by name, email or phone and filter by department. Results are paginated on the server (10 per page) and filters are kept across pages. The page shows the total employee count and has separate empty states for "no employees" and "no matches".
- **Departments**: create, view (with its employees), edit and delete. A department that still has employees can't be deleted. The app checks this first, and the `restrictOnDelete` foreign key enforces it in the database.
- **UX**: sidebar navigation that becomes an off-canvas menu on small screens, toast notifications for success and error, one shared delete-confirmation dialog, inline validation messages, and a live preview for the profile photo.

## Requirements

- PHP 8.3+ with `pdo_sqlite` or `pdo_mysql`, `fileinfo` and `gd`
- Composer 2
- SQLite (the default) or MySQL/MariaDB

You don't need Node.js. Bootstrap and Bootstrap Icons load from a CDN, and the small amount of custom CSS and JS lives in `public/css/app.css` and `public/js/app.js`.

## Installation

```bash
git clone <repo-url> employee-management
cd employee-management

composer install
cp .env.example .env
php artisan key:generate
```

### Database

**SQLite (default, nothing else to set up):**

```bash
touch database/database.sqlite
```

**MySQL / MariaDB:** create an empty database, then set these in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_management
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

### Migrate, seed, and link storage

```bash
php artisan migrate --seed
php artisan storage:link      # makes uploaded photos publicly reachable at /storage/...
php artisan serve
```

Open http://127.0.0.1:8000 and sign in with the seeded admin:

| Email               | Password   |
|---------------------|------------|
| admin@example.com   | `password` |

**Change this password before you deploy anywhere public.** The seeder also creates six departments and 25 sample employees. "Operations" is left empty so you can try deleting a department. To start over with fresh data, run `php artisan migrate:fresh --seed`.

## Running the tests

```bash
php artisan test
```

The feature tests (in-memory SQLite, faked storage) cover authentication and route protection, throttling, employee and department CRUD, validation, photo upload/replace/remove/delete, search (including literal `%`/`_`), department filtering, pagination, dashboard statistics, age calculation and department delete protection.

## Project structure

```
app/Http/Controllers/
    Auth/LoginController.php      login form, login, logout
    DashboardController.php       statistics (single-action controller)
    EmployeeController.php        resource controller with photo handling
    DepartmentController.php      resource controller with delete protection
app/Http/Requests/                LoginRequest, EmployeeRequest, DepartmentRequest (validation)
app/Models/                       User, Department (hasMany), Employee (belongsTo, scopes, accessors)
database/migrations/              departments, employees (FK department_id → restrict on delete)
database/factories/, seeders/     sample data + admin user
resources/views/
    layouts/                      base, app (sidebar shell), guest (login)
    partials/                     alerts (toasts), delete-modal, avatar
    employees/, departments/      index, show, create, edit, shared _form
routes/web.php                    guest + auth route groups
```

## Notes

- **Photo URLs** are host-relative (`/storage/...`), so they work under `php artisan serve`, Valet or a real domain without changing `APP_URL`. To serve photos from a CDN, set `PUBLIC_STORAGE_URL` in `.env`.
- **Upload size**: the app allows photos up to 2 MB. Make sure PHP's `upload_max_filesize` and `post_max_size` are at least that big. If a request goes over `post_max_size`, the app shows a friendly error instead of a 413 page.
- **CSRF**: every form includes `@csrf`. An expired token sends the user back with a "session expired" message.
