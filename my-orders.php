<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['customer_id'])) {
  header("Location: login-register.html");
  exit();
}

$customer_id = $_SESSION['customer_id'];

$query = "SELECT * FROM Orders WHERE customer_id = $customer_id ORDER BY order_date DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Orders - GreenCart</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
        background: #f0fdf4;
        margin:0;
    }
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: rgba(255, 255, 255, 0.95);
      padding: 20px 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .navbar h1 {
      color: #27ae60;
      margin: 0;
    }
    .nav-links {
      display: flex;
      gap: 30px;
    }
    .nav-links a {
      color: #14532d;
      text-decoration: none;
      font-weight: 600;
    }
    .container {
        max-width: 1500px;
        margin: 30px 30px 30px 30px; 
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h1 { 
        text-align: center;
        color: #14532d;
    }
    table {
        width: 100%; 
        border-collapse: collapse;
        margin-top: 20px; 
    }
    table th, table td { 
        padding: 12px;
        text-align: center; 
        border-bottom: 1px solid #ddd;
    }
    a.button {
        padding: 6px 14px;
        background: #27ae60; 
        color: white; 
        text-decoration: none; 
        border-radius: 6px; 
        font-weight: bold;
    }
  </style>
</head>
<body>
<div class="navbar">
  <h1><i class="fa-solid fa-seedling"></i>GreenCart</h1>
  <div class="nav-links">
      <a href="customer-dashboard.html"><i class="fa-solid fa-house"></i></a>
    <a href="customer-profile.html"><i class="fa-regular fa-user"></i></a>
  </div>
</div>
<div class="container">
  <h1>My Orders</h1>

  <?php if (mysqli_num_rows($result) == 0): ?>
    <p>You have no orders yet.</p>
  <?php else: ?>
    <table>
      <tr>
        <th>Order ID</th>
        <th>Products</th>
        <th>Total Amount</th>
        <th>Date</th>
        <th>Action</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo $row['order_id']; ?></td>
          <td><?php echo $row['product_details']; ?></td>
          <td>₹<?php echo $row['total_amount']; ?></td>
          <td><?php echo date('d-M-Y', strtotime($row['order_date'])); ?></td>
          <td><a class="button" href="track-order.php?order_id=<?php echo $row['order_id']; ?>">Track Order</a></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php endif; ?>
<footer style="
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  background-color: #14532d;
  color: white;
  text-align: center;
  padding: 12px 0;
  box-shadow: 0 -2px 5px rgba(0,0,0,0.15);
  z-index: 1000;
">
  &copy; 2025 GreenCart. All rights reserved.
</footer>
</div>
</body>
</html>

