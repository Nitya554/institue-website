<?php
session_start();
include("db.php");

$enrollment = $_SESSION['user'];

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];
    $mobile = $_POST['mobile'];

    $photo = $_FILES['photo']['name'];

    if($photo!="")
    {
        move_uploaded_file($_FILES['photo']['tmp_name'],"images/".$photo);

        $sql="UPDATE students SET
        student_name='$name',
        branch='$branch',
        semester='$semester',
        mobile='$mobile',
        photo='$photo'
        WHERE enrollment_no='$enrollment'";
    }
    else
    {
        $sql="UPDATE students SET
        student_name='$name',
        branch='$branch',
        semester='$semester',
        mobile='$mobile'
        WHERE enrollment_no='$enrollment'";
    }

    mysqli_query($conn,$sql);

    echo "<script>
    alert('Profile Updated Successfully');
    window.location='student_profile.php';
    </script>";
}

$sql="SELECT * FROM students WHERE enrollment_no='$enrollment'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BODY */
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

/* CONTAINER */
.container{
    width:90%;
    max-width:500px;
    margin:50px auto;
}

/* CARD */
.card{
    background:white;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
    overflow:hidden;
}

/* HEADER */
.header{
    background: linear-gradient(to right, #1e3c72, #2a5298);
    color:white;
    text-align:center;
    padding:25px;
}

/* PROFILE IMAGE */
.profile-img{
    width:110px;
    height:110px;
    border-radius:50%;
    border:4px solid white;
    margin-top:-55px;
    object-fit:cover;
}

/* FORM */
.form{
    padding:25px;
}

/* INPUT GROUP */
.input-group{
    margin-bottom:15px;
}

.input-group label{
    font-weight:600;
    color:#333;
    display:block;
    margin-bottom:5px;
}

.input-group input,
.input-group select{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}

/* FOCUS EFFECT */
.input-group input:focus,
.input-group select:focus{
    border-color:#2563eb;
    box-shadow:0 0 5px rgba(37,99,235,0.3);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:white;
    font-size:15px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#1e40af;
}

/* BACK LINK */
.back{
    text-align:center;
    margin-top:10px;
}

.back a{
    text-decoration:none;
    color:#2563eb;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<!-- HEADER -->
<div class="header">
    <h2><i class="fas fa-user-edit"></i> Edit Profile</h2>
</div>

<!-- IMAGE -->
<div style="text-align:center;">
<?php
if($row['photo']==""){
?>
<img src="images/user.png" class="profile-img">
<?php
}else{
?>
<img src="images/<?php echo $row['photo']; ?>" class="profile-img">
<?php
}
?>
</div>

<!-- FORM -->
<div class="form">

<form method="post" enctype="multipart/form-data">

<div class="input-group">
<label>Name</label>
<input type="text" name="name" value="<?php echo $row['student_name']; ?>" required>
</div>

<div class="input-group">
<label>Branch</label>
<input type="text" name="branch" value="<?php echo $row['branch']; ?>" required>
</div>

<div class="input-group">
<label>Semester</label>
<input type="number" name="semester" value="<?php echo $row['semester']; ?>" required>
</div>

<div class="input-group">
<label>Mobile</label>
<input type="text" name="mobile" value="<?php echo $row['mobile']; ?>" required>
</div>

<div class="input-group">
<label>Upload Photo</label>
<input type="file" name="photo">
</div>

<button name="update"><i class="fas fa-save"></i> Update Profile</button>

</form>

<div class="back">
<a href="student_profile.php">⬅ Back to Profile</a>
</div>

</div>

</div>

</div>

</body>
</html>