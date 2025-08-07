USE admin_panel;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

<?php
// filepath: c:\xampp\htdocs\Auth2\Auth\Auth\home.php
<?php
session_start();
// Include database connection
include 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit();
}

// Fetch admin profile data
$admin_id = $_SESSION['admin_id'];
$query = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
query->execute([$admin_id]);
$admin = $query->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    echo "Admin profile not found.";
    exit();
}
?>