<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$product = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM products WHERE id=$id")
);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    mysqli_query($conn,
        "UPDATE products SET name='$name', price='$price' WHERE id=$id"
    );

    header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h2>Edit Product</h2>

<form method="POST">
    <input type="text" name="name" value="<?php echo $product['name']; ?>" required><br><br>
    <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required><br><br>
    <button name="update">Update</button>
</form>

</body>
</html>
