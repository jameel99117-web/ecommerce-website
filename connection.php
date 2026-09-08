<?php
// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$database = "e_commerce";

// Create connection
$connect = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$connect) {
    die(" Connection failed: " . mysqli_connect_error());
}

// echo " Database connected successfully!";
?>
