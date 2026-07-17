<?php
session_start();
include("db.php");

$enrollment = $_SESSION['user'];

$sql = "SELECT * FROM student_results WHERE enrollment_no='$enrollment'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Result</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BODY */
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

/* CONTAINER */
.container{
    width:90%;
    max-width:700px;
    margin:50px auto;
}

/* CARD */
.card{
    background:white;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
    overflow:hidden;
}

/* HEADER */
.header{
    background: linear-gradient(to right, #1e3c72, #2a5298);
    color:white;
    text-align:center;
    padding:25px;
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
    background:#f4f7ff;
}

/* RESULT COLORS */
.pass{
    color:green;
    font-weight:bold;
}

.fail{
    color:red;
    font-weight:bold;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin:20px;
    padding:12px 20px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:8px;
    transition:0.3s;
}

.btn:hover{
    background:#1e40af;
}

/* CENTER BUTTON */
.btn-container{
    text-align:center;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<!-- HEADER -->
<div class="header">
    <h2><i class="fas fa-chart-line"></i> My Result</h2>
</div>

<!-- TABLE -->
<table>

<tr>
    <th>Semester</th>
    <th>SPI</th>
    <th>CPI</th>
    <th>Result</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
    $resultClass = ($row['result']=="PASS") ? "pass" : "fail";
?>

<tr>
    <td><?php echo $row['semester']; ?></td>
    <td><?php echo $row['spi']; ?></td>
    <td><?php echo $row['cpi']; ?></td>
    <td class="<?php echo $resultClass; ?>">
        <?php echo $row['result']; ?>
    </td>
</tr>

<?php } ?>

</table>

<!-- BUTTON -->
<div class="btn-container">
    <a href="download_result.php" class="btn">
        <i class="fas fa-download"></i> Download PDF
    </a>
</div>

</div>

</div>

</body>
</html>