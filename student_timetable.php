<?php
session_start();
include("db.php");

$enrollment = $_SESSION['user'];

$student = mysqli_query($conn,"SELECT * FROM students WHERE enrollment_no='$enrollment'");
$s = mysqli_fetch_assoc($student);
$branch = $s['branch'];
$semester = $s['semester'];

// echo "<h3>Student Branch: $branch</h3>";
// echo "<h3>Student Semester: $semester</h3>";

$result = mysqli_query($conn,"SELECT * FROM timetable_pdf
WHERE branch='$branch' AND semester='$semester'");

// echo "<h3>Rows Found: ".mysqli_num_rows($result)."</h3>";

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

<title>My Timetable</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
}

.container{
    width:500px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
    text-align:center;
}

h2{
    color:blue;
}

p{
    font-size:18px;
}

.button{
    display:inline-block;
    padding:12px 20px;
    margin:10px;
    background:blue;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.button:hover{
    background:darkblue;
}

</style>

</head>

<body>

<div class="container">

<h2>📅 My Timetable</h2>

<p><b>Branch:</b> <?php echo $branch; ?></p>

<p><b>Semester:</b> <?php echo $semester; ?></p>

<?php

if($row)
{
?>

<a class="button"
href="timetable/<?php echo $row['pdf']; ?>"
target="_blank">

👁 View Timetable

</a>

<a class="button"
href="timetable/<?php echo $row['pdf']; ?>"
download>

⬇ Download Timetable

</a>

<?php
}
else
{
    echo "<h3 style='color:red;'>No Timetable Uploaded</h3>";
}
?>

</div>

</body>
</html>