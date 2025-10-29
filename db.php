<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$database = "product_db"; // name of your MySQL database

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>