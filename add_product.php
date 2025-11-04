<?php
// Include the database configuration file
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category = $_POST['category'];

    // Insert product into the Products table
    $sql = "INSERT INTO products (product_name, price, description, category) 
            VALUES ('$product_name', '$price', '$description', '$category')";

    if ($conn->query($sql) === TRUE) {
        echo "Product added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>

<!-- HTML form for adding a new product -->
<form action="add_product.php" method="POST">
    <input type="text" name="product_name" placeholder="Product Name" required><br>
    <input type="text" name="price" placeholder="Price" required><br>
    <textarea name="description" placeholder="Description" required></textarea><br>
    <input type="text" name="category" placeholder="Category" required><br>
    <button type="submit">Add Product</button>
</form>
