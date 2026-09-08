<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_id   = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $price        = $_POST['price'];
    $description  = $_POST['description'];
    $review_id    = $_POST['review_id'];
    $order_id     = $_POST['order_id'];

    $sql = "UPDATE products 
            SET product_name = ?, price = ?, description = ?, review_id = ?, order_id = ?
            WHERE product_id = ?";

    $stmt = $connect->prepare($sql);
    $stmt->bind_param("sdssii", $product_name, $price, $description, $review_id, $order_id, $product_id);

    if ($stmt->execute()) {
        echo "✅ Product updated successfully!";
    } else {
        echo "❌ Error updating product: " . $connect->error;
    }

    $stmt->close();
    $connect->close();
}
?>
