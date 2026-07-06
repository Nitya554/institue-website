<?php

$conn=mysqli_connect("localhost","root","","brainwave_db");

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM faculty WHERE id='$id'");

header("Location:view_faculty.php");

?>