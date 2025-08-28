<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['customer_id'])) {
  header("Location: login-register.html");
  exit();
}

$customer_id = $_SESSION['customer_id'];

// Fetch cart items with quantity from DB
$query = "SELECT p.*, c.quantity 
          FROM cart c 
          JOIN product p ON c.product_id = p.product_id 
          WHERE c.customer_id = $customer_id";
$result = mysqli_query($conn, $query);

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
  <title>Checkout - GreenCart</title>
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
    
    .container {
      max-width: 800px;
      margin:50px auto;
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
    th, td {
      padding: 12px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }
    img {
      width: 80px;
      height: 80px;
      border-radius: 8px;
    }
    input[type=number], select, textarea {
      width: 80%;
      padding: 10px;
      margin: 10px;
      border-radius: 8px;
    }
    button {
      padding: 12px 24px;
      background: #27ae60;
      color: white;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      margin-top: 20px;
    }
    .total {
      font-weight: bold;
      font-size: 1.2rem;
      margin-top: 20px;
      text-align: right;
    }
  </style>
</head>
<body>
<div class="navbar">
  <h1><i class="fa-solid fa-seedling"></i>GreenCart</h1>
  <div class="nav-links">
      <a href="customer-dashboard.html"><i class="fa-solid fa-house"></i></a>
      <a href="products.php">Shop</a>
      <a href="cart.php" class="cart-icon"><i class="fas fa-shopping-cart"></i></a>
    <a href="customer-profile.html"><i class="fa-regular fa-user"></i></a>
  </div>
    </div>
<div class="container">
  <h1>Checkout</h1>

  <?php if (empty($products)): ?>
    <p>Your cart is empty. <a href="products.php">Browse Products</a></p>
  <?php else: ?>
    <form action="place-order.php" method="POST" id="checkoutForm">
      <table>
        <tr>
          <th>Image</th>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
        </tr>
        <?php foreach ($products as $p): ?>
          <?php
            $qty = $p['quantity'];
            $subtotal = $p['price'] * $qty;
          ?>
          <tr data-price="<?php echo $p['price']; ?>">
            <td><img src="<?php echo $p['image_url']; ?>" alt="<?php echo $p['name']; ?>"></td>
            <td><?php echo $p['name']; ?></td>
            <td>₹<?php echo $p['price']; ?></td>
            <td>
              <input type="number" name="quantity[<?php echo $p['product_id']; ?>]" 
                     value="<?php echo $qty; ?>" min="1">
            </td>
            <td class="subtotal">₹<?php echo $subtotal; ?></td>
          </tr>
        <?php endforeach; ?>
      </table>

      <div class="total">Total: ₹<span id="grandTotal">0</span></div>

      <h3>Shipping Address:</h3>
      <textarea name="address" placeholder="Enter Shipping Address (Leave blank if Store Pickup)"></textarea>

      <h3>Delivery Method:</h3>
      <select name="delivery_method" required>
        <option value="">-- Select Delivery Method --</option>
        <option value="Home Delivery">Home Delivery</option>
        <option value="Store Pickup">Store Pickup</option>
      </select>

      <h3>Payment Method:</h3>
      <select name="payment_method" id="payment_method" required style="padding:8px; border-radius:6px; margin-top:5px;">
        <option value="">-- Select Payment Method --</option>
        <option value="Cash on Delivery">Cash on Delivery</option>
        <option value="Pay on Pickup">Pay on Pickup</option>
      </select>

      <br><br>
      <button type="submit">Place Order</button>
    </form>
  <?php endif; ?>
</div>

<script>
function updateTotals() {
  const rows = document.querySelectorAll('tr[data-price]');
  let grandTotal = 0;
  rows.forEach(row => {
    const price = parseFloat(row.getAttribute('data-price'));
    const qty = parseInt(row.querySelector('input[type=number]').value);
    const subtotal = price * qty;
    row.querySelector('.subtotal').textContent = '₹' + subtotal;
    grandTotal += subtotal;
  });
  document.getElementById('grandTotal').textContent = grandTotal;
}

updateTotals();
document.querySelectorAll('input[type=number]').forEach(input => {
  input.addEventListener('input', updateTotals);
});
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

