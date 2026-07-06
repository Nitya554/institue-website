<?php
session_start();

if(!isset($_SESSION['user']))
{
header("Location:login.html");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Change Password</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.box{
width:400px;
margin:80px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px gray;
}

input{
width:100%;
padding:10px;
margin-top:15px;
box-sizing:border-box;
}

button{
width:100%;
padding:10px;
margin-top:20px;
background:#2563eb;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

</style>

</head>

<body>

<div class="box">

<h2 align="center">Change Password</h2>

<form action="update_faculty_password.php" method="POST">

<input
type="password"
name="new_password"
placeholder="New Password"
required>

<button>
Update Password
</button>

</form>

</div>

</body>

</html>