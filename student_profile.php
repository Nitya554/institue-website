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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BODY */
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

/* CONTAINER */
.container{
    width:90%;
    max-width:600px;
    margin:40px auto;
}

/* CARD */
.card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

/* HEADER */
.header{
    background: linear-gradient(to right, #1e3c72, #2a5298);
    color:white;
    text-align:center;
    padding:30px 20px;
}

/* PROFILE IMAGE */
.profile-img{
    width:120px;
    height:120px;
    border-radius:50%;
    border:4px solid white;
    margin-top:-60px;
    object-fit:cover;
}

/* NAME */
.name{
    text-align:center;
    margin-top:10px;
}

.name h2{
    margin:5px 0;
    color:#1e3c72;
}

.name p{
    color:#777;
}

/* TABLE */
table{
    width:90%;
    margin:20px auto;
    border-collapse:collapse;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
}

td:first-child{
    font-weight:600;
    color:#555;
}

/* BUTTONS */
.buttons{
    text-align:center;
    padding:20px;
}

.buttons a{
    text-decoration:none;
}

.buttons button{
    padding:10px 18px;
    margin:8px;
    border:none;
    border-radius:8px;
    font-size:14px;
    cursor:pointer;
    color:white;
    transition:0.3s;
}

/* COLORS */
.edit{ background:#2563eb; }
.password{ background:#10b981; }
.result{ background:#f59e0b; }
.logout{ background:#ef4444; }

/* HOVER */
.buttons button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<!-- HEADER -->
<div class="header">
    <h2><i class="fas fa-user-graduate"></i> Student Profile</h2>
</div>

<!-- IMAGE -->
<div style="text-align:center;">
<?php
if($row['photo']==""){
?>
<img src="images/user.png" class="profile-img">
<?php
}else{
?>
<img src="images/<?php echo $row['photo']; ?>" class="profile-img">
<?php
}
?>
</div>

<!-- NAME -->
<div class="name">
    <h2><?php echo $row['student_name']; ?></h2>
    <p>Enrollment: <?php echo $row['enrollment_no']; ?></p>
</div>

<!-- DETAILS -->
<table>

<tr>
<td>Branch</td>
<td><?php echo $row['branch']; ?></td>
</tr>

<tr>
<td>Semester</td>
<td><?php echo $row['semester']; ?></td>
</tr>

<tr>
<td>Mobile</td>
<td><?php echo $row['mobile']; ?></td>
</tr>

</table>

<!-- BUTTONS -->
<div class="buttons">

<a href="edit_profile.php">
<button class="edit"><i class="fas fa-edit"></i> Edit Profile</button>
</a>

<a href="change_password.php">
<button class="password"><i class="fas fa-key"></i>change Password</button>
</a>

<a href="student_result.php">
<button class="result"><i class="fas fa-chart-line"></i> Result</button>
</a>

<a href="logout.php">
<button class="logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
</a>

</div>

</div>

</div>

</body>
</html>