<?php

$conn = new mysqli("localhost","root","","brainwave_db");

$result = $conn->query("SELECT * FROM results");

while($row = $result->fetch_assoc()){

echo "Email: ".$row['student_email']."<br>";
echo "SPI: ".$row['spi']."<br>";
echo "CPI: ".$row['cpi']."<br><hr>";

}

?>