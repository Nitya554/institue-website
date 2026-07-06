<?php

session_start();

if(!isset($_SESSION["user"]))
{

header("Location:login.html");

exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Faculty Dashboard</title>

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

background:#4CAF50;

color:white;

text-decoration:none;

border-radius:10px;

font-size:20px;

}

.card:hover{

background:#2e7d32;

}

</style>

</head>

<body>

<div class="container">

<h1>Faculty Dashboard</h1>

<a href="chatbot.html" class="card">

Chatbot

</a>


<a href="upload_notice.php" class="card">

Upload Notice

</a>

<a href="admin_upload.php" class="card">

Upload Study Material

</a>

<a href="attendance.php" class="card">
📝 Mark Attendance
</a>

<a href="upload_assignment.php" class="card">
📄 Upload Assignment
</a>

<a href="upload_timetable.php" class="card">
📅 Add Timetable
</a>

<a href="faculty_profile.php" class="card">
My Profile
</a>

<a href="logout.php" class="card">

Logout

</a>

</div>

</body>

</html>