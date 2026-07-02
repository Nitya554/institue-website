<?php

$conn=mysqli_connect("localhost","root","","brainwave_db");

$enrollment=$_POST['enrollment_no'];

$check=mysqli_query($conn,
"SELECT * FROM students
WHERE enrollment_no='$enrollment'");

if(mysqli_num_rows($check)>0)
{

echo "<script>

alert('Enrollment Number Already Exists');

window.location='add_student.php';

</script>";

}
else
{

mysqli_query($conn,

"INSERT INTO students(enrollment_no)
VALUES('$enrollment')");

echo "<script>

alert('Student Added Successfully');

window.location='admin_dashboard.php';

</script>";

}

?>