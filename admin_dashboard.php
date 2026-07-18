<?php
session_start();
include("db.php");

// TOTAL COUNTS
$total_students = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));
$total_faculty = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM faculty"));
$total_notice = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM notice_board"));
$total_material = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM study_materials"));
// RECENT (LAST 2 DAYS)
$recent_students = mysqli_query($conn,
"SELECT * FROM students 
 WHERE created_at >= NOW() - INTERVAL 2 DAY 
 AND student_name IS NOT NULL 
 AND student_name != '' 
 ORDER BY created_at DESC");

$recent_faculty = mysqli_query($conn,
"SELECT * FROM faculty 
 WHERE created_at >= NOW() - INTERVAL 2 DAY 
 AND faculty_name IS NOT NULL 
 AND faculty_name != '' 
 ORDER BY created_at DESC");
?>
<?php


if(!isset($_SESSION['user'])) {
    header("Location:login.html");
    exit();
}

if($_SESSION['role']!="admin") {
    header("Location:index.html");
    exit();
}

// Optional (if you store admin name in session)
$admin_name = $_SESSION["admin_name"] ?? "Admin";
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f4f7fe;
}

/* Sidebar */
.sidebar {
    width: 240px;
    height: 100vh;
    background: linear-gradient(to bottom, #1e3c72, #2a5298);
    color: white;
    position: fixed;
    padding-top: 20px;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 10px;
    margin: 5px 10px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

/* Main */
.main {
    margin-left: 260px;
    padding: 20px;
}

/* Topbar */
.topbar {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    margin-bottom: 20px;
}

.top-icons {
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: 18px;
}

/* Banner */
.banner {
    background: linear-gradient(to right, #1e3c72, #2a5298);
    color: white;
    padding: 30px;
    border-radius: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Cards */
.cards {
    margin-top: 30px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    text-decoration: none;
    color: black;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card i {
    font-size: 30px;
    margin-bottom: 10px;
    color: #2a5298;
}

.card:hover {
    transform: translateY(-5px);
}
.stats {
    display: flex;
    gap: 20px;
    margin-top: 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    width: 200px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.activity-box {
    background: white;
    padding: 20px;
    border-radius: 15px;
    margin-top: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-text b {
    display: block;
    font-size: 15px;
}

.activity-text p {
    margin: 0;
    font-size: 12px;
    color: gray;
}

.dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.blue { background: #3b82f6; }
.green { background: #10b981; }
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-top: 20px;
}
.footer {
    margin-top: 30px;
    padding: 15px;
    text-align: center;
    background: #1e3c72;
    color: white;
    border-radius: 10px;
}
</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Brainwave</h2>

    <a href="index.html"><i class="fas fa-home"></i> Dashboard</a>
    <a href="add_student.php"><i class="fas fa-user-plus"></i> Add Student</a>
    <a href="add_faculty.php"><i class="fas fa-user-tie"></i> Add Faculty</a>
    <a href="view_students.php"><i class="fas fa-users"></i> View Students</a>
    <a href="view_faculty.php"><i class="fas fa-chalkboard-teacher"></i> View Faculty</a>
    <a href="admin_upload.php"><i class="fas fa-book"></i> Study Material</a>
    <a href="upload_notice.php"><i class="fas fa-bullhorn"></i> Notice</a>
    <a href="admin_upload_result.php"><i class="fas fa-file"></i> Upload Result</a>
    <a href="add_result.html"><i class="fas fa-file"></i>Add topper</a>
    <a href="promote_students.php"><i class="fas fa-arrow-up"></i> Promote Students</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">
        <div class="top-icons">
         
            <span>👤 <?php echo $admin_name; ?></span>
        </div>
    </div>

    <!-- Banner -->
    <div class="banner">
        <div>
            <h2>Welcome Back, Admin!</h2>
            <p>Manage your entire system efficiently.</p>
        </div>
    </div>

   
<div class="stats">

    <div class="card">
        <h2><?php echo $total_students; ?></h2>
        <p>Total Students</p>
    </div>

    <div class="card">
        <h2><?php echo $total_faculty; ?></h2>
        <p>Total Faculty</p>
    </div>

    <div class="card">
        <h2><?php echo $total_material; ?></h2>
        <p>Study Material</p>
    </div>

    <div class="card">
        <h2><?php echo $total_notice; ?></h2>
        <p>Notices</p>
    </div>

</div>

<div class="activity-box">

<h3>Recent Activity</h3>

<?php
while($row = mysqli_fetch_assoc($recent_students)){
    $name = $row['student_name'] ?? 'Student';

    echo '
    <div class="activity-item">
        <span class="dot blue"></span>
        <div class="activity-text">
            <b>New student '.$name.'</b>
            <p>Recently added</p>
        </div>
    </div>
    ';
}

while($row = mysqli_fetch_assoc($recent_faculty)){
    $name = $row['faculty_name'] ?? 'Faculty';

    echo '
    <div class="activity-item">
        <span class="dot green"></span>
        <div class="activity-text">
            <b>Faculty '.$name.'</b>
            <p>Joined recently</p>
        </div>
    </div>
    ';
}
?>

</div>
</div>
<div class="footer">
    © <?php echo date("Y"); ?> Brainwave Admin Panel | All Rights Reserved
</div>
</body>
</html>