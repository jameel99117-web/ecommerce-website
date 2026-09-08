<?php
// read_products.php

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$database = "e_commerce";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch products from database
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Product List - Glamour Gallery</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            padding: 30px;
            background: #EEF5E8;
            color: #1C2B22;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 15px rgba(31, 77, 58, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            padding: 14px 18px;
            border: 1px solid #DCEBCF;
            text-align: left;
        }
        th {
            background: linear-gradient(90deg, #1F4D3A, #37634C);
            color: #EEF5E8;
            font-weight: 700;
        }
        tr:hover {
            background: #F4F8F0;
        }
        h1 {
            margin-bottom: 20px;
            color: #1F4D3A;
        }
        a {
            display: inline-block;
            margin-bottom: 20px;
            color: #1F4D3A;
            text-decoration: none;
            font-weight: bold;
            padding: 8px 16px;
            background: #DCEBCF;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        a:hover {
            background: #4F7A5A;
            color: white;
        }
    </style>
</head>
<body>

    <h1>Product List</h1>
    <a href="product.html">← Back to Product Management</a>

    <?php if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Review ID</th>
                <th>Order ID</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['product_id']) ?></td>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td><?= htmlspecialchars($row['price']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td><?= htmlspecialchars($row['review_id']) ?></td>
                <td><?= htmlspecialchars($row['order_id']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No products found.</p>
    <?php endif; ?>

<?php $conn->close(); ?>

</body>
</html>
