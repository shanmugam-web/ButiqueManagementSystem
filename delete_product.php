<?php
// filepath: c:\Users\shanm\OneDrive\Desktop\Auth\delete_product.php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    echo "Product deleted successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
</head>
<body>
    <h1>Delete Product</h1>
    <form method="POST">
        <label>Product ID:</label>
        <input type="number" name="product_id" required><br>
        <button type="submit">Delete Product</button>
    </form>
</body>
</html>