<?php
session_start();
require 'includes/db.php';

// Only superadmin can edit admins
if(!isset($_SESSION['admin_id']) || $_SESSION['admin_id'] != 1){
    header("Location: admin_dashboard.php");
    exit();
}

// Check ID
if(!isset($_GET['id'])){
    header("Location: admin_dashboard.php");
    exit();
}

$id = $_GET['id'];

// Fetch admin info
$stmt = $conn->prepare("SELECT username FROM admins WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows == 0){
    header("Location: admin_dashboard.php");
    exit();
}
$admin = $result->fetch_assoc();

// Handle form submission
if(isset($_POST['update_password'])){
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
    $stmt->bind_param("si", $new_password, $id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Admin</title>
</head>
<body>
<h2>Edit Admin: <?php echo $admin['username']; ?></h2>
<form method="POST" action="">
    New Password: <input type="password" name="new_password" required>
    <button type="submit" name="update_password">Update Password</button>
</form>
<a href="admin_dashboard.php">Back to Dashboard</a>
</body>
</html>
