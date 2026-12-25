<?php
include "config.php";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = filter_var(trim($_POST["username"] ?? ""));
    $password = filter_var($_POST["password"] ?? "");
    $role = filter_var($_POST["role"] ?? "student");
    if (!in_array($role, ["student", "admin"], true)) {
        $role = "student";
    }

if ($username === "" || $password === "") {
     $msg = '<div class="alert alert-danger">Please fill in all fields.</div>';
    } else {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare(
   "INSERT INTO users (username, password, role) VALUES (?, ?, ?)" );
    $stmt->execute([$username, $hashedPassword, $role]);
    $msg = '<div class="alert alert-success">
    Registration successful!
    <a href="login.php">Login
     here</a></div>';
}catch (PDOException $e) {
if ($e->getCode() === "23000") {
$msg = '<div class="alert alert-danger">
Username already exists!</div>';
} else {
$msg = '<div class="alert alert-danger">Registration failed. Please try again.</div>';
}}
}}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - WE Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="text-center mb-4">Create Account</h2>
            <?= $msg ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
      <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
         <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-control">
    <option value="student">Student</option>
         <option value="admin">Admin</option>
 </select>
</div>
     <button type="submit" class="btn btn-success w-100">Register</button>
     </form>
    <p class="text-center mt-3 mb-0">
        Already have an account? <a href="login.php">Login</a>
    </p>
</div>
</div>
</div>
</body>
</html>
