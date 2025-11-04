<?php
// Include the database configuration file
include 'config.php';

// Start session and check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "You need to log in first.";
    exit;
}

// Retrieve logged-in user's data
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE user_id = $user_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "Username: " . $user['username'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
} else {
    echo "User not found!";
}

$conn->close();
?>

<!-- HTML part -->
<a href="logout.php">Logout</a>
