<?php
include('auth.php');
$conn = new mysqli(
"localhost",
"root",
"",
"brainwave_db"
);

$result =
$conn->query(
"SELECT * FROM notices"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Notice Board</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<h1 style="text-align:center;color:white;">
📢 Notice Board
</h1>

<div class="notice-board">

<?php

while($row=$result->fetch_assoc()){

echo "
<div class='notice-card'>

<h2>".$row['title']."</h2>

<p>".$row['description']."</p>

</div>
";

}

?>

</div>

</body>
</html>