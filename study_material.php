<?php

$conn = mysqli_connect("localhost","root","","brainwave_db");

$subject = $_GET['subject'];
$category = $_GET['category'];

$sql = "SELECT * FROM study_materials
        WHERE subject='$subject'
        AND category='$category'";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Study Materials</title>
</head>
<body>

<h2><?php echo ucfirst($category); ?></h2>

<table border="1" cellpadding="10">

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