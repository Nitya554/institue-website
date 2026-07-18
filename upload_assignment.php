<?php
include("db.php");

if(isset($_POST['upload']))
{
    $title=$_POST['title'];
    $subject=$_POST['subject'];
    $semester=$_POST['semester'];
    $branch=$_POST['branch'];

   $file = time() . "_" . $_FILES['pdf']['name'];

$tmp = $_FILES['pdf']['tmp_name'];

move_uploaded_file($tmp, "assignments/" . $file);

    mysqli_query($conn,"INSERT INTO assignments(title,subject,semester,branch,file,upload_date)
    VALUES('$title','$subject','$semester','$branch','$file',CURDATE())");

    echo "<script>
    alert('Assignment Uploaded Successfully');
    window.location='upload_assignment.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Assignment</title>
<style>
    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:linear-gradient(135deg,#151e56,#164782);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    width:450px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.3);
}

h2{
    text-align:center;
    color:#0d6efd;
    margin-bottom:25px;
}

label{
    display:block;
    margin-top:15px;
    margin-bottom:5px;
    font-weight:bold;
    color:#333;
}

input[type="text"],
input[type="number"],
select{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    font-size:15px;
}

input[type="text"]:focus,
input[type="number"]:focus,
select:focus{
    border-color:#0d6efd;
    box-shadow:0 0 5px rgba(13,110,253,.5);
}

input[type="file"]{
    width:100%;
    margin-top:8px;
}

button{
    width:100%;
    margin-top:25px;
    padding:12px;
    background:#0d6efd;
    color:white;
    border:none;
    border-radius:8px;
    font-size:17px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#084298;
    transform:scale(1.03);
}
    </style>
</head>

<body>

<div class="container">

<h2>📚 Upload Assignment</h2>

<form method="post" enctype="multipart/form-data">

<label>Title</label>
<input type="text" name="title" required>

<label>Subject</label>
<input type="text" name="subject" required>

<label>Branch</label>
<input type="text" name="branch" required>

<label>Semester</label>
<input type="number" name="semester" required>

<label>Select PDF</label>
<input type="file" name="pdf" accept=".pdf" required>

<button type="submit" name="upload">
Upload Assignment
</button>

</form>

</div>

</body>
</html>