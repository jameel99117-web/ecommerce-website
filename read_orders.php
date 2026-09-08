<?php
// read_orders.php

$servername = "localhost";
$username = "root";
$password = "";
$database = "e_commerce";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM orders";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Orders List - Glamour Gallery</title>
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

    <h1>Orders List</h1>
    <a href="order.html">← Back to Order Management</a>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Order Date</th>
                    <th>Payment Method</th>
                    <th>Order Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['order_id']) ?></td>
                    <td><?= htmlspecialchars($row['order_date']) ?></td>
                    <td><?= htmlspecialchars($row['payment_method']) ?></td>
                    <td><?= htmlspecialchars($row['order_status']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>

<?php
$conn->close();
?>

</body>
</html>
