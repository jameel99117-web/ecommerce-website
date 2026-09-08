<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serial_no = $_POST['serial_no'] ?? '';
    $location = $_POST['location'] ?? '';
    $stock_status = $_POST['stock_status'] ?? '';
    $product_id = $_POST['product_id'] ?? '';
    $order_id = $_POST['order_id'] ?? '';

    $sql = "INSERT INTO inventory (
        serial_no, location, stock_status, product_id, order_id
    ) VALUES (
        '$serial_no', '$location', '$stock_status', '$product_id', '$order_id'
    )";

    if (mysqli_query($connect, $sql)) {
        echo "✅ Inventory item added successfully!";
    } else {
        echo "❌ Error: " . mysqli_error($connect);
    }
} else {
    echo "⚠️ Please submit the form.";
}
?>
