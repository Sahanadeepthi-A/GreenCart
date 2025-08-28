<?php
session_start();
include 'db_connect.php';

// --- Handle Stock Update Logic ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
  $product_id = intval($_POST['product_id']);
  $new_stock = intval($_POST['new_stock']);

  // Update the stock for selected product
  $sql = "UPDATE product SET stock = $new_stock WHERE product_id = $product_id";

  if (mysqli_query($conn, $sql)) {
    // Redirect with success status to trigger alert
    header("Location: inventory.php?status=updated");
    exit();
  } else {
    $error = "Error updating stock: " . mysqli_error($conn);
  }
}

// --- Fetch All Products to Display ---
$query = "SELECT * FROM product";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Manage Inventory</title>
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
    a.button {
      padding: 6px 14px;
      background: #27ae60;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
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
    input[type="number"] {
      padding: 5px;
      border-radius: 6px;
      width: 80px;
    }
    .error {
      text-align: center;
      color: red;
      font-weight: bold;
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
  <h1>Manage Inventory</h1>

  <?php if (isset($error)): ?>
    <div class="error"><?php echo $error; ?></div>
  <?php endif; ?>

  <table>
    <tr>
      <th>Product ID</th>
      <th>Product</th>
      <th>Image</th>
      <th>Category</th>
      <th>Current Stock</th>
      <th>Update Stock</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?php echo $row['product_id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td>
          <img src="<?php echo $row['image_url']; ?>" alt="" 
               style="width:100px; height:60px; object-fit:cover; border-radius:8px;">
        </td>
        <td><?php echo $row['category']; ?></td>
        <td><?php echo $row['stock']; ?></td>
        <td>
          <!-- Inline stock update form -->
          <form method="POST">
            <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
            <input type="number" name="new_stock" min="0" value="<?php echo $row['stock']; ?>" required>
            <button type="submit">Update</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<!-- Success Alert -->
<script>
  const urlParams = new URLSearchParams(window.location.search);
  const status = urlParams.get('status');

  if (status === 'updated') {
    alert("Stock updated successfully.");
  }
</script>

</body>
</html>
