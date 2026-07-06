<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>

body{

background:#2563eb;

display:flex;

justify-content:center;

align-items:center;

height:100vh;

font-family:Arial;

}

.box{

background:white;

width:350px;

padding:30px;

border-radius:10px;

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

cursor:pointer;

}

</style>

</head>

<body>

<div class="box">

<h2 align="center">

Admin Login

</h2>

<form action="admin_check.php" method="post">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button>

Login

</button>

</form>

</div>

</body>

</html>