<?php

$conn=mysqli_connect("localhost","root","","brainwave_db");

$category=$_GET['category'];

$sql="SELECT * FROM study_materials
WHERE subject='system software'
AND category='$category'";

$result=mysqli_query($conn,$sql);

?><!DOCTYPE html><html>
<head>
<title>System Software</title><style>

body{
    font-family:Arial;
    background:#f4f6f9;
    padding:20px;
}

h2{
    text-align:center;
    color:#2563eb;
}

.card{
    background:white;
    padding:20px;
    margin:15px auto;
    max-width:700px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.btn{
    display:inline-block;
    padding:10px 15px;
    text-decoration:none;
    color:white;
    border-radius:6px;
    margin-right:10px;
}

.open{
    background:#2563eb;
}

.download{
    background:#16a34a;
}

</style></head>
<body><h2>System Software - <?php echo ucfirst($category); ?></h2><?php
while($row=mysqli_fetch_assoc($result))
{
?><div class="card"><h3><?php echo $row['title']; ?></h3><a class="btn open"
href="<?php echo $row['folder_path'].$row['pdf_file']; ?>"
target="_blank">
📖 Open PDF
</a>

<a class="btn download"
href="<?php echo $row['folder_path'].$row['pdf_file']; ?>"
download>
📥 Download PDF
</a>

</div><?php
}
?></body>
</html>