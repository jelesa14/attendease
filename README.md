# School Manager

A small PHP MVC application for managing student records with MySQL and PDO.

## Requirements

- PHP 8.0 or later with PDO MySQL enabled
- MySQL or MariaDB
- Apache with `mod_rewrite` enabled (as included with XAMPP)

## Setup

1. Copy the project into `C:\xampp\htdocs\attendease`.
2. Import `school_db.sql` using phpMyAdmin or the MySQL command line.
3. If needed, update the database connection values in `app/core/Config.php`.
4. Configure Apache's document root to the project's `public` directory, or visit `http://localhost/attendease/public/`.

The default XAMPP database settings are `127.0.0.1`, database `school_db`, user `root`, and an empty password.

## Student fields

First name, last name, and email are required. Email addresses must be unique. Phone and course are optional.

## Routes

- `/` - home page
- `/students` - list students
- `/students/create` - add a student
- `/students/update/{id}` - edit a student
- `/students/delete/{id}` - delete a student (POST only)

All forms include a session-based CSRF token. Configure Apache to serve the `public` directory, not the project root.
