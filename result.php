<?php

$conn = new mysqli(
"localhost",
"root",
"",
"brainwave_db"
);

if($conn->connect_error){
    die("Connection Failed");
}

$sql = "SELECT * FROM results";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<<<<<<< HEAD
<title>Student Result</title>
=======
<title>Student Results</title>
>>>>>>> 1db0ec488451f9d639d184aa441fbaeb4c60d1d5

<link rel="stylesheet" href="style.css">

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

h1{
    text-align:center;
    color:#2563eb;
}

.best-student{
    width:350px;
    margin:20px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
    text-align:center;
}

.best-student img{
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
}

.best-student h2{
    color:#2563eb;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    margin-top:30px;
}

table th{
    background:#2563eb;
    color:white;
    padding:12px;
}

table td{
    padding:10px;
    text-align:center;
    border:1px solid #ddd;
}

.student-photo{
    width:80px;
    height:80px;
    border-radius:50%;
    object-fit:cover;
}

.back-btn{
    display:block;
    width:200px;
    margin:20px auto;
    text-align:center;
    text-decoration:none;
    background:#2563eb;
    color:white;
    padding:12px;
    border-radius:8px;
}

.back-btn:hover{
    background:#1d4ed8;
}
.table-container{
    overflow-x:auto;
}


</style>

</head>
<body>

<h1>🏆 Best Student of the Year</h1>

<div class="table-container">
<table>

<tr>
<th>Photo</th>
<th>Name</th>
<th>Stream</th>
<th>SPI</th>
<th>CPI</th>
<th>Passing Year</th>
</tr>

<?php

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

echo "<tr>";

echo "<td>
<img src='".$row['student_photo']."'
class='student-photo'>
</td>";

echo "<td>".$row['student_name']."</td>";

echo "<td>".$row['stream']."</td>";

echo "<td>".$row['spi']."</td>";

echo "<td>".$row['cpi']."</td>";

echo "<td>".$row['passing_year']."</td>";

echo "</tr>";

}

}
else{

echo "<tr>
<td colspan='6'>No Results Found</td>
</tr>";

}

?>

</table>

<a href="index.html" class="back-btn">
🏠 Back to Home
</a>

</body>
</html>