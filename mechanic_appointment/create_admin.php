<?php
// Run this ONCE to insert admin user
$hash = password_hash("admin123", PASSWORD_DEFAULT);
$conn = new mysqli("localhost", "root", "", "autocare_db");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO admins (username, password) VALUES ('admin', '$hash')";

if ($conn->query($sql) === TRUE) {
  echo "Admin user created successfully.";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>
