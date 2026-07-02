<?php

$conn=mysqli_connect("localhost","root","","brainwave_db");

$enrollment=$_POST['enrollment_no'];
$name=$_POST['student_name'];
$password=$_POST['password'];

$sql=mysqli_query($conn,"SELECT * FROM students
WHERE enrollment_no='$enrollment'");

if(mysqli_num_rows($sql)==0)
{
echo "<script>

alert('Enrollment Number Not Found. Contact College.');

window.location='student_register.php';

</script>";

exit();

}

$row=mysqli_fetch_assoc($sql);

if($row['password']!="")
{
echo "<script>

alert('Student Already Registered');

window.location='student_register.php';

</script>";

exit();

}

mysqli_query($conn,"UPDATE students
SET
student_name='$name',
password='$password'
WHERE enrollment_no='$enrollment'");

echo "<script>

alert('Registration Successful');

window.location='login.html';

</script>";

?>