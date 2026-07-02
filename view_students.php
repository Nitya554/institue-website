<?php

$conn = mysqli_connect("localhost","root","","brainwave_db");

$result = mysqli_query($conn,"SELECT * FROM students");

?>

<!DOCTYPE html>
<html>
<head>
<title>View Students</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

h2{
text-align:center;
color:#2563eb;
}

table{
width:80%;
margin:auto;
border-collapse:collapse;
background:white;
}

th,td{
border:1px solid #ccc;
padding:12px;
text-align:center;
}

th{
background:#2563eb;
color:white;
}

a{
text-decoration:none;
color:red;
font-weight:bold;
}

</style>

</head>

<body>

<h2>Students List</h2>

<table>

<tr>

<th>ID</th>

<th>Enrollment Number</th>

<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['enrollment_no']; ?></td>

<td>

<a href="delete_student.php?id=<?php echo $row['id']; ?>">

Delete

</a>

</td>

</tr>

<?php

}

?>

</table>

</body>
</html>