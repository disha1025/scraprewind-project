<?php
session_start();
include 'connection.php'; // Include the database connection

$sql = "SELECT * FROM orders ORDER BY order_date DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>
            <tr>
                <th>Order ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Total Price</th>
                <th>Payment Status</th>
                <th>Order Date</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['user_name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['address']}</td>
                <td>₹{$row['total_price']}</td>
                <td>{$row['payment_status']}</td>
                <td>{$row['order_date']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No orders found.";
}
?>
