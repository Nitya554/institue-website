<?php

$conn = mysqli_connect("localhost","root","","brainwave_db");

$branch = $_POST['branch'];
$semester = $_POST['semester'];
$subject = $_POST['subject'];
$category = $_POST['category'];
$title = $_POST['title'];

$fileName = $_FILES['pdf_file']['name'];
$tmpName = $_FILES['pdf_file']['tmp_name'];

$folder = "uploads/" . $fileName;

move_uploaded_file($tmpName, $folder);

$sql = "INSERT INTO study_materials
(branch,semester,subject,category,title,pdf_file,folder_path)
VALUES
('$branch',
 '$semester',
 '$subject',
 '$category',
 '$title',
 '$fileName',
 '$folder')";

mysqli_query($conn,$sql);

echo "Material Uploaded Successfully";

?>