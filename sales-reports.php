<?php
session_start();
include 'db_connect.php';

// Total Orders
$order_result = mysqli_query($conn, "SELECT COUNT(*) AS total_orders FROM orders");
$order_row = mysqli_fetch_assoc($order_result);
$total_orders = $order_row['total_orders'];

// Total Revenue
$revenue_result = mysqli_query($conn, "SELECT SUM(total_amount) AS total_revenue FROM orders");
$revenue_row = mysqli_fetch_assoc($revenue_result);
$total_revenue = $revenue_row['total_revenue'];
if ($total_revenue === NULL) $total_revenue = 0;

// Total Customers
$customer_result = mysqli_query($conn, "SELECT COUNT(*) AS total_customers FROM customer");
$customer_row = mysqli_fetch_assoc($customer_result);
$total_customers = $customer_row['total_customers'];

// Total Products
$product_result = mysqli_query($conn, "SELECT COUNT(*) AS total_products FROM product");
$product_row = mysqli_fetch_assoc($product_result);
$total_products = $product_row['total_products'];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin - Sales Reports</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
     body {
      background: #f0fdf4;
      margin: 0;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: rgba(255, 255, 255, 0.95);
      padding: 20px 30px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar h1 {
      color: #27ae60;
      margin: 0;
      font-size: 1.8rem;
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
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    h1 {
        text-align: center;
        color: #14532d; 
    }
    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px; margin-top: 30px; }
    .card {
        background: #e0f7ec;
        padding: 20px;
        border-radius: 16px; 
        text-align: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .card h2 {
        color: #14532d;
        margin-bottom: 10px;
    }
    .card p { 
        font-size: 1.6rem; 
        font-weight: bold;
        color: #27ae60;
    }
  </style>
</head>
<body>
<div class="navbar">
  <h1><i class="fa-solid fa-seedling"></i> GreenCart</h1>
  <div class="nav-links">
    <a href="admin-dashboard.html"><i class="fa-solid fa-house"></i></a>
  </div>
</div>
<div class="container">
  <h1>Sales Reports</h1>

  <div class="card-grid">
    <div class="card">
      <h2>Total Orders</h2>
      <p><?php echo $total_orders; ?></p>
    </div>
    <div class="card">
      <h2>Total Revenue</h2>
      <p>₹<?php echo number_format($total_revenue, 2); ?></p>
    </div>
    <div class="card">
      <h2>Total Customers</h2>
      <p><?php echo $total_customers; ?></p>
    </div>
    <div class="card">
      <h2>Total Products</h2>
      <p><?php echo $total_products; ?></p>
    </div>
  </div>

</div>
</body>
</html>


