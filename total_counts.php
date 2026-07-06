<?php
session_start();

if(!isset($_SESSION['user']) || $_SESSION['role']!="admin")
{
header("Location:login.html");
exit();
}

$conn=mysqli_connect("localhost","root","","brainwave_db");

// Counts
$students=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM students"));
$faculty=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM faculty"));
$materials=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM study_materials"));
$notices=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM notice_board"));

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
margin:0;
}

.header{
background:#2563eb;
color:white;
padding:20px;
text-align:center;
font-size:24px;
}

.container{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
padding:30px;
width:90%;
margin:auto;
}

.card{
background:white;
padding:25px;
border-radius:10px;
text-align:center;
box-shadow:0 0 10px rgba(0,0,0,0.2);
transition:0.3s;
}

.card:hover{
transform:scale(1.05);
background:#2563eb;
color:white;
}

.count{
font-size:30px;
font-weight:bold;
margin-top:10px;
}

a{
text-decoration:none;
color:inherit;
}

</style>

</head>

<body>

<div class="header">
Admin Dashboard
</div>

<div class="container">

<div class="card">
<h3>Students</h3>
<div class="count"><?php echo $students; ?></div>
</div>

<div class="card">
<h3>Faculty</h3>
<div class="count"><?php echo $faculty; ?></div>
</div>

<div class="card">
<h3>Study Materials</h3>
<div class="count"><?php echo $materials; ?></div>
</div>

<div class="card">
<h3>Notices</h3>
<div class="count"><?php echo $notices; ?></div>
</div>

</div>

</body>
</html>