<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/login-style.css">
    <link href="/img/logo.png" rel="icon" sizes="16x16" />
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
</head>
<body>
    <div class="loginBox">
        <img src="/img/logo.png" class="user" alt="User Image">
        <h2>Log In Here</h2>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
            <p>Email</p>
            <input type="text" name="email" placeholder="Enter Email" required>
            <p>Password</p>
            <input type="password" name="password" placeholder="••••••••" required>
            <input type="submit" name="login" value="LOGIN">
            <a href="#" class="a">Forgot Password?</a>
            <h5>Sign Up Using</h5>
            <ul>
                <li><a href="#" class="facebook"><i class="fa fa-facebook"></i></a></li>
                <li><a href="#" class="google"><i class="fa fa-google"></i></a></li>
            </ul>
            <h4>Create account? <a class="txt2" href="registration.php">Sign Up</a></h4>
        </form>
    </div>

    <?php
// Start session
session_start();

// Include database configuration file
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get email and password from the form
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check if user exists
    $stmt = $conn->prepare("SELECT id, password FROM reg WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Bind the result to variables
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $hashed_password)) {
            // Set session variables
            $_SESSION['user_id'] = $id;
            $_SESSION['email'] = $email;

            // Popup box using JavaScript for successful login
            echo "<script>
                    alert('You have been logged in successfully!');
                    setTimeout(function() {
                        window.location.href = 'index.php';
                    }, 1000); // Redirect after 1 second
                  </script>";
        } else {
            echo "<p style='color:red;'>Invalid email or password.</p>";
        }
    } else {
        echo "<p style='color:red;'>Invalid email or password.</p>";
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>

</body>
</html>
