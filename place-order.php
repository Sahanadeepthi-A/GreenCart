<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: checkout.php");
  exit();
}

if (!isset($_SESSION['customer_id'])) {
  header("Location: login-register.html");
  exit();
}


$customer_id = $_SESSION['customer_id'];

$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$delivery_method = mysqli_real_escape_string($conn, $_POST['delivery_method']);

$quantities = $_POST['quantity'];
$total = 0;
$details = '';

// Fetch cart items from DB
$query = "SELECT p.*, c.quantity 
          FROM cart c 
          JOIN product p ON c.product_id = p.product_id 
          WHERE c.customer_id = $customer_id";

$result = mysqli_query($conn, $query);
if (!$result || mysqli_num_rows($result) == 0) {
  echo "Cart is empty.";
  exit();
}

while ($row = mysqli_fetch_assoc($result)) {
  $pid = $row['product_id'];
  $qty = isset($quantities[$pid]) ? intval($quantities[$pid]) : $row['quantity'];
  $subtotal = $row['price'] * $qty;

  $details .= $row['name'] . ' x' . $qty . ' (₹' . $subtotal . '), ';
  $total += $subtotal;
}

$details = rtrim($details, ', ');

$delivery_date = date('Y-m-d', strtotime('+2 days'));

$sql = "INSERT INTO orders (customer_id, product_details, total_amount, shipping_address, delivery_method, order_status_id, payment_id, order_date, delivery_date)
        VALUES ('$customer_id', '$details', '$total', '$address', '$delivery_method', 1, 1, NOW(), '$delivery_date')";

if (mysqli_query($conn, $sql)) {
  $order_id = mysqli_insert_id($conn);

  // Insert payment
  $insert_payment = "INSERT INTO payment (order_id, payment_method, amount, payment_status) 
                     VALUES ('$order_id', '$payment_method', '$total', 'Pending')";
  mysqli_query($conn, $insert_payment);

  // Clear cart from DB and session
  mysqli_query($conn, "DELETE FROM cart WHERE customer_id = $customer_id");
  unset($_SESSION['cart']);

  header("Location: order-confirmation.html");
  exit();
} else {
  echo "Error placing order: " . mysqli_error($conn);
}
?>

