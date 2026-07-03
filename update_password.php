<?php

session_start();

$conn=mysqli_connect("localhost","root","","brainwave_db");

$id=$_SESSION['user'];

$password=$_POST['new_password'];

mysqli_query($conn,

"UPDATE students
SET password='$password'
WHERE enrollment_no='$id'");

echo "<script>

alert('Password Updated Successfully');

window.location='student_profile.php';

</script>";

?>