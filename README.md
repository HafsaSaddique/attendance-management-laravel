# Attendance Management System (Laravel)

A student attendance system built with **Laravel 12** (PHP framework, MVC).
There are two kinds of users:

- **Administrator**: manages classes, class arms (sections), class teachers, students, and sessions/terms.
- **Class Teacher**: takes daily attendance for their own class arm, views class and student attendance reports, and downloads a report that opens in Excel.

## Requirements

- PHP 8.2 or newer (XAMPP 8.2+ works)
- Composer: https://getcomposer.org
- MySQL / MariaDB (comes with XAMPP)

## Setup

```bash
# 1. Install the PHP packages (creates the vendor/ folder)
composer install

# 2. Create the environment file and app key
cp .env.example .env          # on Windows: copy .env.example .env
php artisan key:generate
```

3. In phpMyAdmin, create an empty database called **attendance_laravel**.
   (To use another name or password, change `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`.)

```bash
# 4. Create the tables and load demo data
php artisan migrate --seed

# 5. Run the app
php artisan serve
```

Then open http://127.0.0.1:8000

## Demo logins

| Role          | Email            | Password     |
|---------------|------------------|--------------|
| Administrator | admin@mail.com   | Password@123 |
| Class Teacher | jwood@mail.com   | pass123      |

Every teacher the admin creates gets the default password **pass123**.

To reset the database to the demo data at any time, run `php artisan migrate:fresh --seed`.

## Project structure (where things are)

| What | Where |
|------|-------|
| URLs / routes | `routes/web.php` |
| Login / logout | `app/Http/Controllers/Auth/LoginController.php` |
| Admin pages | `app/Http/Controllers/Admin/*Controller.php` |
| Teacher pages | `app/Http/Controllers/Teacher/*Controller.php` |
| Models (tables) | `app/Models/` (`Admin`, `Teacher`, `SchoolClass`, `ClassArm`, `Term`, `SessionTerm`, `Student`, `Attendance`) |
| Database tables | `database/migrations/2026_12_17_000001_create_attendance_system_tables.php` |
| Demo data | `database/seeders/DatabaseSeeder.php` |
| HTML (Blade views) | `resources/views/` |
| Two separate logins (guards) | `config/auth.php` (`admin` and `teacher` guards) |
| Theme files (RuangAdmin / Bootstrap 4) | `public/css`, `public/js`, `public/vendor`, `public/img` |

## Laravel features used

- **MVC**: models, controllers and Blade views
- **Eloquent ORM** with relationships (`belongsTo`, `hasMany`, `hasOne`)
- **Migrations and seeders** for the database
- **Multi-guard authentication** (separate admin and teacher logins), with hashed passwords (bcrypt)
- **Route middleware** (`auth:admin`, `auth:teacher`, `guest`) to protect pages
- **Resource routes** for create / edit / update / delete
- **Form validation** with custom error messages
- **CSRF protection** on every form
- **Database transactions** where two tables change together
- **AJAX + JSON** for the class arm dropdown
- **Streamed CSV download** for the Excel report
