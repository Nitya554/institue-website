<?php
session_start();
include("db.php");

if(!isset($_SESSION['user']))
{
    header("Location: login.html");
    exit();
}

$user = $_SESSION['user'];

/* STUDENT DATA */
$student_q = mysqli_query($conn,"SELECT * FROM students WHERE enrollment_no='$user'");
$student = mysqli_fetch_assoc($student_q);

/* RESULT DATA */
$result_q = mysqli_query($conn,"SELECT * FROM student_results WHERE enrollment_no='$user'");

/* LAST 5 NOTICES */
$notice_q = mysqli_query($conn,"SELECT * FROM notice_board ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

/* ===== BODY ===== */
/* ===== BODY ===== */
body{
    margin:0;
    font-family:Poppins;
    background:#f1f5f9;   /* light background */
    color:#1e293b;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:230px;
    height:100vh;
    background:#2563eb;   /* blue sidebar */
    position:fixed;
}

.logo{
    padding:20px;
    text-align:center;
    color:white;
}

/* MENU */
.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li{
    padding:15px 20px;
    transition:0.3s;
}

.sidebar ul li a{
    color:white;
    text-decoration:none;
    display:block;
    font-size:10000px;
    font-weight:bold;
}

/* ACTIVE + HOVER */
.sidebar ul li:hover,
.sidebar ul li.active{
    background:white;
    color:#1e3c72;
}

.sidebar ul li:hover a,
.sidebar ul li.active a{
    color:#1e3c72;
    font-weight: 700;
}

/* ===== MAIN ===== */
.main{
    margin-left:230px;
    padding:20px;
}

/* ===== TOPBAR ===== */
.topbar{
    display:flex;
    justify-content:flex-end;
    gap:20px;
    background:white;
    padding:10px 20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

/* ===== BANNER ===== */
.banner{
    margin-top:20px;
    background:linear-gradient(135deg,#2563eb,#1e40af);
    padding:30px;
    border-radius:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:white;
}

.banner img{
    width:120px;
}

/* ===== CARD SECTION ===== */
.section{
    margin-top:30px;
    background:white;   /* white cards */
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

th,td{
    padding:12px;
    text-align:center;
}

th{
    background:#2563eb;
    color:white;
}

td{
    background:#f8fafc;
}

tr:hover td{
    background:#e2e8f0;
}

/* ===== NOTICE ===== */
.notice{
    padding:12px;
    border-bottom:1px solid #e2e8f0;
}

/* ===== PROFILE ===== */
.profile-box{
    display:flex;
    gap:20px;
    align-items:center;
}

/* ===== FOOTER ===== */
.footer{
    margin-top:30px;
    text-align:center;
    color:#64748b;
    font-size:14px;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<div class="logo">
<h2>Brainwave</h2>
</div>

<ul>

            <li class="active">Dashboard</li>
            <li onclick="location.href='student_profile.php'">Profile</li>
            <li onclick="location.href='student_result.php'">Result</li>
            <li onclick="location.href='my_attendance.php'">Attendance</li>
            <li onclick="location.href='study_material.html'">Study Material</li>
            <li onclick="location.href='student_assignments.php'">Assignments</li>
            <li onclick="location.href='student_timetable.php'">Timetable</li>
            <li onclick="location.href='notice.php'">Notice Board</li>
            <li onclick="location.href='chatbot.html'">AI Chatbot</li>
            <li onclick="location.href='logout.php'">Logout</li>
        </ul>

</div>

<!-- MAIN -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">
<i class="fa fa-bell"></i>
<i class="fa fa-envelope"></i>
<span><?php echo $user; ?></span>
</div>

<!-- BANNER -->
<div class="banner">
<div>
<h1>Welcome Back!</h1>
<p>Education is the passport to the future.</p>
</div>
<img src="images/symbol.jpg">
</div>

<!-- PROFILE -->
<div class="section">
<h2>👤 My Profile</h2>

<div class="profile-box">
<div>
<p><b>Name:</b> <?php echo $student['student_name']; ?></p>
<p><b>Enrollment:</b> <?php echo $student['enrollment_no']; ?></p>
<p><b>Branch:</b> <?php echo $student['branch']; ?></p>
</div>
</div>
</div>

<!-- RESULT -->
<div class="section">
<h2>📊 My Result</h2>

<table>
<tr>
<th>Semester</th>
<th>SPI</th>
<th>CPI</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result_q)) { ?>
<tr>
<td><?php echo $row['semester']; ?></td>
<td><?php echo $row['spi']; ?></td>
<td><?php echo $row['cpi']; ?></td>
</tr>
<?php } ?>

</table>
</div>

<!-- NOTICE -->
<div class="section">
<h2>📢 Latest Notices</h2>

<?php while($n=mysqli_fetch_assoc($notice_q)) { ?>
<div class="notice">
<?php echo $n['title']; ?>
</div>
<?php } ?>

</div>

<!-- FOOTER -->
<div class="footer">
© 2026 Brainwave Institute | Student Portal
</div>

</div>

</body>
</html>