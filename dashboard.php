<?php
include "../db.php";
$result=$conn->query("SELECT * FROM applicants ORDER BY id DESC");
?>

<h2>Applicants</h2>
<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Photo</th>
<th>Status</th>
<th>Action</th>
<th>PDF</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><img src="../<?php echo $row['photo']; ?>" width="60"></td>
<td><?php echo $row['status']; ?></td>
<td>
<a href="update_status.php?id=<?php echo $row['id']; ?>&status=Accepted">Accept</a> |
<a href="update_status.php?id=<?php echo $row['id']; ?>&status=Declined">Decline</a>
</td>
<td>
<a href="../generate_pdf.php?name=<?php echo $row['fullname']; ?>&category=<?php echo $row['category']; ?>">Print</a>
</td>
</tr>
<?php } ?>
</table>
