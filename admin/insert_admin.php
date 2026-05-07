<?php
// run once to add admin user (you can delete this file later)
include '../db.php';

$username = "favour";
$password = password_hash("admin123", PASSWORD_DEFAULT); // hashed password

$sql = "INSERT INTO admin_users (username, password) VALUES ('$username', '$password')";
$conn->query($sql);

echo "Admin user created!";
 


 
?>