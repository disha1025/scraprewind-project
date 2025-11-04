<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Registration</title>
	<link rel="stylesheet" type="text/css" href="css/reg-style.css">
	<!-- Use relative path or public URL for favicon -->
	<link href="/img/logo.png" rel="icon" sizes="16x16" />
	<!-- Font Awesome -->
	<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
</head>
<body>
<div class="regBox">
		<!-- Ensure the image URL is correct or replace with a local file -->
		<img src="C:\xampp\htdocs\scraprewind-project\img\logo.png" class="user">

    <!-- Registration form container -->
    <div class="form-container">
        <h2>Registration Form</h2>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
            <label for="firstname">First Name:</label>
            <input type="text" name="firstname" id="firstname" required><br>

            <label for="lastname">Last Name:</label>
            <input type="text" name="lastname" id="lastname" required><br>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required><br>

            <label for="gender">Gender:</label>
            <input type="radio" name="gender" value="Male" required> Male
            <input type="radio" name="gender" value="Female" required> Female<br><br>

            <label for="dob">Date of Birth:</label>
            <input type="date" name="dob" id="dob" required><br>

            <label for="phone">Phone:</label>
            <input type="tel" name="phone" id="phone" required><br>

            <label for="address">Address:</label>
            <textarea name="address" id="address" required></textarea><br>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required><br>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" id="confirm_password" required><br>

            <input type="submit" value="Register">
        </form>
    </div>

    <?php
    // Include the database configuration file
    include 'config.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $firstname = trim($_POST["firstname"]);
        $lastname = trim($_POST["lastname"]);
        $email = trim($_POST["email"]);
        $gender = $_POST["gender"];
        $dob = $_POST["dob"];
        $phone = trim($_POST["phone"]);
        $address = trim($_POST["address"]);
        $password = trim($_POST["password"]);
        $confirm_password = trim($_POST["confirm_password"]);

        // Check if passwords match
        if ($password != $confirm_password) {
            echo "<p style='color:red;'>Passwords do not match.</p>";
        } else {
            // Check if email already exists
            $check_email = $conn->prepare("SELECT id FROM reg WHERE email = ?");
            $check_email->bind_param("s", $email);
            $check_email->execute();
            $check_email->store_result();

            if ($check_email->num_rows > 0) {
                echo "<p style='color:red;'>Email is already registered.</p>";
            } else {
                // Hash the password before storing
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Prepare SQL statement to insert user data
                $stmt = $conn->prepare("INSERT INTO reg (firstname, lastname, email, gender, dob, phone, address, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssssss", $firstname, $lastname, $email, $gender, $dob, $phone, $address, $hashed_password);

                if ($stmt->execute()) {
                    // JavaScript alert for success and redirect
                    echo "<script>
                            alert('Registration successful! You will be redirected to the login page.');
                            window.location.href = 'login.php';
                          </script>";
                } else {
                    echo "<p style='color:red;'>Error: Could not complete registration. Please try again.</p>";
                }

                // Close statement
                $stmt->close();
            }

            // Close email check statement
            $check_email->close();
        }
    }

    // Close connection
    $conn->close();
    ?>
</body>
</html>
