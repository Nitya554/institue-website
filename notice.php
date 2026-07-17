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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BODY */
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e3c72);
}

/* HEADER */
.header{
    text-align:center;
    color:white;
    padding:30px;
}

.header h2{
    margin:0;
}

/* WRAPPER */
.wrapper{
    width:90%;
    max-width:900px;
    margin:auto;
}

/* NOTICE CARD */
.notice{
    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    transition:0.3s;
    position:relative;
}

/* HOVER EFFECT */
.notice:hover{
    transform:translateY(-5px);
}

/* TITLE */
.notice h3{
    margin:0 0 10px;
    color:#1e3c72;
}

/* TEXT */
.notice p{
    margin:10px 0;
    color:#444;
    line-height:1.5;
}

/* DATE */
.date{
    font-size:13px;
    color:#888;
}

/* NEW BADGE */
.badge{
    position:absolute;
    top:15px;
    right:15px;
    background:#ef4444;
    color:white;
    padding:4px 10px;
    font-size:12px;
    border-radius:20px;
}

/* ICON */
.icon{
    color:#2563eb;
    margin-right:8px;
}

/* EMPTY STATE */
.empty{
    text-align:center;
    color:white;
    margin-top:40px;
}

/* BACK BUTTON */
.back{
    text-align:center;
    margin:30px;
}

.back a{
    text-decoration:none;
    background:#2563eb;
    color:white;
    padding:10px 18px;
    border-radius:8px;
}

.back a:hover{
    background:#1e40af;
}

</style>

</head>

<body>

<!-- HEADER -->
<div class="header">
    <h2><i class="fas fa-bullhorn"></i> Notice Board</h2>
</div>

<div class="wrapper">

<?php
if(mysqli_num_rows($result) > 0){
$count = 0;

while($row=mysqli_fetch_assoc($result)){
$count++;
?>

<div class="notice">

<?php if($count <= 2){ ?>
<span class="badge">NEW</span>
<?php } ?>

<h3><i class="fas fa-file-alt icon"></i><?php echo $row['title']; ?></h3>

<p><?php echo $row['notice']; ?></p>

<p class="date">
<i class="fas fa-calendar-alt"></i>
<?php echo $row['notice_date']; ?>
</p>

</div>

<?php
}
}else{
?>

<div class="empty">
    <h3>No Notices Available</h3>
</div>

<?php } ?>

</div>

<!-- BACK -->
<div class="back">
    <a href="student_dashboard.php">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

</body>
</html>