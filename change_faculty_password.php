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

/* BODY */
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, #1e3c72, #2a5298);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* CARD */
.box{
    width:100%;
    max-width:400px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    text-align:center;
}

/* TITLE */
.box h2{
    margin-bottom:20px;
    color:#1e293b;
}

/* INPUT GROUP */
.input-group{
    position:relative;
    margin-bottom:20px;
}

/* INPUT */
input{
    width:100%;
    padding:12px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
    transition:0.3s;
}

/* FOCUS */
input:focus{
    border-color:#2563eb;
    outline:none;
    box-shadow:0 0 6px rgba(37,99,235,0.4);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    margin-top:10px;
    background: linear-gradient(to right, #2563eb, #1e40af);
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

/* HOVER */
button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

/* EXTRA TEXT */
.note{
    font-size:12px;
    color:#64748b;
    margin-top:10px;
}

</style>

</head>

<body>

<div class="box">

<h2>🔐 Change Password</h2>

<form action="update_faculty_password.php" method="POST">

<div class="input-group">
<input
type="password"
name="new_password"
placeholder="Enter New Password"
required>
</div>

<button type="submit">
🚀 Update Password
</button>

</form>

<p class="note">Use a strong password for better security</p>

</div>

</body>

</html>