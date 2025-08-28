<?php
session_start();
include 'db_connect.php';

if (!isset($_GET['id'])) {
  header("Location: products.php");
  exit();
}

// Get the product ID from the URL
$product_id = $_GET['id'];

// Fetch product details from the database based on the given ID
$query = "SELECT * FROM product WHERE product_id = $product_id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

// If product not found, show error message
if (!$product) {
  echo "<h2>Product not found</h2>";
  exit();
}
?>
html
Copy
Edit
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $product['name']; ?> - GreenCart</title>

  <!-- Include Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  
  <style>
    body {
      background: url('background.jpeg') no-repeat center/cover;
      margin: 0;
      color: #2c3e50;
    }

    /* Header styling */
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

    /* Product detail box */
    .details-container {
      max-width: 500px;
      margin: 30px auto;
      background: #ffffffdd;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    /* Product image */
    .details-container img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 20px;
    }

    /* Product name */
    h2 {
      color: #14532d;
    }

    /* Price styling */
    p.price {
      font-size: 1.5rem;
      color: #27ae60;
      font-weight: bold;
    }

    /* Add to cart button */
    button {
      margin-top: 20px;
      background-color: #27ae60;
      color: white;
      padding: 12px 24px;
      border: none;
      font-weight: bold;
      border-radius: 10px;
      cursor: pointer;
      font-size: 1rem;
    }
  </style>
</head>
<body>

<header>
  <h1><i class="fa-solid fa-seedling"></i>GreenCart</h1>
  <nav>
    <a href="customer-dashboard.html"><i class="fa-solid fa-house"></i></a>
    <a href="products.php">Shop</a>
    <a href="cart.php"><i class="fas fa-shopping-cart"></i></a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<!-- Product information card -->
<div class="details-container">
  <!-- Product Image -->
  <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>">

  <!-- Product details -->
  <h2><?php echo $product['name']; ?></h2>
  <p class="price">₹<?php echo $product['price']; ?></p>
  <p><strong>Category:</strong> <?php echo $product['category']; ?></p>
  <p><strong>Description:</strong> <?php echo $product['description']; ?></p>
  <p><strong>Care Tips:</strong> <?php echo $product['care_tips']; ?></p>

  <!-- Add to cart button -->
  <br>
  <a href="add-to-cart.php?id=<?php echo $product['product_id']; ?>">
    <button>Add to Cart</button>
  </a>
</div>

<!-- Fixed footer -->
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