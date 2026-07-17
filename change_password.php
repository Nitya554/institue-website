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
    max-width:420px;
    margin:80px auto;
}

/* CARD */
.card{
    background:white;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
    overflow:hidden;
}

/* HEADER */
.header{
    background: linear-gradient(to right, #1e3c72, #2a5298);
    color:white;
    text-align:center;
    padding:25px;
}

.header h2{
    margin:0;
}

/* FORM */
.form{
    padding:25px;
}

/* INPUT GROUP */
.input-group{
    position:relative;
    margin-bottom:20px;
}

.input-group i{
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    color:#888;
}

.input-group input{
    width:100%;
    padding:12px 12px 12px 40px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}

/* FOCUS EFFECT */
.input-group input:focus{
    border-color:#2563eb;
    box-shadow:0 0 6px rgba(37,99,235,0.3);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:white;
    font-size:15px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#1e40af;
}

/* BACK LINK */
.back{
    text-align:center;
    margin-top:15px;
}

.back a{
    text-decoration:none;
    color:#2563eb;
    font-size:14px;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<!-- HEADER -->
<div class="header">
    <h2><i class="fas fa-lock"></i> Change Password</h2>
</div>

<!-- FORM -->
<div class="form">

<form action="update_password.php" method="POST">

<div class="input-group">
    <i class="fas fa-key"></i>
    <input type="password" name="new_password" placeholder="Enter New Password" required>
</div>

<button>
    <i class="fas fa-save"></i> Update Password
</button>

</form>

<div class="back">
    <a href="student_profile.php">⬅ Back to Profile</a>
</div>

</div>

</div>

</div>

</body>

</html>