<?php
session_start();
include "config/db.php";

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>

<h1>Products</h1>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div style="border:1px solid #000; padding:10px; margin:10px;">
        <h3><?php echo $row['name']; ?></h3>
        <p>Price: $<?php echo $row['price']; ?></p>
    </div>
<?php } ?>

<?php if (isset($_SESSION['user_id'])) { ?>
    <p>Logged in as <?php echo $_SESSION['role']; ?></p>
    <a href="logout.php">Logout</a>
<?php } else { ?>
    <a href="login.php">Login</a>
<?php } ?>

</body>
</html>

