# Academic & Order Management Web App

A web-based information system built with PHP and MySQL that combines two modules in one application: academic data management (students, lecturers, thesis supervision) and order management (customers, products, orders).

It has an admin panel for managing data and a public frontend for viewing it. Built as a final project for a Web Development course.

## Features

**Admin panel**
- Admin login and logout
- Dashboard as the main navigation
- Full CRUD (create, read, update, delete) for every module
- Document and image upload

**Academic module**
- Students, lecturers, and academic advisors
- Thesis registration, thesis supervision log, and thesis exam schedule

**Order module**
- Customers, products, and orders

**Frontend**
- Public page that displays data from the database

## Tech Stack

PHP 8, MySQL/MariaDB, HTML, CSS, JavaScript, Bootstrap 5, XAMPP

## How to Run Locally

1. Clone or download this repo into `C:\xampp\htdocs\`
2. Start Apache and MySQL in XAMPP
3. Open phpMyAdmin, create a database named `tugasakhir`, then import `tugasakhir.sql`
4. Check the database settings in `admin/includes/config.php` and `frontend/includes/config.php` (default XAMPP: user `root`, empty password)
5. Create a folder `admin/dokumen/` for document uploads (not included in the repo)
6. Open `http://localhost/webdev_pt10/admin/login.php` for the admin panel, or `http://localhost/webdev_pt10/frontend/index2.php` for the frontend

**Demo admin login:** `admin@example.com` / `admin123`

## Notes

- Data in `tugasakhir.sql` is dummy data for demonstration.
- Passwords are stored as plain text for learning purposes. A real system should use password hashing.

## Author

Gilbert Hahijary - [@gilberthahijary](https://github.com/gilberthahijary)
