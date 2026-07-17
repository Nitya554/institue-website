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
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, #1e3c72, #2a5298);
    margin:0;
}

/* Card Container */
.container{
    width:90%;
    max-width:480px;
    margin:50px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
}

/* Title */
h2{
    text-align:center;
    color:#1e3c72;
    margin-bottom:20px;
}

/* Profile Image */
.profile-img{
    display:block;
    margin:0 auto 20px;
    width:120px;
    height:120px;
    border-radius:50%;
    border:4px solid #2563eb;
    object-fit:cover;
}

/* Inputs */
input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:8px;
    transition:0.3s;
}

/* Focus effect */
input:focus{
    border-color:#2563eb;
    outline:none;
    box-shadow:0 0 6px rgba(37,99,235,0.4);
}

/* File input */
input[type="file"]{
    border:none;
}

/* Label */
label{
    font-size:14px;
    color:#555;
}

/* Button */
button{
    width:100%;
    padding:12px;
    background: linear-gradient(to right, #2563eb, #1e40af);
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}
</style>

</head>

<body>

<div class="container">

<h2>Edit Faculty Profile</h2>

<?php
$img = ($row['photo']=="") ? "images/user.png" : "images/".$row['photo'];
?>
<img src="<?php echo $img; ?>" class="profile-img">

<form method="post" enctype="multipart/form-data">

<input type="text" name="faculty_name"
value="<?php echo $row['faculty_name']; ?>"
placeholder="Faculty Faculty Name" required>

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