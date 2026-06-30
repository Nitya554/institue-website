<?php

$branch=$_GET['branch'];
$semester=$_GET['semester'];
$subject=$_GET['subject'];

?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $subject; ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1><?php echo $subject; ?></h1>

<div class="card-container">

<a class="card"
href="study_material.php?branch=<?php echo $branch; ?>&semester=<?php echo $semester; ?>&subject=<?php echo $subject; ?>&category=notes">
Notes
</a>

<a class="card"
href="study_material.php?branch=<?php echo $branch; ?>&semester=<?php echo $semester; ?>&subject=<?php echo $subject; ?>&category=syllabus">
Syllabus
</a>

<a class="card"
href="study_material.php?branch=<?php echo $branch; ?>&semester=<?php echo $semester; ?>&subject=<?php echo $subject; ?>&category=gtu_paper">
GTU Papers
</a>

<a class="card"
href="study_material.php?branch=<?php echo $branch; ?>&semester=<?php echo $semester; ?>&subject=<?php echo $subject; ?>&category=practical">
Practicals
</a>

</div>

</body>
</html>