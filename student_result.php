<?php
session_start();
include("db.php");

$enrollment = $_SESSION['user'];   // Student enrollment number

$sql = "SELECT * FROM student_results WHERE enrollment_no='$enrollment'";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>My Result</title>
</head>
<body>

<h2>My Result</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Semester</th>
    <th>SPI</th>
    <th>CPI</th>
    <th>Result</th>
</tr>
<a href="download_result.php">
    <button style="padding:10px 20px;background:blue;color:white;border:none;border-radius:5px;cursor:pointer;">
        Download PDF
    </button>
</a>
<?php
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>
    <td><?php echo $row['semester']; ?></td>
    <td><?php echo $row['spi']; ?></td>
    <td><?php echo $row['cpi']; ?></td>
    <td><?php echo $row['result']; ?></td>
</tr>

<?php
}
?>

</table>

</body>
</html>