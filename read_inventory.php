<?php
// read_inventory.php

$servername = "localhost";
$username = "root";
$password = "";
$database = "e_commerce";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query inventory table
$sql = "SELECT * FROM inventory";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Inventory List - Glamour Gallery</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #EEF5E8;
        color: #1C2B22;
        padding: 30px;
    }
    h1 {
        margin-bottom: 20px;
        color: #1F4D3A;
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
    a {
        display: inline-block;
        margin-bottom: 20px;
        font-weight: bold;
        color: #1F4D3A;
        text-decoration: none;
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

<h1>Inventory List</h1>
<a href="inventory.html">← Back to Inventory Management</a>

<?php if ($result && $result->num_rows > 0): ?>
<table>
    <thead>
        <tr>
            <th>Inventory ID</th>
            <th>Serial No</th>
            <th>Location</th>
            <th>Stock Status</th>
            <th>Product ID</th>
            <th>Order ID</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['inventory_id']) ?></td>
            <td><?= htmlspecialchars($row['serial_no']) ?></td>
            <td><?= htmlspecialchars($row['location']) ?></td>
            <td><?= htmlspecialchars($row['stock_status']) ?></td>
            <td><?= htmlspecialchars($row['product_id']) ?></td>
            <td><?= htmlspecialchars($row['order_id']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
<p>No inventory records found.</p>
<?php endif; ?>

<?php
$conn->close();
?>

</body>
</html>
