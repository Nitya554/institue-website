<?php
session_start();
include("db.php");

$enrollment = $_SESSION['user'];

$student = mysqli_query($conn,"SELECT * FROM students WHERE enrollment_no='$enrollment'");
$s = mysqli_fetch_assoc($student);

$branch = $s['branch'];
$semester = $s['semester'];

$result = mysqli_query($conn,"SELECT * FROM assignments
WHERE branch='$branch' AND semester='$semester'");
?>

<!DOCTYPE html>
<html>
<head>

<title>Assignments</title>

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

a{
text-decoration:none;
color:blue;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2 align="center">My Assignments</h2>

<table>

<tr>
<th>Title</th>
<th>Subject</th>
<th>Date</th>
<th>Download</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['subject']; ?></td>

<td><?php echo $row['upload_date']; ?></td>

<td>
<a href="assignments/<?php echo $row['file']; ?>" download>
Download
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>