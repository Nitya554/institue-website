<?php
include("db.php");

$result = mysqli_query($conn,"SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>Mark Attendance</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.container{
width:90%;
margin:auto;
margin-top:30px;
background:white;
padding:20px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:10px;
border:1px solid #ccc;
text-align:center;
}

button{
padding:10px 20px;
background:blue;
color:white;
border:none;
cursor:pointer;
}

</style>

</head>

<body>

<div class="container">

<h2>Mark Attendance</h2>

<form action="save_attendance.php" method="post">

<label>Subject</label>

<input type="text" name="subject" required>

<br><br>

<label>Date</label>

<input type="date" name="attendance_date" required>

<br><br>

<table>

<tr>
<th>Enrollment</th>
<th>Name</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['enrollment_no']; ?></td>

<<<<<<< HEAD
<td><?php echo $row['student_name']; ?></td>
=======
<td><?php echo $row['students_name']; ?></td>
>>>>>>> 1db0ec488451f9d639d184aa441fbaeb4c60d1d5

<td>

<select name="status[<?php echo $row['enrollment_no']; ?>]">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>

</td>

</tr>

<?php } ?>

</table>

<br>

<button type="submit">Save Attendance</button>

</form>

</div>

</body>
</html>