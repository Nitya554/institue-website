<?php
include("db.php");

// Promote only students from Semester 1 to 7
$sql = "UPDATE students
SET semester = semester + 1
WHERE semester >= 1 AND semester < 8";

if(mysqli_query($conn,$sql))
{
    echo "<script>
    alert('All Students Promoted Successfully');
    window.location='admin_dashboard.php';
    </script>";
}
else
{
    echo "Error : ".mysqli_error($conn);
}
?>