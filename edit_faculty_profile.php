<?php
session_start();
include("db.php");

$faculty_id = $_SESSION['user'];

if(isset($_POST['update']))
{
    $faculty_name = $_POST['faculty_name'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];

    $photo = $_FILES['photo']['name'];

    if($photo!="")
    {
        move_uploaded_file($_FILES['photo']['tmp_name'],"images/".$photo);

        $sql="UPDATE faculty SET
        faculty_name='$faculty_name',
        department='$department',
        designation='$designation',
        email='$email',
        mobile='$mobile',
        photo='$photo'
        WHERE faculty_id='$faculty_id'";
    }
    else
    {
        $sql="UPDATE faculty SET
        faculty_name='$faculty_name',
        department='$department',
        designation='$designation',
        email='$email',
        mobile='$mobile'
        WHERE faculty_id='$faculty_id'";
    }

    mysqli_query($conn,$sql);

    echo "<script>
    alert('Profile Updated Successfully');
    window.location='faculty_profile.php';
    </script>";
}

$result=mysqli_query($conn,"SELECT * FROM faculty WHERE faculty_id='$faculty_id'");
$row=mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Faculty Profile</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
}

.container{
    width:450px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:blue;
}

img{
    width:120px;
    height:120px;
    border-radius:50%;
    display:block;
    margin:auto;
    margin-bottom:20px;
    border:3px solid blue;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
}

button{
    width:100%;
    padding:12px;
    background:blue;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:darkblue;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Faculty Profile</h2>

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

<input type="text" name="faculty_name"
value="<?php echo $row['faculty_name']; ?>"
placeholder="Faculty Name" required>

<input type="text" name="department"
value="<?php echo $row['department']; ?>"
placeholder="Department" required>

<input type="text" name="designation"
value="<?php echo $row['designation']; ?>"
placeholder="Designation" required>

<input type="email" name="email"
value="<?php echo $row['email']; ?>"
placeholder="Email" required>

<input type="text" name="mobile"
value="<?php echo $row['mobile']; ?>"
placeholder="Mobile" required>

<label>Upload Photo</label>

<input type="file" name="photo">

<button name="update">Update Profile</button>

</form>

</div>

</body>
</html>