<?php
session_start();
if(!isset($_SESSION["user"])) {
    header("Location:login.html");
    exit();
}

include("db.php");

$faculty_id = $_SESSION['user'];

/* FETCH FACULTY DATA */
$res = mysqli_query($conn,"SELECT * FROM faculty WHERE faculty_id='$faculty_id'");
$row = mysqli_fetch_assoc($res);
$recent_students = mysqli_query($conn,
"SELECT enrollment_no, student_name 
FROM students 
ORDER BY enrollment_no DESC 
LIMIT 5");
/* COUNTS */
$student_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM students"))['total'];
$notice_count  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM notice_board"))['total'];
$subject_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM study_materials"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Faculty Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BODY */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f7fe;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:linear-gradient(to bottom,#1e3c72,#2a5298);
    color:white;
    position:fixed;
    padding-top:20px;
}

.sidebar h2{
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    color:white;
    padding:12px 20px;
    text-decoration:none;
    margin:5px 10px;
    border-radius:10px;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

/* MAIN */
.main{
    margin-left:260px;
    padding:20px;
}

/* TOPBAR */
.topbar{
    display:flex;
    justify-content:flex-end;
    margin-bottom:20px;
}

/* BANNER */
.banner{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    padding:30px;
    border-radius:20px;
}

.banner h2{
    margin:0;
}

/* STATS */
.stats{
    display:flex;
    gap:20px;
    margin-top:25px;
    flex-wrap:wrap;
}

.stat-card{
    flex:1;
    min-width:180px;
    background:white;
    padding:20px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.stat-card i{
    font-size:30px;
    color:#2a5298;
    margin-bottom:10px;
}

.stat-card h3{
    margin:5px 0;
    color:#1e3c72;
}

.stat-card:hover{
    transform:translateY(-5px);
}

/* PROFILE CARD */
.profile-card{
    margin-top:30px;
    width:280px;
    background:white;
    padding:25px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.profile-card img{
    width:100px;
    height:100px;
    border-radius:50%;
    border:3px solid #2a5298;
    margin-bottom:10px;
}

.profile-card h3{
    margin:5px 0;
    color:#1e3c72;
}

.profile-card p{
    color:#555;
}

.profile-card span{
    font-size:13px;
    color:#777;
}

.profile-btn{
    display:inline-block;
    margin-top:10px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

/* FOOTER */
footer{
    margin-top:40px;
    text-align:center;
    padding:15px;
    background:#1e3c72;
    color:white;
    border-radius:10px;
}
/* TABLE BOX */
/* ROW LAYOUT */
.dashboard-row{
    display:flex;
    gap:25px;
    margin-top:30px;
    flex-wrap:wrap;
}

/* PROFILE CARD */
.profile-card{
    width:280px;
    background:white;
    padding:25px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

/* TABLE BOX */
.table-box{
    flex:1;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    overflow-x:auto;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2a5298;
    color:white;
    padding:12px;
}

td{
    padding:10px;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f4f7fe;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Brainwave</h2>

    <a href="index.html"><i class="fas fa-home"></i> Dashboard</a>
    <a href="faculty_profile.php"><i class="fas fa-user"></i> Profile</a>
    <a href="attendance.php"><i class="fas fa-clipboard-check"></i>student Attendance</a>
    <a href="admin_upload.php"><i class="fas fa-book"></i> Study Material</a>
    <a href="upload_assignment.php"><i class="fas fa-file-alt"></i>upload Assignments</a>
    <a href="upload_timetable.php"><i class="fas fa-calendar"></i>upload Timetable</a>
    <a href="upload_notice.php"><i class="fas fa-bullhorn"></i>upload  Notice</a>
    <a href="chatbot.html"><i class="fas fa-robot"></i> AI Chatbot</a>
    <a href="add_student.php"><i class="fas fa-user-plus"></i> Add Student</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        👤 Faculty Panel
    </div>

    <!-- BANNER -->
    <div class="banner">
        <h2>Welcome Back, <?php echo $row['faculty_name']; ?> 👋</h2>
        <p>Manage students, materials, and activities efficiently.</p>
    </div>

    <!-- STATS -->
    <div class="stats">

        <div class="stat-card">
            <i class="fas fa-users"></i>
            <h3><?php echo $student_count; ?></h3>
            <p>Total Students</p>
        </div>

        <div class="stat-card">
            <i class="fas fa-bullhorn"></i>
            <h3><?php echo $notice_count; ?></h3>
            <p>Total Notices</p>
        </div>

        <div class="stat-card">
            <i class="fas fa-book"></i>
            <h3><?php echo $subject_count; ?></h3>
            <p>Total Subjects</p>
        </div>

    </div>

 <div class="dashboard-row">

    <!-- PROFILE -->
    <div class="profile-card">
        <?php if($row['photo']==""){ ?>
            <img src="images/user.png">
        <?php } else { ?>
            <img src="images/<?php echo $row['photo']; ?>">
        <?php } ?>

        <h3><?php echo $row['faculty_name']; ?></h3>
        <p><?php echo $row['designation']; ?></p>
        <span><?php echo $row['department']; ?></span>

        <a href="faculty_profile.php" class="profile-btn">View Profile</a>
    </div>

    <!-- TABLE -->
    <div class="table-box">

        <h3>Recent Students</h3>

        <table>
            <tr>
                <th>Enrollment No</th>
                <th>Student Name</th>
            </tr>

            <?php while($s = mysqli_fetch_assoc($recent_students)) { ?>
            <tr>
                <td><?php echo $s['enrollment_no']; ?></td>
                <td><?php echo $s['student_name']; ?></td>
            </tr>
            <?php } ?>

        </table>

    </div>

</div>
    <!-- FOOTER -->
    <footer>
        © 2026 Brainwave Institute | Faculty Dashboard
    </footer>

</div>

</body>
</html>