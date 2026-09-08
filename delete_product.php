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
    if (!empty($_POST['product_id']) && is_numeric($_POST['product_id'])) {
        $product_id = (int) $_POST['product_id'];

        // Prepare and bind with correct table name
        $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt->bind_param("i", $product_id);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Product deleted successfully'); window.location.href='product.html';</script>";
        } else {
            echo "❌ Error deleting record: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "⚠️ Invalid Product ID.";
    }
}

$conn->close();
?>

