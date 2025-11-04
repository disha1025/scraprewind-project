<?php
// Include the database configuration file
include 'config.php';

// Get product ID from the URL
$product_id = $_GET['id'];

// Delete the product from the Products table
$sql = "DELETE FROM products WHERE product_id = $product_id";

if ($conn->query($sql) === TRUE) {
    echo "Product deleted successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
