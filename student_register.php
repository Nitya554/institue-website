<!DOCTYPE html>
<html>
<head>
<title>Student Registration</title>

<style>

body{
background:#0d6efd;
font-family:Arial;
}

.box{
width:400px;
margin:80px auto;
background:white;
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
background:#0d6efd;
color:white;
border:none;
cursor:pointer;
}

h2{
text-align:center;
color:#0d6efd;
}

</style>

</head>

<body>

<div class="box">

<h2>Student Registration</h2>

<form action="student_register_save.php" method="POST">

<input
type="text"
name="enrollment_no"
placeholder="Enrollment Number"
required>

<input
type="text"
name="student_name"
placeholder="Student Name"
required>

<input
type="password"
name="password"
placeholder="Create Password"
required>

<button>
Register
</button>

</form>

</div>

</body>
</html>