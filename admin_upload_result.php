<!DOCTYPE html>
<html>
<head>
<title>Upload Result</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.box{
width:400px;
margin:80px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0px 0px 10px gray;
}

input{
width:100%;
padding:10px;
margin-top:15px;
margin-bottom:15px;
}

button{
width:100%;
padding:10px;
background:blue;
color:white;
border:none;
font-size:18px;
cursor:pointer;
}

</style>

</head>

<body>

<div class="box">

<h2 align="center">Upload Student Result</h2>

<form action="import_result.php" method="post" enctype="multipart/form-data">

<input type="file" name="excel" required>

<button type="submit" name="upload">
Upload Excel
</button>

</form>

</div>

</body>
</html>