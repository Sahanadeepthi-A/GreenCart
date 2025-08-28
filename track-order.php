<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['customer_id'])) {
  header("Location: login-register.html");
  exit();
}

if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
  header("Location: my-orders.php");
  exit();
}

$order_id = intval($_GET['order_id']);
$customer_id = $_SESSION['customer_id'];

// Fetch order info including delivery date and status
$query = "SELECT o.*, s.status_name,
                 (SELECT payment_method FROM payment WHERE order_id = o.order_id LIMIT 1) AS payment_method
          FROM orders o
          JOIN order_status s ON o.order_status_id = s.order_status_id
          WHERE o.order_id = '$order_id' AND o.customer_id = '$customer_id'";

$result = mysqli_query($conn, $query);

if (!$result) {
  die("SQL Error: " . mysqli_error($conn));
}

$order = mysqli_fetch_assoc($result);

if (!$order) {
  die("Invalid order or unauthorized access.");
}
$product_details = $order['product_details'];

// (e.g., "PlantA x2 (₹100), SeedB x1 (₹50)")
$products_array = explode(',', $product_details);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Track Order - GreenCart</title>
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
        max-width: 800px;
        margin: 50px 200px 50px 200px; 
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }    h1 {
        text-align: center;
        color: #14532d;
    }
    p {
        font-size: 1.1rem;
        margin: 10px 0; 
    }
    a.button { 
        display: inline-block;
        margin-top: 20px;
        background: #27ae60;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
    }
    ul {
        list-style: none;
        padding-left: 0;
    }
    li { 
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }
    li img { 
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px; 
        margin-right: 15px;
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
  <h1>Order Details</h1>

  <p><strong>Order ID:</strong> <?php echo $order['order_id']; ?></p>
  <p><strong>Order Date:</strong> <?php echo date('d-M-Y H:i', strtotime($order['order_date'])); ?></p>
  <p><strong>Delivery Date:</strong> <?php echo !empty($order['delivery_date']) ? date('d-M-Y', strtotime($order['delivery_date'])) : 'Not Set'; ?></p>
  <p><strong>Delivery Method:</strong> <?php echo $order['delivery_method']; ?></p>
  <p><strong>Shipping Address:</strong> <?php echo $order['shipping_address'] ?: 'N/A'; ?></p>

  <p><strong>Products Ordered:</strong></p>
  <ul>
    <?php
    foreach ($products_array as $prod) {
      $prod = trim($prod);
      // Extract product name and quantity using regex
      if (preg_match('/^(.*?) x(\d+)/', $prod, $matches)) {
        $product_name = $matches[1];
        $quantity = $matches[2];
        
        // Fetch image URL for this product name from database
        $safe_name = mysqli_real_escape_string($conn, $product_name);
        $img_query = "SELECT image_url FROM product WHERE name = '$safe_name' LIMIT 1";
        $img_result = mysqli_query($conn, $img_query);
        $img_row = mysqli_fetch_assoc($img_result);
        $image_url = $img_row ? $img_row['image_url'] : 'https://via.placeholder.com/60';

        echo '<li><img src="' . htmlspecialchars($image_url) . '" alt="' . htmlspecialchars($product_name) . '">';
        echo htmlspecialchars($product_name) . ' (Qty: ' . $quantity . ')</li>';
      } else {
        // fallback if pattern not matched
        echo '<li>' . htmlspecialchars($prod) . '</li>';
      }
    }
    ?>
  </ul>

  <p><strong>Total Amount:</strong> ₹<?php echo $order['total_amount']; ?></p>
  <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>
  <p><strong>Order Status:</strong> <?php echo $order['status_name']; ?></p>

  <a href="my-orders.php" class="button">Back to My Orders</a>
</div>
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
</body>
</html>
