<?php
// Include the database configuration file
include 'config.php';

$user_id = 1;  // Assume a logged-in user with ID 1

// Calculate total price of the cart
$sql = "SELECT SUM(total_price) as total FROM cart_items WHERE cart_id = (SELECT cart_id FROM cart WHERE user_id = $user_id)";
$cart_total = $conn->query($sql)->fetch_assoc()['total'];

// Insert the order
$order_sql = "INSERT INTO orders (user_id, cart_id, total_amount) 
              VALUES ($user_id, (SELECT cart_id FROM cart WHERE user_id = $user_id), $cart_total)";
              
if ($conn->query($order_sql) === TRUE) {
    echo "Order placed successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
