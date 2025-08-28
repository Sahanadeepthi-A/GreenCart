<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['customer_id'])) {
  header("Location: login-register.html");
  exit();
}

if (!isset($_GET['id'])) {
  header("Location: products.php");
  exit();
}

$customer_id = $_SESSION['customer_id'];
$product_id = intval($_GET['id']);

// Update session cart
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}
$_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + 1;

// Update cart table
$check = mysqli_query($conn, "SELECT * FROM cart WHERE customer_id=$customer_id AND product_id=$product_id");
if (mysqli_num_rows($check) > 0) {
  mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE customer_id=$customer_id AND product_id=$product_id");
} else {
  mysqli_query($conn, "INSERT INTO cart (customer_id, product_id, quantity) VALUES ($customer_id, $product_id, 1)");
}

header("Location: cart.php");
exit();
?>




