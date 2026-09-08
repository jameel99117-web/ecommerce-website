<?php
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

    // Hash password if provided
    $hashed_password = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;

    $sql = "UPDATE user_account SET 
                order_history = ?, 
                phone1 = ?, 
                email = ?, 
                password = COALESCE(?, password), 
                house_no = ?, 
                street_no = ?, 
                order_id = ?, 
                review_id = ?
            WHERE user_id = ?";

    $stmt = $connect->prepare($sql);
    $stmt->bind_param("ssssiiiii", $order_history, $phone1, $email, $hashed_password, $house_no, $street_no, $order_id, $review_id, $user_id);

    if ($stmt->execute()) {
        echo "✅ User updated successfully!";
    } else {
        echo "❌ Error updating user: " . $connect->error;
    }

    $stmt->close();
    $connect->close();
}
?>

