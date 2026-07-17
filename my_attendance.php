<?php
session_start();
include("db.php");

$enrollment = $_SESSION['user'];

$sql = "SELECT * FROM attendance
WHERE enrollment_no='$enrollment'
ORDER BY attendance_date DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Attendance</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BODY */
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e3c72);
}

/* CONTAINER */
.wrapper{
    width:90%;
    max-width:900px;
    margin:50px auto;
}

/* HEADER */
.header{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    color:white;
    padding:25px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
    margin-bottom:25px;
}

.header h2{
    margin:0;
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
    padding:14px;
}

td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f1f5ff;
}

/* STATUS BADGES */
.present{
    background:#10b981;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
}

.absent{
    background:#ef4444;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:25px;
    color:#777;
}

/* FOOTER BUTTON */
.footer{
    text-align:center;
    margin-top:20px;
}

.footer a{
    text-decoration:none;
    background:#2563eb;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    transition:0.3s;
}

.footer a:hover{
    background:#1e40af;
}

</style>

</head>

<body>

<div class="wrapper">

<!-- HEADER -->
<div class="header">
    <h2><i class="fas fa-calendar-check"></i> My Attendance</h2>
</div>

<!-- TABLE CARD -->
<div class="card">

<table>

<tr>
<th>Date</th>
<th>Subject</th>
<th>Status</th>
</tr>

<?php 
if(mysqli_num_rows($result) > 0){
while($row=mysqli_fetch_assoc($result)){ 

$statusClass = ($row['status']=="Present") ? "present" : "absent";
?>

<tr>

<td><?php echo $row['attendance_date']; ?></td>

<td><?php echo $row['subject']; ?></td>

<td>
<span class="<?php echo $statusClass; ?>">
<?php echo $row['status']; ?>
</span>
</td>

</tr>

<?php 
}
}else{
?>

<tr>
<td colspan="3" class="empty">
<i class="fas fa-info-circle"></i><br><br>
No Attendance Records Found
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