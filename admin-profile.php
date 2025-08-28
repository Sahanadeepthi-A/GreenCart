
<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

$query = "SELECT * FROM admin WHERE admin_id = '$admin_id'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $admin = mysqli_fetch_assoc($result);
} else {
    // fallback values
    $admin = ['user_name' => 'Unknown', 'email' => 'Unknown'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Profile - GreenCart</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
  background: url('background.jpeg') no-repeat center/cover;
  background-attachment: fixed;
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
  text-align: center;
  gap: 30px;
}

.nav-links a {
  color: #14532d;
  text-decoration: none;
  font-weight: 600;
}


.profile-container {
  background: #ffffffee;
  padding: 40px;
  border-radius: 20px;
  text-align: center;
  width: 90%;
  max-width: 600px;
  margin: 40px auto;
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.profile-container h1 {
  font-size: 2.2rem;
  color: #14532d;
  margin-bottom: 25px;
}

.profile-details {
  text-align: center;
  margin-bottom: 30px;
  font-size: 1.2rem;
  color: #14532d;
}

.profile-details strong {
  color: #14532d;
}
  a {
  display: inline-block;
  margin-top: 20px;
  color: white;
  padding: 12px 24px;
  text-decoration: none;
  border-radius: 10px;
  font-weight: bold;
}   
</style>
</head>
<body>
<div class="navbar">
  <h1><i class="fa-solid fa-seedling"></i>GreenCart</h1>
  <div class="nav-links">
      <a href="logout.php">Logout</a>
  </div>
</div>
<div class="profile-container">
  <h1>👤 Admin Profile</h1>

  <div class="profile-details">
    <p><strong>Username:</strong> <?php echo htmlspecialchars($admin['user_name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></p>
  </div>

  <a href="admin-dashboard.html" style="background-color:#27ae60;" class="button"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

</body>
</html>
