<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.html");
    exit();
}
?>
<?php

$conn=mysqli_connect("localhost","root","","brainwave_db");

$subject=$_GET['subject'] ?? '';
$category=$_GET['category'] ?? '';

$sql = "SELECT * FROM study_materials
        WHERE LOWER(subject)=LOWER('$subject')
        AND LOWER(category)=LOWER('$category')";

$result=mysqli_query($conn,$sql);

echo "Rows Found : ".mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html>
<head>
<title>Study Materials</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2 class="page-title"><?php echo ucfirst($category); ?></h2>

<table class="material-table">

<tr>
    <th>Subject</th>
    <th>Title</th>
    <th>Open</th>
    <th>Download</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['subject']; ?></td>

<td><?php echo $row['title']; ?></td>

<td>
<a href="<?php echo $row['folder_path']; ?>" target="_blank">
Open PDF
</a>
</td>

<td>
<a href="<?php echo $row['folder_path']; ?>" download>
Download
</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>