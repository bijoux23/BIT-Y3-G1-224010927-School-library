# Online School Library System

A PHP + MySQL school library management project with HTML, CSS and JavaScript.

## Features
- Public homepage and librarian login
- Dashboard statistics and recent borrowing activity
- Book catalogue: add, edit, search and delete
- Student registration: add, edit, search and delete
- Book loans with availability checks and due dates
- Returns and overdue fine calculation
- Prepared SQL statements, password hashing, session authentication and CSRF tokens

## Requirements
- Windows, macOS or Linux
- XAMPP (Apache + PHP + MySQL)
- PHP 8.0+ recommended
- MySQL 5.7+ or MariaDB
#DEMO VIDEO
youtube:https://youtu.be/1tWKvy-2Go4

## Installation using XAMPP (Windows)
1. Extract the `online_school_library` folder into `C:\xampp\htdocs\`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin` in your browser.
4. You do not need to create the database manually; the setup page creates it.
5. Visit `http://localhost/online_school_library/setup.php`.
6. When setup succeeds, visit `http://localhost/online_school_library/`.
7. Sign in with the initial administrator account:
   - Email: `admin@school.com`
   - Password: `Admin@123`
8. Delete `setup.php` after installation. Change the default password before using the system for real records.

## Database configuration
Edit `config/config.php` if your MySQL username, password, host or database name differs from the XAMPP defaults.

## Fine calculation
The returns page currently calculates a fine of **500 RWF per overdue day**. Change `$finePerDay` in `returns.php` if your lecturer or school requires another rate.

## Main database entities
- `users`: system accounts
- `books`: ISBN, title, author, category and copy counts
- `students`: registration number, full name and class
- `loans`: book/student references, borrow date, due date, return date, fine and status

## Important notes
- The `users` table includes `full_name` in addition to the assignment's listed fields so the interface can display the librarian's name.
- Use sample data for demonstrations. Do not use the default password or expose this project publicly without additional production hardening, HTTPS, backups and an administrator password-change feature.
