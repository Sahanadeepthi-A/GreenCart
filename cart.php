<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['customer_id'])) {
  header("Location: login-register.html");
  exit();
}

$customer_id = $_SESSION['customer_id'];

// Fetch all cart items for this customer, joining with product details
$query = "SELECT p.*, c.quantity 
          FROM cart c 
          JOIN product p ON c.product_id = p.product_id 
          WHERE c.customer_id = $customer_id";

$result = mysqli_query($conn, $query);

// Store products into an array
$products = [];
if ($result && mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Your Cart - GreenCart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
      background: #f0fdf4;
      text-align: center;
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
    .cart-item {
      background: #fff;
      padding: 20px;
      margin: 20px auto;
      max-width: 600px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .cart-item img {
      height: 70px;
      border-radius: 8px;
    }
    .cart-item input[type="number"] {
      width: 60px;
      padding: 5px;
    }
    .subtotal {
      font-weight: bold;
      color: #14532d;
    }
    .back-link {
      display: inline-block;
      margin-top: 0px;
      background: #27ae60;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
    }
    .total {
      font-size: 1.2rem;
      margin-top: 20px;
      font-weight: bold;
      color: #27ae60;
    }
  </style>
</head>
<body>
    <div class="navbar">
  <h1><i class="fa-solid fa-seedling"></i>GreenCart</h1>
  <div class="nav-links">
      <a href="customer-dashboard.html"><i class="fa-solid fa-house"></i></a>
      <a href="products.php">Shop</a>
      <a href="my-orders.php">My Orders</a>
    <a href="customer-profile.html"><i class="fa-regular fa-user"></i></a>
    <a href="logout.php">Logout</a>
  </div>
    </div>
    <!-- Cart Heading -->
<h1>Your Shopping Cart</h1>

<!-- If cart is empty -->
<?php if (empty($products)): ?>
  <p>Your cart is empty. <a href="products.php" class="back-link">Browse Products</a></p>
<?php else: ?>

  <!-- Display cart items -->
  <?php $grandTotal = 0; ?>
  <div id="cartItems">
    <?php foreach ($products as $product): ?>
      <?php 
        $subtotal = $product['price'] * $product['quantity'];
        $grandTotal += $subtotal;
      ?>
      <!-- Cart item -->
      <div class="cart-item" data-product-id="<?= $product['product_id'] ?>" data-price="<?= $product['price'] ?>">
        <img src="<?= $product['image_url'] ?>" alt="<?= $product['name'] ?>"><br>
        <h3><?= $product['name'] ?></h3>
        <p>Price: ₹<?= $product['price'] ?></p>

        <!-- Quantity input -->
        <label>Qty:
          <input type="number" value="<?= $product['quantity'] ?>" min="1" onchange="updateQty(this)">
        </label>

        <!-- Subtotal display -->
        <p class="subtotal">Subtotal: ₹<?= $subtotal ?></p>

        <!-- Remove from cart -->
        <a href="remove-from-cart.php?id=<?= $product['product_id'] ?>" class="back-link" style="background: #e74c3c;">Remove</a>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Grand Total and Actions -->
  <div class="total">Total: ₹<span id="grandTotal"><?= $grandTotal ?></span></div>
  <a href="products.php" style="margin-bottom:100px;" class="back-link">Continue Shopping</a>
  <a href="checkout.php" style="margin-bottom:100px;" class="back-link">Checkout</a>
<?php endif; ?>
  
<script>
function updateQty(input) {
  const item = input.closest('.cart-item');
  const productId = item.getAttribute('data-product-id');
  const price = parseFloat(item.getAttribute('data-price'));
  const qty = parseInt(input.value);

  // Update subtotal
  const subtotal = price * qty;
  item.querySelector('.subtotal').textContent = 'Subtotal: ₹' + subtotal;

  fetch('update-cart-quantity.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `product_id=${productId}&quantity=${qty}`
  }).then(res => res.text()).then(() => {
    updateGrandTotal();
  });
}
//  total cart value after quantity change
function updateGrandTotal() {
  let total = 0;
  document.querySelectorAll('.cart-item').forEach(item => {
    const price = parseFloat(item.getAttribute('data-price'));
    const qty = parseInt(item.querySelector('input').value);
    total += price * qty;
  });
  document.getElementById('grandTotal').textContent = total;
}
</script>
<footer style="
  position:fixed;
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

