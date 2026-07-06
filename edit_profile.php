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

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.box{
width:450px;
margin:40px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0px 0px 10px gray;
}

input{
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

img{
width:120px;
height:120px;
border-radius:50%;
display:block;
margin:auto;
margin-bottom:15px;
}

</style>

</head>

<body>

<div class="box">

<?php
if($row['photo']=="")
{
?>
<img src="images/user.png">
<?php
}
else
{
?>
<img src="images/<?php echo $row['photo']; ?>">
<?php
}
?>

<form method="post" enctype="multipart/form-data">

<input type="text" name="name" value="<?php echo $row['student_name']; ?>" placeholder="Name">

<input type="text" name="branch" value="<?php echo $row['branch']; ?>" placeholder="Branch">

<input type="number" name="semester" value="<?php echo $row['semester']; ?>" placeholder="Semester">

<input type="text" name="mobile" value="<?php echo $row['mobile']; ?>" placeholder="Mobile">

<input type="file" name="photo">

<button name="update">Update Profile</button>

</form>

</div>

</body>
</html>