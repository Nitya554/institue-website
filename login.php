<?php

session_start();

$conn = new mysqli(
"localhost",
"root",
"",
"brainwave_db"
);

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "
SELECT *
FROM users
WHERE email='$email'
AND password='$password'
";

$result = $conn->query($sql);

if($result->num_rows > 0)
{
    $row = $result->fetch_assoc();

    $_SESSION['user'] = $email;

    echo json_encode([
        "status" => "success",
        "name" => $row['name']
    ]);
}
else
{
    echo json_encode([
        "status" => "error"
    ]);
}
?>