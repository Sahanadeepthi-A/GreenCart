<?php
session_start();
include 'db_connect.php';

// Handle status & delivery date update if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id'])) {
  $order_id = intval($_POST['order_id']);
  $status_id = intval($_POST['status_id']);
  $delivery_date = mysqli_real_escape_string($conn, $_POST['delivery_date']);

  // Update order status and delivery date in the orders table
  $update_sql = "UPDATE orders 
                 SET order_status_id = $status_id, delivery_date = '$delivery_date' 
                 WHERE order_id = $order_id";

  if (mysqli_query($conn, $update_sql)) {
    header("Location: manage-orders.php?status=updated");
    exit();
  } else {
    $error = "Error updating status and delivery date: " . mysqli_error($conn);
  }
}

// Fetch all orders with customer name and status
$query = "SELECT o.*, c.name AS customer_name, os.status_name 
          FROM orders o
          JOIN customer c ON o.customer_id = c.customer_id
          JOIN order_status os ON o.order_status_id = os.order_status_id
          ORDER BY o.order_date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Manage Orders</title>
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
      margin: 30px;
      background: #fff;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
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
    select, input[type="date"] {
      padding: 6px;
      border-radius: 6px;
    }
    button {
      padding: 6px 14px;
      background: #27ae60;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }
    form.inline {
      display: flex;
      flex-direction: column;
      gap: 8px;
      align-items: center;
    }
    .error {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <h1><i class="fa-solid fa-seedling"></i> GreenCart</h1>
  <div class="nav-links">
    <a href="admin-dashboard.html"><i class="fa-solid fa-house"></i></a>
  </div>
</div>

<!-- Main Content -->
<div class="container">
  <h1>Manage Orders</h1>

  <?php if (isset($error)): ?>
    <p class="error"><?php echo $error; ?></p>
  <?php endif; ?>

  <table>
    <tr>
      <th>Order ID</th>
      <th>Customer</th>
      <th>Products</th>
      <th>Total</th>
      <th>Delivery</th>
      <th>Address</th>
      <th>Status</th>
      <th>Delivery Date</th>
      <th>Update</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?php echo $row['order_id']; ?></td>
        <td><?php echo $row['customer_name']; ?></td>
        <td><?php echo $row['product_details']; ?></td>
        <td>₹<?php echo $row['total_amount']; ?></td>
        <td><?php echo $row['delivery_method']; ?></td>
        <td><?php echo $row['shipping_address']; ?></td>
        <td><?php echo $row['status_name']; ?></td>
        <td>
          <?php echo $row['delivery_date'] ? date('d-M-Y', strtotime($row['delivery_date'])) : 'Not Set'; ?>
        </td>
        <td>
          <!-- Inline update form for status and delivery date -->
          <form class="inline" method="POST" onsubmit="return confirmUpdate();">
            <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">

            <!-- Dropdown for order status -->
            <select name="status_id">
              <option value="1" <?php if ($row['order_status_id'] == 1) echo 'selected'; ?>>Pending</option>
              <option value="2" <?php if ($row['order_status_id'] == 2) echo 'selected'; ?>>Processing</option>
              <option value="3" <?php if ($row['order_status_id'] == 3) echo 'selected'; ?>>Shipped</option>
              <option value="4" <?php if ($row['order_status_id'] == 4) echo 'selected'; ?>>Delivered</option>
              <option value="5" <?php if ($row['order_status_id'] == 5) echo 'selected'; ?>>Cancelled</option>
            </select>

            <!-- Date picker for delivery date -->
            <input type="date" name="delivery_date" value="<?php echo $row['delivery_date']; ?>" required>

            <!-- Submit button -->
            <button type="submit">Update</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<script>
// Confirmation before updating
function confirmUpdate() {
  return confirm("Are you sure you want to update the order status and delivery date?");
}

// Alert on success
const urlParams = new URLSearchParams(window.location.search);
const status = urlParams.get('status');

if (status === 'updated') {
  alert("Order status and delivery date updated successfully.");
}
</script>

</body>
</html>
