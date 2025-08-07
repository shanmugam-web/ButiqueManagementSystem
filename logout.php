<!-- filepath: c:\xampp\htdocs\Auth2\Auth\Auth\logout.php -->
<?php
session_start();
session_destroy();
header('Location: index.php');
exit();
?>