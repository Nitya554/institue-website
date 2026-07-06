<?php
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$course = $_POST['course'];

$servername="localhost";
$username="root";
$password="";
$dbname="brainwave_db";
$conn =new mysqli('localhost','root','','brainwave_db');

if ($conn->connect_error)
{
    die('connection failed:'.$conn->connect_error);
}else{
    $stmt=$conn->prepare("INSERT INTO admissions (name, email, phone, course) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $course);
    $stmt->execute();
    echo "New record inserted successfully";
    $stmt->close();
    $conn->close();
}
?>