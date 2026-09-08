<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? '';
    $product_name = $_POST['product_name'] ?? '';
    $price = $_POST['price'] ?? '';
    $description = $_POST['description'] ?? '';
    $review_id = $_POST['review_id'] ?? '';
    $order_id = $_POST['order_id'] ?? '';

    $sql = "INSERT INTO products (
        product_id, product_name, price, description, review_id, order_id
    ) VALUES (
        '$product_id', '$product_name', '$price', '$description', '$review_id', '$order_id'
    )";

    if (mysqli_query($connect, $sql)) {
        echo "✅ Product registered successfully!";
    } else {
        echo "❌ Error: " . mysqli_error($connect);
    }
}
?>
