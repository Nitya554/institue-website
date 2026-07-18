<?php
session_start();
include("db.php");

$enrollment = $_SESSION['user'];

$student = mysqli_query($conn, "SELECT * FROM students WHERE enrollment_no='$enrollment'");

if (mysqli_num_rows($student) > 0) {

    $s = mysqli_fetch_assoc($student);

    $branch = $s['branch'];
    $semester = $s['semester'];

$result = mysqli_query($conn,
"SELECT * FROM timetable_pdf
WHERE LOWER(branch) = LOWER('$branch')
AND semester = '$semester'");

    $row = mysqli_fetch_assoc($result);

} else {
    die("Student record not found.");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>My Timetable</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BODY */
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e3c72);
}

/* WRAPPER */
.wrapper{
    width:90%;
    max-width:600px;
    margin:60px auto;
}

/* CARD */
.card{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 15px 30px rgba(0,0,0,0.3);
    text-align:center;
}

/* HEADER */
.header{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    color:white;
    padding:25px;
    border-radius:20px;
    text-align:center;
    margin-bottom:25px;
}

.header h2{
    margin:0;
}

/* INFO */
.info{
    margin:20px 0;
    font-size:16px;
}

.info span{
    font-weight:bold;
    color:#1e3c72;
}

/* BUTTONS */
.btn{
    display:inline-block;
    margin:10px;
    padding:12px 20px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    font-size:14px;
    transition:0.3s;
}

/* VIEW BUTTON */
.view{
    background: linear-gradient(to right, #2563eb, #1e40af);
}

/* DOWNLOAD BUTTON */
.download{
    background: linear-gradient(to right, #10b981, #059669);
}

/* HOVER EFFECT */
.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(0,0,0,0.3);
}

/* EMPTY STATE */
.empty{
    color:red;
    font-weight:600;
    margin-top:20px;
}

/* BACK BUTTON */
.back{
    margin-top:20px;
}

.back a{
    text-decoration:none;
    background:#6366f1;
    color:white;
    padding:10px 18px;
    border-radius:8px;
}

.back a:hover{
    background:#4f46e5;
}

</style>

</head>

<body>

<div class="wrapper">

<!-- HEADER -->
<div class="header">
    <h2><i class="fas fa-calendar-alt"></i> My Timetable</h2>
</div>

<!-- CARD -->
<div class="card">

<div class="info">
    <p><span>Branch:</span> <?php echo $branch; ?></p>
    <p><span>Semester:</span> <?php echo $semester; ?></p>
</div>

<?php if($row){ ?>

<a class="btn view"
href="timetable/<?php echo $row['pdf']; ?>"
target="_blank">
<i class="fas fa-eye"></i> View Timetable
</a>

<a class="btn download"
href="timetable/<?php echo $row['pdf']; ?>"
download>
<i class="fas fa-download"></i> Download
</a>

<?php } else { ?>

<p class="empty">
<i class="fas fa-exclamation-circle"></i><br><br>
No Timetable Uploaded
</p>

<?php } ?>

<div class="back">
    <a href="student_dashboard.php">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

</div>

</div>

</body>
</html>