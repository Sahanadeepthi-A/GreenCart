<?php
include 'db_connect.php';
session_start();

// --- Access control: Redirect if not admin ---
if (!isset($_SESSION['admin_id'])) {
  header("Location: login-register.html");
  exit();
}

// --- Handle form submission to update payment ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $payment_id = mysqli_real_escape_string($conn, $_POST['payment_id']);
  $method = mysqli_real_escape_string($conn, $_POST['payment_method']);
  $status = mysqli_real_escape_string($conn, $_POST['payment_status']);

  $sql = "UPDATE payment 
          SET payment_method = '$method', payment_status = '$status' 
          WHERE payment_id = '$payment_id'";

  if (mysqli_query($conn, $sql)) {
    // Redirect back with success flag
    header("Location: manage-payments.php?success=1");
    exit();
  } else {
    $error = "Error updating payment: " . mysqli_error($conn);
  }
}

// --- Fetch all payment records with customer ID ---
$query = "SELECT p.*, o.customer_id 
          FROM payment p 
          JOIN orders o ON p.order_id = o.order_id 
          ORDER BY payment_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Payments - GreenCart Admin</title>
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

    th, td {
      padding: 12px;
      border-bottom: 1px solid #ccc;
      text-align: center;
    }

    select, button {
      padding: 6px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      background: #27ae60;
      color: white;
      border: none;
      font-weight: bold;
      cursor: pointer;
    }

    .success-msg {
      text-align: center;
      color: green;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .error-msg {
      text-align: center;
      color: red;
      font-weight: bold;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<!-- Navigation Bar -->
<div class="navbar">
  <h1><i class="fa-solid fa-seedling"></i> GreenCart</h1>
  <div class="nav-links">
    <a href="admin-dashboard.html"><i class="fa-solid fa-house"></i></a>
  </div>
</div>

<!-- Main Container -->
<div class="container">
  <h1>Manage Payments</h1>

  <!-- Show success or error messages -->
  <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div class="success-msg">Payment updated successfully!</div>
  <?php elseif (isset($error)): ?>
    <div class="error-msg"><?php echo $error; ?></div>
  <?php endif; ?>

  <table>
    <tr>
      <th>Payment ID</th>
      <th>Order ID</th>
      <th>Customer ID</th>
      <th>Amount</th>
      <th>Method</th>
      <th>Status</th>
      <th>Update</th>
    </tr>

    <!-- Display each payment row with form -->
    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
      <tr>
        <form method="POST">
          <input type="hidden" name="payment_id" value="<?= $row['payment_id'] ?>">
          <td><?= $row['payment_id'] ?></td>
          <td><?= $row['order_id'] ?></td>
          <td><?= $row['customer_id'] ?></td>
          <td>₹<?= $row['amount'] ?></td>
          <td>
            <select name="payment_method">
              <option value="Cash on Delivery" <?= $row['payment_method'] == 'Cash on Delivery' ? 'selected' : '' ?>>Cash on Delivery</option>
              <option value="Pay on Pickup" <?= $row['payment_method'] == 'Pay on Pickup' ? 'selected' : '' ?>>Pay on Pickup</option>
            </select>
          </td>
          <td>
            <select name="payment_status">
              <option value="Pending" <?= $row['payment_status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
              <option value="Paid" <?= $row['payment_status'] == 'Paid' ? 'selected' : '' ?>>Paid</option>
              <option value="Failed" <?= $row['payment_status'] == 'Failed' ? 'selected' : '' ?>>Failed</option>
            </select>
          </td>
          <td><button type="submit">Update</button></td>
        </form>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>
