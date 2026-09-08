<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['review_id']) && !empty($_POST['review_id'])) {
        $review_id = intval($_POST['review_id']); // Sanitize input to integer

        // Prepare and execute the DELETE query
        $sql = "DELETE FROM customer_reviews WHERE review_id = $review_id";

        if ($connect->query($sql) === TRUE) {
            echo "Review deleted successfully.";
        } else {
            echo "Error deleting review: " . $connect->error;
        }
    } else {
        echo "Review ID is required.";
    }
} else {
    echo "Invalid request method.";
}
?>
