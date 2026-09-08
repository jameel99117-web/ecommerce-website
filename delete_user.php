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
    if (!empty($_POST['user_id']) && is_numeric($_POST['user_id'])) {
        $user_id = (int) $_POST['user_id'];

        // OPTIONAL: Handle dependent records first here to avoid FK errors
        // Example: Delete related orders or reviews if needed
        // $conn->query("DELETE FROM orders WHERE user_id = $user_id");
        // $conn->query("DELETE FROM customer_reviews WHERE user_id = $user_id");

        // Prepare and bind
        $stmt = $conn->prepare("DELETE FROM user_account WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);

        if ($stmt->execute()) {
            echo "<script>alert('✅ User deleted successfully'); window.location.href='user_account.html';</script>";
        } else {
            echo "❌ Error deleting user: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "⚠️ Invalid User ID.";
    }
}

$conn->close();
?>
