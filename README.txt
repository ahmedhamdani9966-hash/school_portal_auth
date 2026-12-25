WE Student Portal - Authentication files

1. Copy config.php, auth_check.php, register.php, login.php and logout.php
   into C:\xampp\htdocs\school_portal

2. In phpMyAdmin, select school_db and run:

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','student') DEFAULT 'student'
);

3. At the very top of index.php, before any HTML/output:

<?php
session_start();
include "auth_check.php";

if ($_SESSION['role'] !== 'admin') {
    header("Location: student.php");
    exit();
}
?>

Keep your existing mysqli connection and student add/list/delete code below it.

4. At the very top of student.php, before any HTML/output:

<?php
include "auth_check.php";
?>

Keep the existing search and results code below it.

5. At the very top of nav.php:

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

Inside the navbar's .navbar-nav.ms-auto area, use:

<?php if (isset($_SESSION['user_id'])): ?>
    <span class="navbar-text text-white me-3">
        Hi, <?= htmlspecialchars($_SESSION['username']) ?>
    </span>
    <a class="nav-link" href="logout.php">Logout</a>
<?php else: ?>
    <a class="nav-link" href="login.php">Login</a>
<?php endif; ?>

Test:
- Open http://localhost/school_portal/register.php
- Register student and admin accounts.
- Log in with each account and test the redirects.
- Log out and try opening index.php and student.php directly.

SECURITY NOTE:
The assignment asks for an Admin option in the public registration form.
That means anyone can register as admin. For a real portal, remove the admin
option and assign admin roles only through a trusted database/admin process.
