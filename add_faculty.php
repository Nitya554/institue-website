<!DOCTYPE html>
<html>
<head>
<title>Add Faculty</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.box{
width:400px;
margin:80px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px gray;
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
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#1e40af;
}

</style>

</head>

<body>

<div class="box">

<h2 align="center">Add Faculty</h2>

<form action="save_faculty.php" method="POST">

<input
type="text"
name="faculty_id"
placeholder="Enter Faculty ID"
required>

<button type="submit">
Add Faculty
</button>

</form>

</div>

</body>
</html>