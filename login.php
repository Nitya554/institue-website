<?php

$conn = new mysqli("localhost","root","","brainwave_db");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM students
WHERE email='$email'
AND password='$password'";

$result = $conn->query($sql);

if($result->num_rows > 0)
echo "
<script>
alert('Login Successful!');
window.location.href='index.html';
</script>";
else

echo "
<script>
alert('Invalid Email or Password');
window.location.href='login.html';
</script>
";


?>