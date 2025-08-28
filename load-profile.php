<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

// If not logged in, block
if (!isset($_SESSION['customer_id'])) {
  echo json_encode(['error' => 'not_logged_in']);
  exit();
}

$customer_id = $_SESSION['customer_id'];
$query = "SELECT * FROM customer WHERE customer_id = '$customer_id'";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
  echo json_encode($row);
} else {
  echo json_encode(['error' => 'not_found']);
}
?>
