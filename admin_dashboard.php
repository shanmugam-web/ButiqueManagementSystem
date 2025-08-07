<!-- filepath: c:\xampp\htdocs\Auth2\Auth\Auth\admin_dashboard.php -->
<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    // If not logged in, redirect to the login page
    header('Location: admin_login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Welcome to the Admin Dashboard</h1>
        <a href="logout.php" class="logout-button">Logout</a>
    </div>
</body>
</html>