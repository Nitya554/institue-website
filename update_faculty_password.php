<?php

session_start();

$conn=mysqli_connect("localhost","root","","brainwave_db");

$id=$_SESSION['user'];

$password=$_POST['new_password'];

mysqli_query($conn,

"UPDATE faculty
SET password='$password'
WHERE 	faculty_id ='$id'");

echo "<script>

alert('Password Updated Successfully');

window.location='faculty_profile.php';

</script>";

?>