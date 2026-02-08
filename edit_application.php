<?php
session_start();
require 'includes/db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

// Get application ID
if(!isset($_GET['id'])){
    header("Location: admin_dashboard.php");
    exit();
}

$id = $_GET['id'];

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM admissions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows != 1){
    echo "Application not found.";
    exit();
}

$application = $result->fetch_assoc();

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $fullname = $_POST['fullname'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $combination = $_POST['combination'];
    $year_applied = $_POST['year_applied'];
    
    $update = $conn->prepare("UPDATE admissions SET fullname=?, gender=?, email=?, phone=?, combination=?, year_applied=? WHERE id=?");
    $update->bind_param("ssssssi", $fullname, $gender, $email, $phone, $combination, $year_applied, $id);
    $update->execute();

    echo "<p style='color:green;'>Application updated successfully!</p>";
    
    // Refresh the data
    $application = $conn->query("SELECT * FROM admissions WHERE id=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Application</title>
</head>
<body>
<h2>Edit Application</h2>
<a href="admin_dashboard.php">← Back to Dashboard</a>

<form method="POST">
    Full Name:<br>
    <input type="text" name="fullname" value="<?php echo $application['fullname']; ?>" required><br><br>

    Gender:<br>
    <select name="gender" required>
        <option value="Male" <?php if($application['gender']=='Male') echo "selected"; ?>>Male</option>
        <option value="Female" <?php if($application['gender']=='Female') echo "selected"; ?>>Female</option>
        <option value="Other" <?php if($application['gender']=='Other') echo "selected"; ?>>Other</option>
    </select><br><br>

    Email:<br>
    <input type="email" name="email" value="<?php echo $application['email']; ?>"><br><br>

    Phone:<br>
    <input type="text" name="phone" value="<?php echo $application['phone']; ?>" required><br><br>

    Combination:<br>
    <input type="text" name="combination" value="<?php echo $application['combination']; ?>" required><br><br>

    Year Applied:<br>
    <input type="number" name="year_applied" value="<?php echo $application['year_applied']; ?>" required><br><br>

    <button type="submit">Update Application</button>
</form>

</body>
</html>
