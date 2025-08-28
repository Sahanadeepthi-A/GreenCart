<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['customer_id']))
    exit();

$customer_id = $_SESSION['customer_id'];
$product_id = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);

if ($quantity < 1) $quantity = 1;

$sql = "UPDATE cart SET quantity = $quantity WHERE customer_id = $customer_id AND product_id = $product_id";
mysqli_query($conn, $sql);
?>


