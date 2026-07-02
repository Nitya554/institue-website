<?php

session_start();

$conn = new mysqli("localhost","root","","brainwave_db");

$id = $_POST['id'];
$password = $_POST['password'];
$type = $_POST['type'];

if($type=="student")
{

$sql="SELECT * FROM students
WHERE enrollment_no='$id'
AND password='$password'";

$redirect="student_dashboard.php";

}

else if($type=="faculty")
{

$sql="SELECT * FROM faculty
WHERE faculty_id='$id'
AND password='$password'";

$redirect="faculty_dashboard.php";

}

else
{

$sql="SELECT * FROM admin
WHERE username='$id'
AND password='$password'";

$redirect="admin_dashboard.php";

}

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{

$_SESSION['user']=$id;
$_SESSION['role']=$type;

echo json_encode([

"status"=>"success",

"redirect"=>$redirect

]);

}
else
{

echo json_encode([

"status"=>"error"

]);

}

?>