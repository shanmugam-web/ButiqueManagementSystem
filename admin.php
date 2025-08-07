<?php
// filepath: c:\xampp\htdocs\Auth2\Auth\Auth\add_admin.php
include 'config.php';

$password = password_hash('admin123', PASSWORD_BCRYPT);
$query = $pdo->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
$query->execute(['Admin Name', 'admin@example.com', $password]);
echo "Admin added successfully!";
?>