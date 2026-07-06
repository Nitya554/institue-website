<?php

session_start();

if(!isset($_SESSION['user']))
{
    header("Location:login.html");
    exit();
}

if($_SESSION['role']!="admin")
{
    header("Location:index.html");
    exit();
}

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
}

.container{

width:90%;
margin:auto;
padding:30px;

display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;

}

.card{

background:white;
padding:25px;
border-radius:10px;
text-align:center;
text-decoration:none;
color:black;
box-shadow:0 0 10px gray;

}

.card:hover{

background:#2563eb;
color:white;

}

</style>

</head>

<body>

<div class="header">

<h1>Admin Dashboard</h1>

</div>

<div class="container">

<a href="add_student.php" class="card">

<h2>Add Student</h2>

</a>

<a href="add_faculty.php" class="card">

<h2>Add Faculty</h2>

</a>

<a href="admin_upload.php" class="card">

<h2>Upload Study Material</h2>

</a>

<a href="upload_notice.php" class="card">

<h2>Upload Notice</h2>

</a>

<a href="view_students.php" class="card">

<h2>View Students</h2>

</a>

<a href="view_faculty.php" class="card">

<h2>View Faculty</h2>

</a>

<a href="total_counts.php" class="card">

<h2>Total count of student/faculty/study materials/notice</h2>

</a>

<a href="admin_upload_result.php" class="card">

<h2>Upload Result</h2>

</a>

<a href="promote_students.php" class="card">
    <h2>⬆ Promote All Students</h2>
</a>

<a href="logout.php" class="card">

<h2>Logout</h2>

</a>

</div>

</body>

</html>