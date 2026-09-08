<?php
// Include DB connection
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id        = $_POST['user_id'];
    $order_history  = $_POST['order_history'];
    $phone1         = $_POST['phone1'];
    $email          = $_POST['email'];
    $password       = $_POST['password'];
    $house_no       = $_POST['house_no'];
    $street_no      = $_POST['street_no'];
    $order_id       = $_POST['order_id'];
    $review_id      = $_POST['review_id'];

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into DB
    $sql = "INSERT INTO user_account (
                user_id, order_history, phone1, email, password, house_no, street_no, order_id, review_id
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?
            )";

    $stmt = $connect->prepare($sql);
    $stmt->bind_param("isssssiii", $user_id, $order_history, $phone1, $email, $hashed_password, $house_no, $street_no, $order_id, $review_id);

    if ($stmt->execute()) {
        echo "🎉 User registered successfully!";
    } else {
        echo "❌ Error: " . $connect->error;
    }

    $stmt->close();
    $connect->close();
}
?>

