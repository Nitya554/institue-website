
<?php
include('auth.php');

$conn = new mysqli(
"localhost",
"root",
"",
"brainwave_db"
);

if($conn->connect_error){
 die("Connection Failed");
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql =
"INSERT INTO contacts
(name,email,message)
VALUES
('$name','$email','$message')";

if($conn->query($sql)==TRUE)
echo "
<script>
alert('Message Sent Successfully!');
window.location.href='index.html';
</script>
";

else{

 echo "Error";

}

$conn->close();

?>