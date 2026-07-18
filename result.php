<?php

$conn = new mysqli("localhost","root","","brainwave_db");

if($conn->connect_error){
    die("Connection Failed");
}

$sql = "SELECT * FROM results ORDER BY cpi DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>Student Result</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
    font-family: "Segoe UI", sans-serif;
    background: linear-gradient(135deg, #0d6efd, #20c997);
    margin:0;
    padding:20px;
}

/* Heading */
h1{
    text-align:center;
    color:white;
    margin-bottom:20px;
}

/* Container */
.container{
    max-width:1200px;
    margin:auto;
}

/* Highlight Top Student */
.topper{
    background:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    margin-bottom:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    animation: fadeIn 1s ease;
}

.topper img{
    width:140px;
    height:140px;
    border-radius:50%;
    border:5px solid #0d6efd;
    object-fit:cover;
}

.topper h2{
    color:#0d6efd;
    margin:10px 0;
}

/* Table */
.table-box{
    background:white;
    border-radius:15px;
    padding:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

/* Header */
th{
    background:#0d6efd;
    color:white;
    padding:12px;
    font-size:15px;
}

/* Data */
td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #eee;
}

/* Row hover */
tr:hover{
    background:#f1f5ff;
    transition:0.3s;
}

/* Student image */
.student-photo{
    width:70px;
    height:70px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #0d6efd;
}

/* Back button */
.back-btn{
    display:block;
    width:220px;
    margin:30px auto;
    text-align:center;
    text-decoration:none;
    background:#0d6efd;
    color:white;
    padding:12px;
    border-radius:10px;
    font-size:16px;
    transition:0.3s;
}

.back-btn:hover{
    background:#084298;
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(-20px);}
    to{opacity:1; transform:translateY(0);}
}

/* Responsive */
@media(max-width:768px){
    .topper img{
        width:100px;
        height:100px;
    }
}

</style>

</head>
<body>

<div class="container">

<h1>🏆 Student Results Dashboard</h1>

<?php
/* Show Top Student */
if($result->num_rows > 0){
    $result->data_seek(0);
    $top = $result->fetch_assoc();
?>

<div class="topper">
    <img src="<?php echo $top['student_photo']; ?>">
    <h2><?php echo $top['student_name']; ?></h2>
    <p><b>Stream:</b> <?php echo $top['stream']; ?></p>
    <p><b>CPI:</b> <?php echo $top['cpi']; ?></p>
    <p><b>Passing Year:</b> <?php echo $top['passing_year']; ?></p>
</div>

<?php } ?>

<div class="table-box">

<table>

<tr>
<th>Photo</th>
<th>Name</th>
<th>Stream</th>
<th>SPI</th>
<th>CPI</th>
<th>Year</th>
</tr>

<?php

if($result->num_rows > 0){

    $result->data_seek(0);

    while($row = $result->fetch_assoc()){

        echo "<tr>";

        echo "<td>
        <img src='".$row['student_photo']."' class='student-photo'>
        </td>";

        echo "<td>".$row['student_name']."</td>";
        echo "<td>".$row['stream']."</td>";
        echo "<td>".$row['spi']."</td>";
        echo "<td>".$row['cpi']."</td>";
        echo "<td>".$row['passing_year']."</td>";

        echo "</tr>";
    }

}else{

echo "<tr>
<td colspan='6'>No Results Found</td>
</tr>";

}

?>

</table>

</div>

<a href="index.html" class="back-btn">🏠 Back to Home</a>

</div>

</body>
</html>