<?php
session_start();
include("db.php");

$enrollment = $_SESSION['user'];

$sql = "SELECT * FROM attendance
WHERE enrollment_no='$enrollment'
ORDER BY attendance_date DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Attendance</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.container{
width:90%;
margin:30px auto;
background:white;
padding:20px;
border-radius:10px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
border:1px solid #ddd;
padding:10px;
text-align:center;
}

th{
background:blue;
color:white;
}

</style>

</head>

<body>

<div class="container">

<h2 align="center">My Attendance</h2>

<table>

<tr>
<th>Date</th>
<th>Subject</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['attendance_date']; ?></td>

<td><?php echo $row['subject']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>