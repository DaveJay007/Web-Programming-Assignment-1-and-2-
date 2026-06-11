# Sierra Flood Alert — DPG Assignment (PHP)

A Digital Public Good web system for **flood reporting in Sierra Leone** (SDG 11).

## Features

- Home page with logo and project overview
- User registration (sign up)
- Login with session-based authentication
- Personalized dashboard (user info + flood reports)
- Secure logout
- Password hashing using `password_hash()` / `password_verify()`
- Footer with student copyright details

## Requirements

- PHP 8.0+
- MySQL / MariaDB
- Apache (XAMPP, WAMP, or Laragon recommended on Windows)

## Setup (XAMPP)

1. Copy this folder to `C:\xampp\htdocs\sl-flood-reporting`
2. Start **Apache** and **MySQL** in XAMPP Control Panel
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import `database.sql`
5. Edit `config/config.php` if your MySQL username/password differs
6. Update your personal details in `config/config.php`:
   - `STUDENT_FIRST_NAME`
   - `STUDENT_LAST_NAME`
   - `STUDENT_PROGRAM`
   - `STUDENT_ID`
7. Visit: http://localhost/sl-flood-reporting/

## Pages for Screenshots

| Page | URL |
|------|-----|
| Home | `index.php` |
| Sign Up | `register.php` |
| Login | `login.php` |
| Dashboard | `dashboard.php` (after login) |

## Security Notes (for documentation)

- Passwords are hashed with PHP `PASSWORD_DEFAULT` (bcrypt)
- Prepared statements prevent SQL injection
- Sessions use HTTP-only cookies
- Session ID is regenerated after login
- Protected pages use `requireLogin()`

## Project Structure

```
sl-flood-reporting/
├── assets/
│   ├── css/style.css
│   └── images/logo.svg
├── config/
│   ├── config.php
│   └── database.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── session.php
├── database.sql
├── index.php
├── register.php
├── login.php
├── dashboard.php
└── logout.php
```
