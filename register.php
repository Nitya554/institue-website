<?php

$conn = new mysqli("localhost","root","","brainwave_db");

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO students(fullname,email,password)
VALUES('$fullname','$email','$password')";

if($conn->query($sql))

// Save data code here

echo "
<script>
alert('Registration Successful!');
window.location.href='index.html';
</script>
";
else{
    echo "Error";
}

?>