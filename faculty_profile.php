<?php
session_start();
include("db.php");

$faculty_id = $_SESSION['user'];

$sql = "SELECT * FROM faculty WHERE faculty_id='$faculty_id'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

<title>Faculty Profile</title>

<style>

body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, #1e3c72, #2a5298);
    margin:0;
}

/* Main Card */
.container{
    width:90%;
    max-width:550px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
}

/* Profile Section */
.profile{
    text-align:center;
    margin-bottom:20px;
}

.profile img{
    width:120px;
    height:120px;
    border-radius:50%;
    border:4px solid #2563eb;
    margin-bottom:10px;
}

.profile h2{
    margin:5px 0;
    color:#1e3c72;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
}

td:first-child{
    font-weight:600;
    color:#555;
}

/* Buttons Section */
.button{
    margin-top:25px;
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:10px;
}

.button a{
    text-decoration:none;
}

/* Buttons */
.button button{
    padding:10px 18px;
    border:none;
    border-radius:8px;
    font-size:14px;
    cursor:pointer;
    color:white;
    transition:0.3s;
}

/* Different Button Colors */
.edit{
    background:#2563eb;
}

.password{
    background:#10b981;
}

.logout{
    background:#ef4444;
}

/* Hover Effects */
.button button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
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

<h2><?php echo $row['faculty_name']; ?></h2>

</div>

<table>

<tr>
<td><b>Faculty ID</b></td>
<td><?php echo $row['faculty_id']; ?></td>
</tr>

<tr>
<td><b>faculty_name</b></td>
<td><?php echo $row['faculty_name']; ?></td>
</tr>

<tr>
<td><b>designation</b></td>
<td><?php echo $row['designation']; ?></td>
</tr>

<tr>
<td><b>department</b></td>
<td><?php echo $row['department']; ?></td>
</tr>

<tr>
<td><b>	email</b></td>
<td><?php echo $row['email']; ?></td>
</tr>

<tr>
<td><b>mobile</b></td>
<td><?php echo $row['mobile']; ?></td>
</tr>
</table>

<div class="button">

<a href="edit_faculty_profile.php">
<button class="edit">Edit Profile</button>
</a>

<a href="change_faculty_password.php">
<button class="password">Change Password</button>
</a>

<a href="logout.php">
<button class="logout">Logout</button>
</a>

</div>

</div>

</body>
</html>