<?php
// admin_login.php
session_start();
if (isset($_SESSION['admin_id'])) {
    // If already logged in, redirect to the dashboard
    header('Location: admin_dashboard.php');
    exit();
}

// Login logic here
?>