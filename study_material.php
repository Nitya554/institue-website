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
$search = "";

if(isset($_GET['search']))
{
    $search = $_GET['search'];
}

$sql = "SELECT * FROM study_materials
        WHERE LOWER(subject)=LOWER('$subject')
        AND LOWER(category)=LOWER('$category')
        AND LOWER(title) LIKE LOWER('%$search%')";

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
<form method="GET">

<input type="hidden" name="branch" value="<?php echo $_GET['branch']; ?>">

<input type="hidden" name="semester" value="<?php echo $_GET['semester']; ?>">

<input type="hidden" name="subject" value="<?php echo $subject; ?>">

<input type="hidden" name="category" value="<?php echo $category; ?>">

<input
type="text"
name="search"
placeholder="Search Study Material..."
value="<?php echo $search; ?>">

<button type="submit">
Search
</button>

</form>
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