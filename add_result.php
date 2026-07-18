<?php

$conn = new mysqli("localhost","root","","brainwave_db");

if($conn->connect_error){
    die("Connection Failed");
}

/* CHECK FORM SUBMIT */
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $stream = $_POST['stream'];
    $spi = $_POST['spi'];
    $cpi = $_POST['cpi'];
    $year = $_POST['year'];

    /* IMAGE */
    $photo = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];

    $folder = "images/".$photo;

    if(move_uploaded_file($tmp, $folder)){

        $sql = "INSERT INTO results 
        (student_name, student_photo, stream, spi, cpi, passing_year)
        VALUES
        ('$name','$folder','$stream','$spi','$cpi','$year')";

        if($conn->query($sql)){
            echo "<script>
            alert('Student Added Successfully!');
            window.location.href='result.php';
            </script>";
        }else{
            echo "Database Error: ".$conn->error;
        }

    }else{
        echo "Image Upload Failed";
    }

}else{
    echo "Please submit form properly";
}

$conn->close();
?>