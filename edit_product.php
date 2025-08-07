<?php
// filepath: c:\Users\shanm\OneDrive\Desktop\Auth\edit_product.php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ? WHERE id = ?");
    $stmt->execute([$product_name, $price, $product_id]);
    echo "Product updated successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>
    <h1>Edit Product</h1>
    <form method="POST">
        <label>Product ID:</label>
        <input type="number" name="product_id" required><br>
        <label>Product Name:</label>
        <input type="text" name="product_name" required><br>
        <label>Price:</label>
        <input type="number" name="price" required><br>
        <button type="submit">Update Product</button>
    </form>
</body>
</html>