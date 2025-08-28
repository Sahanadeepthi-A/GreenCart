<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['customer_id'])) {
  header("Location: login-register.html");
  exit();
}

$customer_id = $_SESSION['customer_id'];
$product_id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM cart WHERE customer_id = $customer_id AND product_id = $product_id");

unset($_SESSION['cart'][$product_id]);

header("Location: cart.php");
exit();
?>

