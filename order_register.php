<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? '';
    $order_date = $_POST['order_date'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    $order_status = $_POST['order_status'] ?? '';

    $sql = "INSERT INTO orders (
        order_id, order_date, payment_method, order_status
    ) VALUES (
        '$order_id', '$order_date', '$payment_method', '$order_status'
    )";

    if (mysqli_query($connect, $sql)) {
        echo "✅ Order saved successfully!";
    } else {
        echo "❌ Error: " . mysqli_error($connect);
    }
} else {
    echo "⚠️ Please submit the form.";
}
?>
