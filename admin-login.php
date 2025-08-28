<?php 
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connect.php'; // Connect to the database

// Check if form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // Sanitize and fetch input values
  $admin_id = mysqli_real_escape_string($conn, $_POST['admin_id']);
  $user_name = mysqli_real_escape_string($conn, $_POST['user_name']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $password = mysqli_real_escape_string($conn, $_POST['password']);

  // Check if a matching admin exists in the database
  $sql = "SELECT * FROM admin 
          WHERE admin_id = '$admin_id' 
          AND user_name = '$user_name' 
          AND email = '$email' 
          AND password = '$password'";
          
  $result = mysqli_query($conn, $sql);

  // If one matching admin is found
  if (mysqli_num_rows($result) == 1) {
    $admin = mysqli_fetch_assoc($result);

    // Store admin info in session
    $_SESSION['admin_id'] = $admin['admin_id'];
    $_SESSION['user_name'] = $admin['user_name'];

    // Redirect to admin dashboard with success message
    header("Location: admin-dashboard.html?login=success");
    exit();
  } else {
    // If credentials are invalid
    echo "Admin not found. Please check ID, Username, Email and Password. <a href='login-register.html'>Try again</a>";
  }
}
?>



