<?php
session_start();
include 'db_connect.php';

// Handle Delete Product
if (isset($_GET['delete'])) {
  $product_id = intval($_GET['delete']);
  $delete_sql = "DELETE FROM product WHERE product_id = $product_id";
  if (mysqli_query($conn, $delete_sql)) {
    header("Location: manage-products.php?status=deleted");
    exit();
  } else {
    $error = "Error deleting product: " . mysqli_error($conn);
  }
}

// Handle Edit Fetch
$editing = false;
$edit_product = null;
if (isset($_GET['edit'])) {
  $product_id = intval($_GET['edit']);
  $query = "SELECT * FROM product WHERE product_id = $product_id";
  $result = mysqli_query($conn, $query);
  $edit_product = mysqli_fetch_assoc($result);
  if ($edit_product) {
    $editing = true;
  }
}

// Handle Add Product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $price = mysqli_real_escape_string($conn, $_POST['price']);
  $category = mysqli_real_escape_string($conn, $_POST['category']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);

  $sql = "INSERT INTO product (name, price, category, description, image_url)
          VALUES ('$name', '$price', '$category', '$description', '$image_url')";

  if (mysqli_query($conn, $sql)) {
    header("Location: manage-products.php?status=added");
    exit();
  } else {
    $error = "Error adding product: " . mysqli_error($conn);
  }
}

// Handle Update Product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
  $product_id = intval($_POST['product_id']);
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $price = mysqli_real_escape_string($conn, $_POST['price']);
  $category = mysqli_real_escape_string($conn, $_POST['category']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);

  $update_sql = "UPDATE product 
                 SET name='$name', price='$price', category='$category', description='$description', image_url='$image_url'
                 WHERE product_id = $product_id";

  if (mysqli_query($conn, $update_sql)) {
    header("Location: manage-products.php?status=updated");
    exit();
  } else {
    $error = "Error updating product: " . mysqli_error($conn);
  }
}

// Fetch all products for listing
$query = "SELECT * FROM product";
$products = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Manage Products</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { background: #f0fdf4; margin: 0; }
    .navbar {
      display: flex; justify-content: space-between; align-items: center;
      background-color: rgba(255, 255, 255, 0.95); padding: 20px 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .navbar h1 { color: #27ae60; margin: 0; }
    .nav-links { display: flex; gap: 30px; }
    .nav-links a {
      color: #14532d; text-decoration: none; font-weight: 600; font-size: 1.1rem;
    }
    .container {
      max-width: 1500px; margin: 30px; background: #fff; padding: 20px;
      border-radius: 16px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h1 { text-align: center; color: #14532d; }
    table {
      width: 100%; border-collapse: collapse; margin-top: 20px;
    }
    table th, table td {
      padding: 12px; text-align: center; border-bottom: 1px solid #ddd;
    }
    a.button {
      padding: 6px 14px; background: #27ae60; color: white;
      text-decoration: none; border-radius: 6px; font-weight: bold;
    }
    a.button.red { background: #e74c3c; }
    a.button.blue { background: #2980b9; }
    .form-box {
      max-width: 600px; margin: auto; margin-top: 30px;
      background: #e8f9f1; padding: 20px; border-radius: 16px;
    }
    input, textarea {
      width: 96%; padding: 10px; margin: 10px 0;
      border-radius: 8px; border: 1px solid #ccc;
    }
    button {
      background: #27ae60; color: white; padding: 10px 20px;
      border: none; border-radius: 8px; font-weight: bold;
    }
    .error {
      color: red; text-align: center; margin: 10px 0;
    }
  </style>
</head>
<body>
<div class="navbar">
  <h1><i class="fa-solid fa-seedling"></i>GreenCart</h1>
  <div class="nav-links">
    <a href="admin-dashboard.html"><i class="fa-solid fa-house"></i></a>
  </div>
</div>

<div class="container">
  <h1>Manage Products</h1>

  <!-- Show error if any -->
  <?php if (isset($error)): ?>
    <p class="error"><?php echo $error; ?></p>
  <?php endif; ?>

  <!-- Product Form (Add or Edit based on context) -->
  <div class="form-box">
    <h2><?php echo $editing ? 'Edit Product' : 'Add New Product'; ?></h2>
    <form method="POST">
      <?php if ($editing): ?>
        <input type="hidden" name="product_id" value="<?php echo $edit_product['product_id']; ?>">
      <?php endif; ?>
      <input type="text" name="name" placeholder="Product Name" required value="<?php echo $editing ? $edit_product['name'] : ''; ?>">
      <input type="number" step="0.01" name="price" placeholder="Price" required value="<?php echo $editing ? $edit_product['price'] : ''; ?>">
      <input type="text" name="category" placeholder="Category" required value="<?php echo $editing ? $edit_product['category'] : ''; ?>">
      <textarea name="description" placeholder="Description" required><?php echo $editing ? $edit_product['description'] : ''; ?></textarea>
      <input type="text" name="image_url" placeholder="Image URL" required value="<?php echo $editing ? $edit_product['image_url'] : ''; ?>">
      <button type="submit" name="<?php echo $editing ? 'update' : 'add'; ?>">
        <?php echo $editing ? 'Update Product' : 'Add Product'; ?>
      </button>
    </form>
  </div>

  <!-- Product Table -->
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Price (₹)</th>
      <th>Category</th>
      <th>Actions</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($products)): ?>
      <tr>
        <td><?php echo $row['product_id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['price']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td>
          <a href="manage-products.php?edit=<?php echo $row['product_id']; ?>" class="button blue">Edit</a>
          <a href="manage-products.php?delete=<?php echo $row['product_id']; ?>" class="button red" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<script>
// Show status alerts
const urlParams = new URLSearchParams(window.location.search);
const status = urlParams.get('status');
if (status === 'added') {
  alert("Product added successfully.");
} else if (status === 'updated') {
  alert("Product updated successfully.");
} else if (status === 'deleted') {
  alert("Product deleted successfully.");
}
</script>
</body>
</html>
