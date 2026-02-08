<?php
session_start();
require 'includes/db.php';

// Handle form submission
if(isset($_POST['submit_admission'])){

    // Directories
    $studentPhotoDir = "uploads/student_photo/";
    $studentSignDir = "uploads/student_signature/";
    $parentSignDir = "uploads/parent_signature/";
    $parentPhotoDir = "uploads/parent_photo/";

    foreach([$studentPhotoDir,$studentSignDir,$parentSignDir,$parentPhotoDir] as $dir){
        if(!is_dir($dir)) mkdir($dir,0777,true);
    }

    // File uploads
    $student_photo = time().'_'.basename($_FILES['photo']['name']);
    $student_signature = time().'_'.basename($_FILES['student_signature']['name']);
    $parent_photo = time().'_'.basename($_FILES['parent_photo']['name']);
    $parent_signature = time().'_'.basename($_FILES['parent_signature']['name']);

    move_uploaded_file($_FILES['photo']['tmp_name'], $studentPhotoDir.$student_photo);
    move_uploaded_file($_FILES['student_signature']['tmp_name'], $studentSignDir.$student_signature);
    move_uploaded_file($_FILES['parent_photo']['tmp_name'], $parentPhotoDir.$parent_photo);
    move_uploaded_file($_FILES['parent_signature']['tmp_name'], $parentSignDir.$parent_signature);

    // Form inputs
    $fullname = $_POST['fullname'];
    $student_class = $_POST['student_class'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $birthplace = $_POST['birthplace'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $health_status = $_POST['health_status'];
    $disability = $_POST['disability'];
    $parent_name = $_POST['parent_name'];
    $parent_address = $_POST['parent_address'];
    $parent_phone = $_POST['parent_phone'];

    // Relatives
    $relative_names = implode('|', $_POST['relative_name']);
    $relative_relations = implode('|', $_POST['relative_relation']);
    $relative_phones = implode('|', $_POST['relative_phone']);

    $status = 'Pending';

    $stmt = $conn->prepare("INSERT INTO admissions
    (fullname, student_class, gender, birthdate, birthplace, phone, email, health_status, disability,
    student_photo, student_signature, parent_name, parent_address, parent_phone, parent_photo, parent_signature,
    relative_names, relative_relations, relative_phones, status)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param(
        "ssssssssssssssssssss",
        $fullname, $student_class, $gender, $birthdate, $birthplace, $phone, $email, $health_status, $disability,
        $student_photo, $student_signature, $parent_name, $parent_address, $parent_phone, $parent_photo, $parent_signature,
        $relative_names, $relative_relations, $relative_phones, $status
    );

    if($stmt->execute()){
        $success = "Application submitted successfully!";
    } else {
        $error = "Error: ".$stmt->error;
    }
}
?>
