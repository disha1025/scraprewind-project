<?php
// Include the database configuration file
include 'config.php';

// Get product ID from the URL
$product_id = $_GET['id'];

// Fetch product details from the database
$sql = "SELECT * FROM products WHERE product_id = $product_id";
$result = $conn->query($sql);
$product = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category = $_POST['category'];

    // Update product details in the Products table
    $sql = "UPDATE products SET product_name='$product_name', price='$price', description='$description', category='$category' WHERE product_id = $product_id";

    if ($conn->query($sql) === TRUE) {
        echo "Product updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>

<!-- HTML form for updating a product -->
<form action="update_product.php?id=<?php echo $product_id; ?>" method="POST">
    <input type="text" name="product_name" value="<?php echo $product['product_name']; ?>" required><br>
    <input type="text" name="price" value="<?php echo $product['price']; ?>" required><br>
    <textarea name="description" required><?php echo $product['description']; ?></textarea><br>
    <input type="text" name="category" value="<?php echo $product['category']; ?>" required><br>
    <button type="submit">Update Product</button>
</form>
