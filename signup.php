<?php

$conn = new mysqli(
"localhost",
"root",
"",
"brainwave_db"
);

if(isset($_POST['name']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

    if($conn->query($sql))
    {
        echo "Signup Successful";
    }
    else
    {
        echo "Database Error";
    }
}
else
{
    echo "No Data Received";
}

?>