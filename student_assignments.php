<?php
session_start();
include("db.php");

$enrollment = $_SESSION['user'];

$student = mysqli_query($conn,"SELECT * FROM students WHERE enrollment_no='$enrollment'");
$s = mysqli_fetch_assoc($student);

$branch = $s['branch'];
$semester = $s['semester'];

$result = mysqli_query($conn,"SELECT * FROM assignments
WHERE branch='$branch' AND semester='$semester'");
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
    color:#333;
}

/* MAIN WRAPPER */
.wrapper{
    width:90%;
    max-width:1000px;
    margin:50px auto;
}

/* HEADER CARD */
.header{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    padding:25px;
    border-radius:20px;
    color:white;
    text-align:center;
    margin-bottom:25px;
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
}

.header h2{
    margin:0;
    font-weight:600;
}

.header p{
    margin-top:5px;
    opacity:0.9;
}

/* TABLE CARD */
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

/* HEAD */
th{
    background:#1e3c72;
    color:white;
    padding:14px;
    font-weight:500;
}

/* BODY */
td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

/* HOVER */
tr:hover{
    background:#f1f5ff;
    transition:0.3s;
}

/* DOWNLOAD BUTTON */
.download{
    background: linear-gradient(to right, #2563eb, #1e40af);
    color:white;
    padding:8px 16px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
    display:inline-block;
    transition:0.3s;
}

.download:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

/* EMPTY STATE */
.empty{
    text-align:center;
    padding:30px;
    color:#777;
    font-weight:500;
}

/* FOOTER BUTTON */
.footer{
    text-align:center;
    margin-top:20px;
}

.footer a{
    text-decoration:none;
    background:#10b981;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    transition:0.3s;
}

.footer a:hover{
    background:#059669;
}

</style>

</head>

<body>

<div class="wrapper">

<!-- HEADER -->
<div class="header">
    <h2><i class="fas fa-file-alt"></i> My Assignments</h2>
    <p><?php echo $branch; ?> • Semester <?php echo $semester; ?></p>
</div>

<!-- TABLE -->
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
while($row=mysqli_fetch_assoc($result)){ 
?>

<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['upload_date']; ?></td>
<td>
<a class="download" href="assignments/<?php echo $row['file']; ?>" download>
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
<i class="fas fa-folder-open"></i><br><br>
No Assignments Available
</td>
</tr>
<?php } ?>

</table>

</div>

<!-- FOOTER -->
<div class="footer">
    <a href="student_dashboard.php">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

</div>

</body>
</html>