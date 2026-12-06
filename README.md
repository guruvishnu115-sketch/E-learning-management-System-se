# E-Learning Management System (PHP + MySQL)

A student project starter based on the E-Learning Management System report:
- Student, Instructor and Administrator roles
- Registration and login
- Course creation and browsing
- Student enrollment
- Lesson creation and viewing
- Basic quiz creation and quiz attempts
- Progress tracking

## Requirements
- XAMPP (Apache + PHP + MySQL)
- PHP 8+ recommended

## Setup (XAMPP)
1. Extract this folder into `C:\xampp\htdocs\elearning_management_system`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open phpMyAdmin: `http://localhost/phpmyadmin`.
4. Import `database.sql`.
5. Open `config.php` and confirm database username/password. Default XAMPP is usually `root` with an empty password.
6. Open `http://localhost/elearning_management_system/`.

## First administrator account
Register normally first. To promote your account:
1. Open phpMyAdmin → `elearning_db` → `users`.
2. Find your user row.
3. Change `role` from `student` to `admin`.

## Instructor account
Register another account and change its `role` to `instructor` in the `users` table.

## Important
This is a learning/demo project, not a production-ready LMS. Before real deployment, add CSRF protection, email verification, secure file upload validation, rate limiting, audit logging, HTTPS, and stronger quiz rules. The included quiz is a basic multiple-choice demo.
