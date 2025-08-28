<?php
$servername = "localhost";     // Hostname of the MySQL server 
$username = "root";            // MySQL username (default is 'root' for XAMPP/WAMP)
$password = "";                // MySQL password (empty by default for local setup)
$database = "greencart_db";    // Name of the database to connect to

// Create connection to MySQL database using mysqli
$conn = mysqli_connect($servername, $username, $password, $database);

// Check if the connection was successful
if (!$conn) {
  // If connection failed, display an error message and stop the script
  die("Connection failed: " . mysqli_connect_error());
}
?>
