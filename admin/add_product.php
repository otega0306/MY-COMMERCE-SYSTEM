<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    $sql = "INSERT INTO products (name, price) VALUES ('$name', '$price')";
    if (mysqli_query($conn, $sql)) {
        $message = "Product added!";
    } else {
        $message = "Error!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h2>Add Product</h2>
<p><?php echo $message; ?></p>

<form method="POST">
    <input type="text" name="name" placeholder="Product name" required><br><br>
    <input type="number" step="0.01" name="price" placeholder="Price" required><br><br>
    <button name="add">Add Product</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
