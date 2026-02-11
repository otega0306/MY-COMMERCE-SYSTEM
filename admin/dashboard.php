<?php
session_start();

// If user not logged in OR not admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Admin Dashboard</h1>
<p>Welcome, Admin!</p>

<a href="../logout.php">Logout</a>

</body>
</html>
