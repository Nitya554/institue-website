<?php

$conn=mysqli_connect("localhost","root","","brainwave_db");

$faculty=$_POST['faculty_id'];

$check=mysqli_query($conn,
"SELECT * FROM faculty
WHERE faculty_id='$faculty'");

if(mysqli_num_rows($check)>0)
{

echo "<script>

alert('Faculty ID Already Exists');

window.location='add_faculty.php';

</script>";

}
else
{

mysqli_query($conn,
"INSERT INTO faculty(faculty_id)
VALUES('$faculty')");

echo "<script>

alert('Faculty Added Successfully');

window.location='admin_dashboard.php';

</script>";

}

?>