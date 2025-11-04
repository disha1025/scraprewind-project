<?php
// Include the database configuration file
include 'config.php';

// Example: Add product to cart
$user_id = 1;  // Assume a logged-in user with ID 1
$product_id = $_POST['product_id'];  // Assuming product_id is sent via POST method
$quantity = $_POST['quantity'];  // Assuming quantity is sent via POST method

// Fetch product details
$sql = "SELECT price FROM products WHERE product_id = $product_id";
$product = $conn->query($sql)->fetch_assoc();

if ($product) {
    $total_price = $product['price'] * $quantity;

    // Insert item into the cart
    $cart_sql = "INSERT INTO cart_items (cart_id, product_id, quantity, total_price) VALUES 
                 ((SELECT cart_id FROM cart WHERE user_id = $user_id), $product_id, $quantity, $total_price)";
    
    if ($conn->query($cart_sql) === TRUE) {
        echo "Product added to cart successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Product not found!";
}

$conn->close();
?>
