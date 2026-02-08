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

    foreach ([$studentPhotoDir, $studentSignDir, $parentSignDir, $parentPhotoDir] as $dir) {
        if(!is_dir($dir)) mkdir($dir, 0777, true);
    }

    // File uploads with unique names
    $student_photo = time()."_".basename($_FILES['photo']['name']);
    $student_signature = time()."_".basename($_FILES['student_signature']['name']);
    $parent_photo = time()."_".basename($_FILES['parent_photo']['name']);
    $parent_signature = time()."_".basename($_FILES['parent_signature']['name']);

    move_uploaded_file($_FILES['photo']['tmp_name'], $studentPhotoDir.$student_photo);
    move_uploaded_file($_FILES['student_signature']['tmp_name'], $studentSignDir.$student_signature);
    move_uploaded_file($_FILES['parent_photo']['tmp_name'], $parentPhotoDir.$parent_photo);
    move_uploaded_file($_FILES['parent_signature']['tmp_name'], $parentSignDir.$parent_signature);

    // Collect form inputs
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

    // Relatives (4)
    $relative_names = implode('|', $_POST['relative_name']);
    $relative_relations = implode('|', $_POST['relative_relation']);
    $relative_phones = implode('|', $_POST['relative_phone']);

    // Status
    $status = 'Pending';

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO admissions 
        (fullname, student_class, gender, birthdate, birthplace, phone, email, health_status, disability,
        student_photo, student_signature, parent_name, parent_address, parent_phone, parent_photo, parent_signature,
        relative_names, relative_relations, relative_phones, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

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

<!DOCTYPE html>
<html>
<head>
    <title>Student Admission Form</title>
    <style>
        body{font-family:Arial,sans-serif; background:#f4f6f9; margin:0; padding:0;}
        .container{max-width:900px; margin:30px auto; background:white; padding:20px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.1);}
        h2{color:#1e3a8a; margin-bottom:15px;}
        form input, form select, form textarea, form button{width:100%; padding:10px; margin:8px 0; border-radius:4px; border:1px solid #ccc; box-sizing:border-box;}
        form button{background:#2563eb; color:white; border:none; cursor:pointer; transition:0.3s;}
        form button:hover{background:#1e40af;}
        .step{display:none;}
        .step.active{display:block;}
        .step-buttons{display:flex; justify-content:space-between; margin-top:20px;}
        .step-buttons button{width:48%;}
        table{width:100%; border-collapse:collapse; margin-top:10px;}
        th, td{border:1px solid #ddd; padding:8px; text-align:left;}
        th{background:#2563eb; color:white;}
        .terms{height:150px; overflow-y:scroll; border:1px solid #ccc; padding:10px; margin-bottom:10px; background:#f1f5f9;}
    </style>
</head>
<body>
<div class="container">
    <h2>Student Admission Form</h2>

    <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" enctype="multipart/form-data" id="admissionForm">
        <!-- Step 1: Student Info -->
        <div class="step active" id="step1">
            <h3>Student Information</h3>
            <input type="text" name="fullname" placeholder="Jina (Full Name)" required>
            <select name="student_class" required>
                <option value="">Select Class</option>
                <option value="Form 1">Form 1</option>
                <option value="Form 2">Form 2</option>
                <option value="Form 3">Form 3</option>
                <option value="Form 4">Form 4</option>
            </select>
            <select name="gender" required>
                <option value="Male" selected>Male</option>
            </select>
            <input type="date" name="birthdate" placeholder="Tarehe ya kuzaliwa (Birthdate)" required>
            <input type="text" name="birthplace" placeholder="Mahali pa kuzaliwa (Birthplace)" required>
            <input type="text" name="phone" placeholder="Namba ya simu (Phone)" required>
            <input type="email" name="email" placeholder="Barua pepe (Email)" required>
            <textarea name="health_status" placeholder="Hali ya afya (Health Status)" required></textarea>
            <input type="text" name="disability" placeholder="Ulemavu (Disability if any)">
            <label>Upload Student Photo</label>
            <input type="file" name="photo" accept="image/*" required>
            <label>Student Signature</label>
            <input type="file" name="student_signature" accept="image/*" required>
        </div>

        <!-- Step 2: Parent Info -->
        <div class="step" id="step2">
            <h3>Parent / Guardian Information</h3>
            <input type="text" name="parent_name" placeholder="Jina la mzazi (Parent Name)" required>
            <input type="text" name="parent_address" placeholder="Anuani ya mzazi (Parent Address)" required>
            <input type="text" name="parent_phone" placeholder="Simu ya mzazi (Parent Phone)" required>
            <label>Upload Parent Photo</label>
            <input type="file" name="parent_photo" accept="image/*" required>
            <label>Parent Signature</label>
            <input type="file" name="parent_signature" accept="image/*" required>
        </div>

        <!-- Step 3: Relatives -->
        <div class="step" id="step3">
            <h3>Close Relatives / Emergency Contacts (Max 4)</h3>
            <table>
                <tr><th>Name</th><th>Relation</th><th>Phone</th></tr>
                <?php for($i=0;$i<4;$i++): ?>
                <tr>
                    <td><input type="text" name="relative_name[]" placeholder="Relative Name"></td>
                    <td><input type="text" name="relative_relation[]" placeholder="Relation"></td>
                    <td><input type="text" name="relative_phone[]" placeholder="Phone"></td>
                </tr>
                <?php endfor; ?>
            </table>
        </div>

        <!-- Step 4: Terms -->
        <div class="step" id="step4">
            <h3>School Terms & Regulations</h3>
            <div class="terms">
                <p>• Kusuka nywele kwa mtindo usiokubalika (Unacceptable hairstyle).<br>
                • Kufuga ndevu (Growing beard).<br>
                • Ulevi au unywaji pombe na matumizi ya madawa ya kulevya (Alcohol or drug use).<br>
                • Uvutaji wa sigara (Smoking).<br>
                • Uasherati, uhusiano wa jinsi moja, kuoa au kuolewa (Immoral acts, same-sex relations, marriage).<br>
                • Kupata ujauzito au kutoa mimba (Pregnancy or abortion).<br>
                • Kushiriki matendo ya uhalifu, siasa na matendo yoyote yaleyanayovunja sheria za nchi (Criminal acts).<br>
                • Wizi (Theft).<br>
                • Kutohudhuria masomo kwa siku 90 au zaidi bila taarifa / utoro (Truancy 90+ days).<br>
                • Kupigana mwanafunzi au mtu yeyote (Fighting).</p>
            </div>
            <label><input type="checkbox" name="terms" required> I have read and accept the terms & regulations</label>
        </div>

        <div class="step-buttons">
            <button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
            <button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
        </div>

        <input type="submit" name="submit_admission" style="display:none;" id="submitBtn">
    </form>
</div>

<script>
var currentStep = 0;
showStep(currentStep);

function showStep(n){
    var steps = document.getElementsByClassName("step");
    for(var i=0;i<steps.length;i++){ steps[i].style.display="none"; }
    steps[n].style.display = "block";
    document.getElementById("prevBtn").style.display = n==0 ? "none" : "inline";
    document.getElementById("nextBtn").innerHTML = n==steps.length-1 ? "Submit" : "Next";
}

function nextPrev(n){
    var steps = document.getElementsByClassName("step");
    // Validate current step
    if(n == 1){
        var inputs = steps[currentStep].querySelectorAll("input, select, textarea");
        for(var i=0;i<inputs.length;i++){
            if(inputs[i].hasAttribute("required")){
                if(inputs[i].type == "checkbox" && !inputs[i].checked){
                    alert("Please accept the terms to continue.");
                    return false;
                } else if(inputs[i].value.trim() == ""){
                    alert("Please fill all required fields.");
                    return false;
                }
            }
        }
    }
    steps[currentStep].style.display = "none";
    currentStep += n;
    if(currentStep >= steps.length){
        document.getElementById("admissionForm").submit();
        return false;
    }
    showStep(currentStep);
}
</script>
</body>
</html>
