<?php

include("db.php");
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if(isset($_POST['upload']))
{
    $file = $_FILES['excel']['tmp_name'];

    $spreadsheet = IOFactory::load($file);

    $sheet = $spreadsheet->getActiveSheet()->toArray();

    foreach($sheet as $key=>$row)
    {
        if($key==0)
        {
            continue;
        }

        $enrollment=$row[0];
        $semester=$row[1];
        $spi=$row[2];
        $cpi=$row[3];
        $result=$row[4];

        mysqli_query($conn,"INSERT INTO student_results(enrollment_no,semester,spi,cpi,result)
        VALUES('$enrollment','$semester','$spi','$cpi','$result')");
    }

    echo "<script>
    alert('Results Uploaded Successfully');
    window.location='admin_dashboard.php';
    </script>";
}

?>