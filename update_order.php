<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id       = $_POST['order_id'];
    $order_date     = $_POST['order_date'];
    $payment_method = $_POST['payment_method'];
    $order_status   = $_POST['order_status'];

    // Build SQL with placeholders
    $sql = "UPDATE orders 
            SET order_date = ?, payment_method = ?, order_status = ?
            WHERE order_id = ?";

    // Prepare the statement
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("sssi", $order_date, $payment_method, $order_status, $order_id);

    if ($stmt->execute()) {
        echo "✅ Order updated successfully!";
    } else {
        echo "❌ Error updating order: " . $connect->error;
    }

    $stmt->close();
    $connect->close();
}
?>
