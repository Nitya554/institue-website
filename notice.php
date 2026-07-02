<?php

session_start();

if(!isset($_SESSION['user']))
{
header("Location:login.html");
exit();
}

$conn=mysqli_connect("localhost","root","","brainwave_db");

$result=mysqli_query($conn,"SELECT * FROM notice_board ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>

<title>Notice Board</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.notice{

width:80%;
margin:20px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 8px gray;
}

h2{
text-align:center;
color:#2563eb;
}

.date{
color:gray;
font-size:14px;
}

</style>

</head>

<body>

<h2>Notice Board</h2>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<div class="notice">

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['notice']; ?></p>

<p class="date">

<?php echo $row['notice_date']; ?>

</p>

</div>

<?php

}

?>

</body>
</html>

