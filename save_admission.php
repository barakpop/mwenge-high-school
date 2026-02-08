<?php
require 'includes/db.php';

if(!isset($_POST['agree'])){
    die("You must accept the terms.");
}

/* ---------- Upload Function ---------- */
function uploadFile($file, $folder="uploads/"){
    if(isset($file) && $file['error'] == 0){
        $filename = time() . "_" . basename($file['name']);
        $target = $folder . $filename;
        move_uploaded_file($file['tmp_name'], $target);
        return $filename;
    }
    return "";
}

/* ---------- Upload Images ---------- */
$student_photo = uploadFile($_FILES['student_photo']);
$parent_photo = uploadFile($_FILES['parent_photo']);
$student_signature = uploadFile($_FILES['student_signature']);
$parent_signature = uploadFile($_FILES['parent_signature']);

/* ---------- Student Data ---------- */
$student_name = $_POST['student_name'];
$class = $_POST['class'];
$gender = $_POST['gender'];
$birthdate = $_POST['birthdate'];
$birth_city = $_POST['birth_city'];
$birth_district = $_POST['birth_district'];
$birth_village = $_POST['birth_village'];

$health_status = $_POST['health_status'];
$disability = $_POST['disability'];

$father_name = $_POST['father_name'];
$mother_name = $_POST['mother_name'];
$parent_address = $_POST['parent_address'];
$parent_phone = $_POST['parent_phone'];

/* ---------- Insert Admission ---------- */
$stmt = $conn->prepare("
INSERT INTO admissions 
(student_name, class, gender, birthdate, birth_city, birth_district, birth_village,
health_status, disability, father_name, mother_name, parent_address, parent_phone,
student_photo, parent_photo, student_signature, parent_signature)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param("sssssssssssssssss",
    $student_name, $class, $gender, $birthdate,
    $birth_city, $birth_district, $birth_village,
    $health_status, $disability,
    $father_name, $mother_name,
    $parent_address, $parent_phone,
    $student_photo, $parent_photo,
    $student_signature, $parent_signature
);

if(!$stmt->execute()){
    die("Error saving admission: " . $stmt->error);
}

$admission_id = $stmt->insert_id;

/* ---------- Save Relatives ---------- */
if(isset($_POST['relative_name'])){
    $names = $_POST['relative_name'];
    $relations = $_POST['relative_relation'];
    $phones = $_POST['relative_phone'];

    $rel_stmt = $conn->prepare("
        INSERT INTO relatives (admission_id, name, relation, phone)
        VALUES (?,?,?,?)
    ");

    for($i=0; $i<count($names); $i++){
        if($names[$i] != ""){
            $rel_stmt->bind_param("isss",
                $admission_id,
                $names[$i],
                $relations[$i],
                $phones[$i]
            );
            $rel_stmt->execute();
        }
    }
}

/* ---------- Success ---------- */
echo "<script>
alert('Application submitted successfully!');
window.location='admission.php';
</script>";
?>
