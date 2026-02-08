<?php
session_start();
require 'includes/db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_POST['accept']) || isset($_POST['decline'])){
    $id = intval($_POST['id']);
    $status = isset($_POST['accept']) ? "Accepted" : "Declined";

    $stmt = $conn->prepare("UPDATE admissions SET status=? WHERE id=?");
    $stmt->bind_param("si",$status,$id);
    if($stmt->execute()){
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Error updating status: ".$stmt->error;
    }
}else{
    header("Location: admin_dashboard.php");
    exit();
}
?>
