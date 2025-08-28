<?php
session_start();
include 'db_connect.php';

$search = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM product WHERE name LIKE '%$search%'";
} else {
    $query = "SELECT * FROM product";
}
$result = mysqli_query($conn, $query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GreenCart - Shop Products</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  body {
    background: url('background.jpeg') no-repeat center/cover;
    margin: 0;
    color: #2c3e50;
  }
  header {
    background-color: rgba(255, 255, 255, 0.95);
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  header h1 {
      color: #27ae60;
  }
  nav a {
    margin: 0 1rem;
    text-decoration: none;
    color: #2c3e50;
    font-weight: 600;
  }
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 20px;
  padding: 30px;
  max-width: 1200px;
  margin: 0 auto;
}


.product-card {
  background: #ffffffdd;
  padding: 15px;
  border-radius: 16px;
  text-align: center;
  box-shadow: 0 6px 12px rgba(0,0,0,0.1);
  transition: transform 0.2s ease;
  /* No width: 100% or display: block allowed here */
}

  .product-card:hover {
    transform: translateY(-5px);
  }
  .product-card img {
  width: 100%;
  height:60%;
  object-fit: cover;
  border-radius: 12px;
  display: block;
}
  .product-card h3 {
    margin: 10px 0 5px;
    color: #14532d;
  }
  .product-card p {
    font-size: 1.1rem;
    color: #27ae60;
    font-weight: bold;
  }
  .product-card a {
    display: inline-block;
    margin-top: 10px;
    background: #27ae60;
    color: white;
    padding: 8px 16px;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
  }
</style>
</head>
<body>

<header>
  <h1><i class="fa-solid fa-seedling"></i>GreenCart</h1>
  <form method="GET" action="" style="flex-grow: 1; display: flex; justify-content: center;">
    <input type="text" name="search" placeholder="Search products..." 
           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" 
           style="padding: 8px 12px; width: 40%; border-radius: 8px; border: 1px solid #ccc; font-size: 1rem;">
    <button type="submit" style="margin-left: 10px; background: #27ae60; color: white; padding: 8px 16px; border: none; border-radius: 8px; font-weight: bold;">
      <i class="fa fa-search"></i>
    </button>
  </form>
  <nav>
    <a href="customer-dashboard.html"><i class="fa-solid fa-house"></i></a>
    <a href="customer-profile.html"><i class="fa-regular fa-user"></i></a>
    <a href="cart.php" class="cart-icon"><i class="fas fa-shopping-cart"></i></a>
  </nav>
</header>


<div class="products-grid">
  <?php if (mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <div class="product-card">
        <img src="<?php echo $row['image_url']; ?>" alt="<?php echo $row['name']; ?>">
        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>
        <a href="product-details.php?id=<?php echo $row['product_id']; ?>">View Details</a>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="grid-column: 1 / -1; text-align: center;">No products found.</p>
  <?php endif; ?>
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