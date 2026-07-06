<?php
session_start();
include("db.php");

$enrollment = $_SESSION['user'];

$sql = "SELECT * FROM students WHERE enrollment_no='$enrollment'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Profile</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
margin:0;
padding:0;
}

.container{
width:500px;
margin:40px auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0px 0px 10px gray;
}

.profile{
text-align:center;
}

.profile img{
width:120px;
height:120px;
border-radius:50%;
border:3px solid blue;
}

h2{
color:blue;
}

table{
width:100%;
margin-top:20px;
border-collapse:collapse;
}

td{
padding:12px;
border-bottom:1px solid #ddd;
}

.button{
margin-top:20px;
text-align:center;
}

.button a{
text-decoration:none;
}

.button button{
padding:10px 20px;
margin:8px;
background:blue;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

.button button:hover{
background:#003399;
}

</style>

</head>

<body>

<div class="container">

<div class="profile">

<?php
if($row['photo']=="")
{
?>
<img src="images/user.png">
<?php
}
else
{
?>
<img src="images/<?php echo $row['photo']; ?>">
<?php
}
?>

<h2><?php echo $row['student_name']; ?></h2>

</div>

<table>

<tr>
<td><b>Enrollment No</b></td>
<td><?php echo $row['enrollment_no']; ?></td>
</tr>

<tr>
<td><b>Branch</b></td>
<td><?php echo $row['branch']; ?></td>
</tr>

<tr>
<td><b>Semester</b></td>
<td><?php echo $row['semester']; ?></td>
</tr>

<tr>
<td><b>Mobile</b></td>
<td><?php echo $row['mobile']; ?></td>
</tr>

</table>

<div class="button">

<a href="edit_profile.php">
<button>Edit Profile</button>
</a>

<a href="change_password.php">
<button>Change Password</button>
</a>

<a href="student_result.php">
<button>My Result</button>
</a>

<a href="logout.php">
<button>Logout</button>
</a>

</div>

</div>

</body>
</html>