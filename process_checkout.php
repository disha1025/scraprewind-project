<?php
session_start();
include 'db_connect.php'; // Include the database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $totalPrice = 0;

    // Calculate the total price from the session cart
    foreach ($_SESSION['cart'] as $item) {
        $totalPrice += $item['price'];
    }

    // Insert the order into the orders table
    $sql = "INSERT INTO orders (user_name, email, address, total_price) VALUES ('$name', '$email', '$address', '$totalPrice')";
    
    if ($conn->query($sql) === TRUE) {
        $order_id = $conn->insert_id; // Get the inserted order ID

        // Insert the ordered items into the order_items table
        foreach ($_SESSION['cart'] as $item) {
            $product_id = $item['id'];
            $product_name = $item['name'];
            $product_price = $item['price'];
            $quantity = 1; // Assuming the quantity is always 1 for simplicity

            $sql = "INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity) 
                    VALUES ('$order_id', '$product_id', '$product_name', '$product_price', '$quantity')";

            $conn->query($sql); // Insert each item
        }

        // Clear the cart after successful order
        unset($_SESSION['cart']);

        echo "Order placed successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
