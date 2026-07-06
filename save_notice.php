<?php

$conn=mysqli_connect("localhost","root","","brainwave_db");

$title=$_POST['title'];
$notice=$_POST['notice'];
$date=$_POST['notice_date'];

mysqli_query($conn,

"INSERT INTO notice_board(title,notice,notice_date)

VALUES('$title','$notice','$date')");

echo "<script>

alert('Notice Uploaded Successfully');

window.location='admin_dashboard.php';

</script>";

?>