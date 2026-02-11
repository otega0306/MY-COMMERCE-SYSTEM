<?php
session_start();
include "config/db.php";

$error = "";
$success = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Basic validation
    if ($name == "" || $email == "" || $password == "") {
        $error = "All fields are required!";
    } else {

        // Check if email already exists
        $check = "SELECT id FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {
            $error = "Email already registered!";
        } else {

            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, email, password)
                    VALUES ('$name', '$email', '$hashed')";

            if (mysqli_query($conn, $sql)) {
                $success = "Registration successful! You can login now.";
            } else {
                $error = "Something went wrong!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>User Registration</h2>

<?php
if ($error != "") echo "<p style='color:red;'>$error</p>";
if ($success != "") echo "<p style='color:green;'>$success</p>";
?>

<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="register">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login</a></p>

</body>
</html>
