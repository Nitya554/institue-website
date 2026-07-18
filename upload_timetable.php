<?php
include("db.php");

if(isset($_POST['upload']))
{
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];

    $file = $_FILES['pdf']['name'];
    $tmp = $_FILES['pdf']['tmp_name'];

    // Rename file to avoid duplicate
    $filename = time()."_".$file;

    // ✅ Correct folder name
    $target = "timetable/".$filename;

    if(move_uploaded_file($tmp, $target))
    {
        mysqli_query($conn, "INSERT INTO timetable_pdf(branch, semester, pdf)
        VALUES('$branch','$semester','$filename')");

        echo "<script>
        alert('Upload Successful');
        window.location='upload_timetable.php';
        </script>";
    }
    else
    {
        echo "<script>alert('Upload Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Timetable</title>

<style>
/* SAME YOUR DESIGN */
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:100%;
    max-width:450px;
    background: rgba(255,255,255,0.1);
    padding:30px;
    border-radius:15px;
    color:white;
}

h2{text-align:center;}

select,input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:8px;
}
</style>

</head>
<body>

<div class="container">

<h2>📅 Upload Timetable</h2>

<form method="post" enctype="multipart/form-data">

<label>Branch</label>
<select name="branch" required>
<option value="">Select Branch</option>
<option>Computer science and Engineering</option>
<option>civil Engineering</option>
<option>electrical Engineering</option>
<option>mechanical Engineering</option>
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

<label>Select PDF</label>
<input type="file" name="pdf" accept=".pdf" required>

<button name="upload">Upload</button>

</form>

</div>

</body>
</html>