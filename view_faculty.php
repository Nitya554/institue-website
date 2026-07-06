<?php

$conn=mysqli_connect("localhost","root","","brainwave_db");

$result=mysqli_query($conn,"SELECT * FROM faculty");

?>

<!DOCTYPE html>
<html>
<head>

<title>View Faculty</title>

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
border:1px solid #ddd;
padding:12px;
text-align:center;
}

th{
background:#2563eb;
color:white;
}

a{
color:red;
text-decoration:none;
font-weight:bold;
}

</style>

</head>

<body>

<h2>Faculty List</h2>

<table>

<tr>

<th>ID</th>

<th>Faculty ID</th>

<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['faculty_id']; ?></td>

<td>

<a href="delete_faculty.php?id=<?php echo $row['id']; ?>">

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