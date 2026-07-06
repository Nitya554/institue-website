<?php
include("db.php");

if(isset($_POST['upload']))
{
    $branch=$_POST['branch'];
    $semester=$_POST['semester'];

   $pdf = $_FILES['pdf']['name'];
$tmp = $_FILES['pdf']['tmp_name'];

if(!is_dir("timetable"))
{
    mkdir("timetable");
}

move_uploaded_file($tmp,"timetable/".$pdf);

    mysqli_query($conn,"INSERT INTO timetable_pdf(branch,semester,pdf,upload_date)
VALUES('$branch','$semester','$pdf',CURDATE())");

    echo "<script>
    alert('Timetable Uploaded Successfully');
    window.location='upload_timetable.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Upload Timetable</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.container{
width:450px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px gray;
}

h2{
text-align:center;
color:blue;
}

select,input{
width:100%;
padding:10px;
margin-top:10px;
margin-bottom:15px;
}

button{
width:100%;
padding:12px;
background:blue;
color:white;
border:none;
cursor:pointer;
}

button:hover{
background:darkblue;
}

</style>

</head>

<body>

<div class="container">

<h2>Upload Timetable</h2>

<form method="post" enctype="multipart/form-data">

<label>Branch</label>

<select name="branch" required>
<option value="">Select Branch</option>
<option>computer science and engineering</option>
<option>information technology</option>
<option>artificial intelligence</option>
<option>mechanical engineering</option>
<option>civil engineering</option>
<option>electrical engineering</option>
</select>

<label>Semester</label>

<select name="semester" required>
<option value="">Select Semester</option>
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
<option>6</option>
<option>7</option>
<option>8</option>
</select>

<label>Select Timetable PDF</label>

<input type="file" name="pdf" accept=".pdf" required>

<button name="upload">Upload Timetable</button>

</form>

</div>

</body>
</html>