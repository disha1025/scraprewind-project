<?php
// Include the database configuration file
include 'config.php';

// Query to get all products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products List</title>
</head>
<body>

<h1>Product List</h1>

<table border="1">
    <tr>
        <th>Product ID</th>
        <th>Product Name</th>
        <th>Price</th>
        <th>Description</th>
        <th>Category</th>
        <th>Actions</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($product = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $product['product_id'] . "</td>
                    <td>" . $product['product_name'] . "</td>
                    <td>" . $product['price'] . "</td>
                    <td>" . $product['description'] . "</td>
                    <td>" . $product['category'] . "</td>
                    <td>
                        <a href='update_product.php?id=" . $product['product_id'] . "'>Edit</a> | 
                        <a href='delete_product.php?id=" . $product['product_id'] . "'>Delete</a>
                    </td>
                </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No products found.</td></tr>";
    }
    ?>

</table>

<a href="add_product.php">Add New Product</a>

</body>
</html>

<?php
$conn->close();
