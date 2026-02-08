<?php
session_start();
require 'includes/db.php';

// Check login
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

// Superadmin check
$is_superadmin = $_SESSION['admin_id'] == 1;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body{font-family:Arial,sans-serif; margin:0; background:#f4f6f9;}
        .topbar{background:#1e3a8a;color:white;padding:15px;display:flex;justify-content:space-between;align-items:center;}
        .topbar .user{font-weight:bold;}
        .topbar .badge{background:#facc15;color:#1e3a8a;padding:3px 8px;border-radius:4px;margin-left:10px;font-size:12px;vertical-align:middle;}
        .logout{color:white;text-decoration:none;background:#dc2626;padding:6px 12px;border-radius:4px;}
        .tabs{display:flex;background:#2563eb;}
        .tab-button{flex:1;padding:12px;text-align:center;cursor:pointer;color:white;background:#2563eb;border:none;outline:none;transition:0.3s;}
        .tab-button.active{background:#1e40af;}
        .tab-content{display:none;padding:20px;background:white;margin-top:0;border-radius:6px;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        table{width:100%;border-collapse:collapse;margin-top:10px;}
        th,td{border:1px solid #ddd;padding:8px;text-align:left;}
        th{background:#2563eb;color:white;}
        tr:nth-child(even){background:#f2f2f2;}
        tr:hover{background:#e0e7ff;}
        a{text-decoration:none;color:#1e3a8a;font-weight:bold;}
        a.delete{color:#dc2626;}
        button{background:#2563eb;color:white;padding:6px 12px;border:none;border-radius:4px;cursor:pointer;transition:0.3s;}
        button:hover{background:#1e40af;}
        @media screen and (max-width:768px){
            table,thead,tbody,th,td,tr{display:block;}
            th{display:none;}
            td{display:flex;justify-content:space-between;padding:10px;border-bottom:1px solid #e2e8f0;}
            td::before{content: attr(data-label);font-weight:bold;flex-basis:40%;}
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="user">Logged in: <?php echo $_SESSION['admin_username']; ?>
        <?php if($is_superadmin) echo '<span class="badge">SUPERADMIN</span>'; ?>
    </div>
    <div><a class="logout" href="logout.php">Logout</a></div>
</div>

<div class="tabs">
    <button class="tab-button active" onclick="openTab('admissions')">Admissions</button>
    <?php if($is_superadmin): ?>
        <button class="tab-button" onclick="openTab('admins')">Admin Management</button>
    <?php endif; ?>
</div>

<!-- Admissions Tab -->
<div id="admissions" class="tab-content" style="display:block;">
    <h2>Student Applications</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Class</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM admissions ORDER BY id DESC");
        if($result && $result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                    <td data-label='ID'>{$row['id']}</td>
                    <td data-label='Full Name'>{$row['fullname']}</td>
                    <td data-label='Class'>{$row['student_class']}</td>
                    <td data-label='Phone'>{$row['phone']}</td>
                    <td data-label='Email'>{$row['email']}</td>
                    <td data-label='Status'>{$row['status']}</td>
                    <td data-label='Actions'>
                        <form style='display:inline;' method='POST' action='update_status.php'>
                            <input type='hidden' name='id' value='{$row['id']}'>
                            <button type='submit' name='accept'>Accept</button>
                            <button type='submit' name='decline' style='background:#dc2626;'>Decline</button>
                        </form>
                        <a href='generate_pdf.php?id={$row['id']}' target='_blank'>Print PDF</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No applications found</td></tr>";
        }
        ?>
    </table>
</div>

<?php if($is_superadmin): ?>
<!-- Admin Management Tab -->
<div id="admins" class="tab-content">
    <h2>Admin Management</h2>
    <h3>Add New Admin</h3>
    <form method="POST" action="">
        Username: <input type="text" name="new_username" required>
        Password: <input type="password" name="new_password" required>
        <button type="submit" name="add_admin">Add Admin</button>
    </form>

    <?php
    if(isset($_POST['add_admin'])){
        $username = $_POST['new_username'];
        $password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO admins (username,password) VALUES (?,?)");
        $stmt->bind_param("ss",$username,$password);
        if($stmt->execute()){
            echo "<p style='color:green;'>Admin added successfully!</p>";
        }else{
            echo "<p style='color:red;'>Error: ".$stmt->error."</p>";
        }
    }

    $res = $conn->query("SELECT id, username FROM admins ORDER BY id ASC");
    if($res->num_rows >0){
        echo "<h3>Existing Admins</h3>";
        echo "<table><tr><th>ID</th><th>Username</th><th>Actions</th></tr>";
        while($r = $res->fetch_assoc()){
            echo "<tr>
                <td>{$r['id']}</td>
                <td>{$r['username']}</td>
                <td>";
            if($r['id']!=1){
                echo "<a class='delete' href='delete_admin.php?id={$r['id']}' onclick=\"return confirm('Delete this admin?');\">Delete</a>";
            }else{
                echo "<span class='badge'>SUPERADMIN</span>";
            }
            echo "</td></tr>";
        }
        echo "</table>";
    }
    ?>
</div>
<?php endif; ?>

<script>
function openTab(tabName){
    var i, tabcontent, tabbuttons;
    tabcontent = document.getElementsByClassName("tab-content");
    for(i=0;i<tabcontent.length;i++){ tabcontent[i].style.display="none"; }
    tabbuttons = document.getElementsByClassName("tab-button");
    for(i=0;i<tabbuttons.length;i++){ tabbuttons[i].classList.remove("active"); }
    document.getElementById(tabName).style.display="block";
    event.currentTarget.classList.add("active");
}
</script>
</body>
</html>
