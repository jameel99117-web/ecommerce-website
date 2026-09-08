<?php
// Database connection
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "e_commerce";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!empty($_POST['inventory_id']) && is_numeric($_POST['inventory_id'])) {
        $inventory_id = (int) $_POST['inventory_id'];

        // Prepare and bind
        $stmt = $conn->prepare("DELETE FROM inventory WHERE inventory_id = ?");
        $stmt->bind_param("i", $inventory_id);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Inventory deleted successfully'); window.location.href='inventory.html';</script>";
        } else {
            echo "❌ Error deleting record: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "⚠️ Invalid Inventory ID.";
    }
}

$conn->close();
?>
