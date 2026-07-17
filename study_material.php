<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.html");
    exit();
}

$conn=mysqli_connect("localhost","root","","brainwave_db");

$subject=$_GET['subject'] ?? '';
$category=$_GET['category'] ?? '';
$search = "";

if(isset($_GET['search']))
{
    $search = $_GET['search'];
}

$sql = "SELECT * FROM study_materials
        WHERE LOWER(subject)=LOWER('$subject')
        AND LOWER(category)=LOWER('$category')
        AND LOWER(title) LIKE LOWER('%$search%')";

$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Study Materials</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>

/* BODY */
body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e3c72);
    color:white;
}

/* TITLE */
.page-title{
    text-align:center;
    margin-top:30px;
    font-size:28px;
}

/* SEARCH BOX */
.search-box{
    width:90%;
    max-width:700px;
    margin:20px auto;
    display:flex;
    gap:10px;
}

.search-box input{
    flex:1;
    padding:12px;
    border-radius:8px;
    border:none;
    outline:none;
}

.search-box button{
    padding:12px 20px;
    border:none;
    background:#2563eb;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

.search-box button:hover{
    background:#1d4ed8;
}

/* CONTAINER */
.container{
    width:90%;
    max-width:1000px;
    margin:30px auto;
    background:white;
    color:black;
    border-radius:12px;
    padding:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2563eb;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

tr:hover{
    background:#f1f5f9;
}

/* BUTTONS */
.btn{
    padding:8px 14px;
    border-radius:6px;
    text-decoration:none;
    color:white;
    font-size:14px;
}

.open{
    background:#10b981;
}

.download{
    background:#2563eb;
}

.open:hover{
    background:#059669;
}

.download:hover{
    background:#1d4ed8;
}

/* COUNT */
.count{
    text-align:center;
    margin-top:10px;
    color:#cbd5f5;
}

</style>

</head>

<body>

<h2 class="page-title"><?php echo ucfirst($category); ?> Materials</h2>

<div class="count">
    Total Files: <?php echo mysqli_num_rows($result); ?>
</div>

<!-- SEARCH -->
<form method="GET" class="search-box">

<input type="hidden" name="branch" value="<?php echo $_GET['branch']; ?>">
<input type="hidden" name="semester" value="<?php echo $_GET['semester']; ?>">
<input type="hidden" name="subject" value="<?php echo $subject; ?>">
<input type="hidden" name="category" value="<?php echo $category; ?>">

<input
type="text"
name="search"
placeholder="Search Study Material..."
value="<?php echo $search; ?>">

<button type="submit">Search</button>

</form>

<!-- TABLE -->
<div class="container">

<table>

<tr>
    <th>Subject</th>
    <th>Title</th>
    <th>Open</th>
    <th>Download</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['subject']; ?></td>

<td><?php echo $row['title']; ?></td>

<td>
<a class="btn open" href="<?php echo $row['folder_path']; ?>" target="_blank">
Open
</a>
</td>

<td>
<a class="btn download" href="<?php echo $row['folder_path']; ?>" download>
Download
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>