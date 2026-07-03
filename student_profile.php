<?php

session_start();

if(!isset($_SESSION['user']) || $_SESSION['role']!="student")
{
    header("Location:login.html");
    exit();
}

$conn=mysqli_connect("localhost","root","","brainwave_db");

$id=$_SESSION['user'];

$sql="SELECT * FROM students WHERE enrollment_no='$id'";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html>

<head>

<title>Student Profile</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.box{
width:400px;
margin:60px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px gray;
text-align:center;
}

h2{
color:#2563eb;
}

p{
font-size:18px;
margin:15px 0;
}

.btn{
display:block;
background:#2563eb;
color:white;
padding:12px;
margin-top:15px;
text-decoration:none;
border-radius:6px;
}

.btn:hover{
background:#1e40af;
}

</style>

</head>

<body>

<div class="box">

<h2>Student Profile</h2>

<p>
<b>Enrollment Number:</b><br>
<?php echo $row['enrollment_no']; ?>
</p>

<p>
<b>Role:</b><br>
Student
</p>

<a href="change_password.php" class="btn">
Change Password
</a>

<a href="logout.php" class="btn">
Logout
</a>

</div>

</body>

</html>