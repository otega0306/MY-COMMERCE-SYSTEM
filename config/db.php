<?php
$host = "localhost";
$user = "root";
$password = "root123";
$dbname = "ecommerce_php";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

