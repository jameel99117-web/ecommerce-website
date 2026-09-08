<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $inventory_id = $_POST['inventory_id'];
    $serial_no    = $_POST['serial_no'];
    $location     = $_POST['location'];
    $stock_status = $_POST['stock_status'];
    $product_id   = $_POST['product_id'];
    $order_id     = $_POST['order_id'];

    // SQL statement to update inventory
    $sql = "UPDATE inventory 
            SET serial_no = ?, location = ?, stock_status = ?, product_id = ?, order_id = ?
            WHERE inventory_id = ?";

    // Prepare statement
    $stmt = $connect->prepare($sql);
    $stmt->bind_param("sssiii", $serial_no, $location, $stock_status, $product_id, $order_id, $inventory_id);

    // Execute and check result
    if ($stmt->execute()) {
        echo "✅ Inventory updated successfully!";
    } else {
        echo "❌ Error updating inventory: " . $connect->error;
    }

    // Close connections
    $stmt->close();
    $connect->close();
}
?>
