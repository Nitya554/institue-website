<?php

$conn=mysqli_connect("localhost","root","","brainwave_db");

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM students WHERE id='$id'");

header("Location:view_students.php");

?>