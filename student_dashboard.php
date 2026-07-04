<?php
session_start();

if(!isset($_SESSION["user"]))
{
header("Location: login.html");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<style>

body{

font-family:Arial;

background:#f2f2f2;

}

.container{

width:80%;

margin:auto;

text-align:center;

}

.card{

display:inline-block;

width:220px;

padding:20px;

margin:20px;

background:#2196f3;

color:white;

border-radius:10px;

text-decoration:none;

font-size:20px;

}

.card:hover{

background:#1565c0;

}

</style>

</head>

<body>

<div class="container">

<h1>Student Dashboard</h1>

<a href="chatbot.html" class="card">

Chatbot

</a>
<a href="notice.php" class="card">
Notice Board
</a>

<a href="study_material.html" class="card">
Study Material
</a>

<a href="student_result.php" class="card">
My Result
</a>

<a href="student_profile.php" class="card">
Profile
</a>

<a href="my_attendance.php" class="card">
📅 My Attendance
</a>

<a href="student_assignments.php" class="card">
📄 My Assignments
</a>

<a href="student_timetable.php" class="card">
📅 My Timetable
</a>

<a href="logout.php" class="card">
Logout
</a>

</div>

</body>

</html>