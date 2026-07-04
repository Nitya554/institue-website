<?php
include("db.php");

$subject = $_POST['subject'];
$date = $_POST['attendance_date'];

foreach($_POST['status'] as $enrollment => $status)
{
    $sql = "INSERT INTO attendance
    (enrollment_no,subject,attendance_date,status)
    VALUES
    ('$enrollment','$subject','$date','$status')";

    mysqli_query($conn,$sql);
}

echo "<script>
alert('Attendance Saved Successfully');
window.location='attendance.php';
</script>";
?>