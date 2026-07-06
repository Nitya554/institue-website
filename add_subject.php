<?php
include("db.php");

if(isset($_POST['save']))
{
    $stream=$_POST['stream'];
    $semester=$_POST['semester'];
    $subject=$_POST['subject'];

    $sql="INSERT INTO subjects(stream,semester,subject_name)
    VALUES('$stream','$semester','$subject')";

    mysqli_query($conn,$sql);

    echo "<script>alert('Subject Added Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Subject</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.box{
width:400px;
margin:50px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px gray;
}

input,select{
width:100%;
padding:10px;
margin-top:10px;
margin-bottom:15px;
}

button{
width:100%;
padding:10px;
background:blue;
color:white;
border:none;
font-size:18px;
}

</style>

</head>

<body>

<div class="box">

<h2 align="center">Add Subject</h2>

<form method="post">

<label>Stream</label>

<select name="stream">

<option value="CE">Computer Engineering</option>

<option value="IT">Information Technology</option>

<option value="AI">Artificial Intelligence</option>

<option value="ICT">ICT</option>

</select>

<label>Semester</label>

<select name="semester">

<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
<option>6</option>
<option>7</option>
<option>8</option>

</select>

<label>Subject Name</label>

<input type="text" name="subject" required>

<button name="save">Add Subject</button>

</form>

</div>

</body>
</html>