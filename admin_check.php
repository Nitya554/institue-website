<?php

session_start();

$conn=mysqli_connect(
"localhost",
"root",
"",
"brainwave_db"
);

$username=$_POST['username'];

$password=$_POST['password'];

$sql="SELECT * FROM admin
WHERE username='$username'
AND password='$password'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{

$_SESSION['admin']=$username;

header("Location:admin_dashboard.php");

}
else
{

echo "<script>

alert('Wrong Username or Password');

window.location='admin_login.php';

</script>";

}

?>