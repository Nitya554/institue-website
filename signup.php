<?php

$conn=new mysqli(
"localhost",
"root",
"",
"brainwave_db"
);

$id=$_POST['userid'];

$password=$_POST['password'];

$type=$_POST['type'];

if($type=="student")
{

$sql="SELECT * FROM students
WHERE enrollment_no='$id'";

$result=$conn->query($sql);

if($result->num_rows>0)
{

$conn->query("UPDATE students
SET password='$password'
WHERE enrollment_no='$id'");

echo "Password Created";

}
else
{

echo "Enrollment Number Not Found";

}

}

else
{

$sql="SELECT * FROM faculty
WHERE faculty_id='$id'";

$result=$conn->query($sql);

if($result->num_rows>0)
{

$conn->query("UPDATE faculty
SET password='$password'
WHERE faculty_id='$id'");

echo "Password Created";

}
else
{

echo "Faculty ID Not Found";

}

}

?>