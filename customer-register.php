<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $phone = mysqli_real_escape_string($conn, $_POST['phone']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);
  $password = mysqli_real_escape_string($conn, $_POST['password']);

  $sql = "INSERT INTO customer (name, email, phone_number, address, password)
          VALUES ('$name', '$email', '$phone', '$address', '$password')";

 if (mysqli_query($conn, $sql)) {
  header("Location: login-register.html?show=customerLogin&registered=success");
  exit();
} else {
  echo " Error: " . mysqli_error($conn);
}

}
?>         

