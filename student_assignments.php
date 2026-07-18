<?php
session_start();
include("db.php");

/* CHECK SESSION */
if(!isset($_SESSION['user'])){
    die("Please login first.");
}

$enrollment = $_SESSION['user'];

/* GET STUDENT DATA */
$student = mysqli_query($conn,"SELECT * FROM students WHERE enrollment_no='$enrollment'");

if(mysqli_num_rows($student) > 0){

    $s = mysqli_fetch_assoc($student);

    $branch = $s['branch'];
    $semester = $s['semester'];

}else{
    die("Student not found.");
}

/* CHECK IF VALUES ARE EMPTY */
if(empty($branch) || empty($semester)){
    die("Branch or Semester not set. Contact admin.");
}

/* GET ASSIGNMENTS */
$result = mysqli_query($conn,"SELECT * FROM assignments 
WHERE branch='$branch' AND semester='$semester'");

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>

<title>My Assignments</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BODY */
body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background: linear-gradient(135deg, #a9bdf0, #1e3c72);
}

/* WRAPPER */
.wrapper{
    width:90%;
    max-width:1000px;
    margin:50px auto;
}

/* HEADER */
.header{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    padding:25px;
    border-radius:20px;
    color:white;
    text-align:center;
    margin-bottom:25px;
}

/* CARD */
.card{
    background:white;
    border-radius:20px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1e3c72;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f1f5ff;
}

/* BUTTON */
.download{
    background: linear-gradient(to right, #2563eb, #1e40af);
    color:white;
    padding:8px 15px;
    border-radius:8px;
    text-decoration:none;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:30px;
    color:red;
}

</style>

</head>

<body>

<div class="wrapper">

<div class="header">
    <h2><i class="fas fa-file-alt"></i> My Assignments</h2>
    <p><?php echo $branch; ?> • Semester <?php echo $semester; ?></p>
</div>

<div class="card">

<table>

<tr>
<th>Title</th>
<th>Subject</th>
<th>Date</th>
<th>Download</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['upload_date']; ?></td>
<td>
<a class="download" 
href="assignments/<?php echo urlencode($row['file']); ?>" 
target="_blank">
<i class="fas fa-download"></i> Download
</a>
</td>
</tr>

<?php
    }

}else{
?>

<tr>
<td colspan="4" class="empty">
No Assignments Available
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>