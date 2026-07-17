<?php
include("db.php");

$message = "";

if(isset($_POST['save']))
{
    $stream   = $_POST['stream'];
    $semester = $_POST['semester'];
    $subject  = $_POST['subject'];

    $sql="INSERT INTO subjects(stream,semester,subject_name)
    VALUES('$stream','$semester','$subject')";

    if(mysqli_query($conn,$sql)){
        $message = "Subject Added Successfully ✅";
    } else {
        $message = "Error adding subject ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Subject</title>

<style>

/* BODY */
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, #1e3c72, #2a5298);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* BOX */
.box{
    width:100%;
    max-width:420px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* TITLE */
.box h2{
    text-align:center;
    margin-bottom:20px;
    color:#1e293b;
}

/* LABEL */
label{
    font-size:14px;
    color:#475569;
}

/* INPUT + SELECT */
input, select{
    width:100%;
    padding:12px;
    margin-top:6px;
    margin-bottom:18px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:14px;
    transition:0.3s;
}

/* FOCUS EFFECT */
input:focus, select:focus{
    border-color:#2563eb;
    outline:none;
    box-shadow:0 0 6px rgba(37,99,235,0.4);
}

/* BUTTON */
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

/* MESSAGE */
.message{
    text-align:center;
    margin-bottom:15px;
    font-size:14px;
    color:green;
}

</style>

</head>

<body>

<div class="box">

<h2>📘 Add Subject</h2>

<?php if($message != ""){ ?>
    <div class="message"><?php echo $message; ?></div>
<?php } ?>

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
<input type="text" name="subject" placeholder="Enter subject name" required>

<button name="save">➕ Add Subject</button>

</form>

</div>

</body>
</html>