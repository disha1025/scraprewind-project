<?php
// Include the database configuration file
include 'config.php';

// Example query to fetch products from the database
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Product: " . $row['name'] . " - Price: ₹" . $row['price'] . "<br>";
    }
} else {
    echo "No products found!";
}

$conn->close();  // Close the connection when done
?>
