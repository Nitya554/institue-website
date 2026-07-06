<!DOCTYPE html>
<html>
<head>
<title>Upload Notice</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.box{
width:500px;
margin:50px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px gray;
}

input,textarea{
width:100%;
padding:10px;
margin-top:10px;
margin-bottom:15px;
box-sizing:border-box;
}

button{
width:100%;
padding:10px;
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

<h2 align="center">Upload Notice</h2>

<form action="save_notice.php" method="POST">

<label>Notice Title</label>

<input type="text" name="title" required>

<label>Notice</label>

<textarea name="notice" rows="6" required></textarea>

<label>Date</label>

<input type="date" name="notice_date" required>

<button type="submit">
Upload Notice
</button>

</form>

</div>

</body>
</html>