<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $review_id = $_POST['review_id'] ?? '';
    $review_date = $_POST['review_date'] ?? '';
    $review_time = $_POST['review_time'] ?? '';
    $rating = $_POST['rating'] ?? '';

    $sql = "INSERT INTO customer_reviews (
        review_id, review_date, review_time, rating
    ) VALUES (
        '$review_id', '$review_date', '$review_time', '$rating'
    )";

    if (mysqli_query($connect, $sql)) {
        echo "✅ Review submitted successfully!";
    } else {
        echo "❌ Error: " . mysqli_error($connect);
    }
}
?>
