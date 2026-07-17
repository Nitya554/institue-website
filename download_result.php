<?php
session_start();
include("db.php");
require "vendor/autoload.php";

use Dompdf\Dompdf;

$enrollment = $_SESSION['user'];

$sql = "SELECT * FROM student_results WHERE enrollment_no='$enrollment'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);
$html = '
<style>
body {
    font-family: DejaVu Sans, sans-serif;
    color: #333;
}

.header {
    text-align: center;
    padding: 10px;
    border-bottom: 2px solid #1e3c72;
}

.header h1 {
    margin: 0;
    color: #1e3c72;
}

.header h3 {
    margin: 5px 0;
    color: #555;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.table td {
    padding: 12px;
    border: 1px solid #ddd;
}

.table tr:nth-child(even) {
    background: #f9f9f9;
}

.label {
    font-weight: bold;
    background: #f1f5f9;
    width: 40%;
}

.result-pass {
    color: green;
    font-weight: bold;
}

.result-fail {
    color: red;
    font-weight: bold;
}

.footer {
    margin-top: 40px;
    text-align: center;
    font-size: 12px;
    color: #777;
}

.date {
    text-align: right;
    margin-top: 20px;
    font-size: 12px;
}
</style>

<div class="header">
    <h1>BrainWave Institute</h1>
    <h3>Official Student Result</h3>
</div>

<div class="date">
    Generated on: '.date("d M Y").'
</div>

<table class="table">

<tr>
    <td class="label">Enrollment No</td>
    <td>'.$row['enrollment_no'].'</td>
</tr>

<tr>
    <td class="label">Semester</td>
    <td>'.$row['semester'].'</td>
</tr>

<tr>
    <td class="label">SPI</td>
    <td>'.$row['spi'].'</td>
</tr>

<tr>
    <td class="label">CPI</td>
    <td>'.$row['cpi'].'</td>
</tr>

<tr>
    <td class="label">Final Result</td>
    <td class="'.($row['result']=="PASS" ? "result-pass" : "result-fail").'">
        '.$row['result'].'
    </td>
</tr>

</table>

<div class="footer">
    <p>This is a computer-generated result.<br>No signature required.</p>
    <p>© '.date("Y").' BrainWave Institute</p>
</div>
';

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper("A4","portrait");

$dompdf->render();

$dompdf->stream("Result.pdf", array("Attachment"=>true));
exit();
?>