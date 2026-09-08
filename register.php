<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_history = $_POST['order_history'] ?? '';
    $phone1 = $_POST['phone1'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $house_no = $_POST['house_no'] ?? '';
    $street_no = $_POST['street_no'] ?? '';
    $order_id = $_POST['order_id'] ?? '';
    $review_id = $_POST['review_id'] ?? '';

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);








    
    $sql = "INSERT INTO user_account (
        order_history, phone1,  email, password, house_no, street_no, order_id, review_id
    ) VALUES (
        '$order_history', '$phone1',  '$email', '$hashed_password', '$house_no', '$street_no', '$order_id', '$review_id'
    )";

    if (mysqli_query($connect, $sql)) {
        echo "🎉 User registered successfully!";
    } else {
        echo "❌ Error: " . mysqli_error($connect);
    }
} else {
    echo "⚠️ Please submit the form from the HTML page.";
}
?>

