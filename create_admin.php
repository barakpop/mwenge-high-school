<?php
require 'includes/db.php';

$username = "admin";
$password = password_hash("password123", PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();

echo "Admin created successfully";
?>
