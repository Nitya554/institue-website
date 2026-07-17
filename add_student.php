<?php
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* Body */
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, #1e3c72, #2a5298);
    margin:0;
    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;
}

/* Main wrapper */
.container{
    width:100%;
    max-width:800px;   /* control overall width */
    margin:auto;       /* center horizontally */

    display:flex;
    flex-direction:column;
    align-items:center;
    gap:20px;
}

/* Add Student Card */
.box{
    width:380px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    text-align:center;
    margin-bottom:25px;
}

/* Title */
.box h2{
    margin-bottom:20px;
    color:#1e3c72;
}

/* Input Group */
.input-group{
    position:relative;
    margin-top:20px;
}

/* Icon */
.input-group i{
    position:absolute;
    top:14px;
    left:12px;
    color:gray;
}

/* Input Field */
input{
    width:100%;
    max-width:260px;
    padding:12px 12px 12px 35px;
    margin:10px auto;
    display:block;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:14px;
}

/* Input Focus */
input:focus{
    border-color:#2563eb;
    outline:none;
    box-shadow:0 0 5px rgba(37,99,235,0.5);
}

/* Button */
button{
    width:100%;
    padding:12px;
    margin-top:20px;
    background: linear-gradient(to right, #2563eb, #1e40af);
    color:white;
    border:none;
    cursor:pointer;
    border-radius:8px;
    font-size:16px;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

/* Table Box */
.table-box{
    width:90%;
    max-width:750px;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* Table Title */
.table-box h3{
    margin-bottom:15px;
    color:#1e3c72;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
}

/* Table Header & Data */
th, td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid #eee;
}

/* Header Style */
th{
    background:#f4f7fe;
    font-weight:600;
}

/* Row Hover */
tr:hover{
    background:#f9fafc;
}

/* Delete Button */
.delete{
    color:white;
    background:#ef4444;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
    transition:0.2s;
}

.delete:hover{
    background:#dc2626;
}
</style>

</head>

<body>
<div class="container">
<div class="box">

<h2><i class="fas fa-user-plus"></i> Add Student</h2>

<form action="save_student.php" method="POST">

<div class="input-group">
    <i class="fas fa-id-card"></i>
    <input
    type="text"
    name="enrollment_no"
    placeholder="Enter Enrollment Number"
    required>
</div>

<button type="submit">
    <i class="fas fa-plus"></i> Add Student
</button>

</form>




</div>
<div class="table-box">

<h3>Student List</h3>

<table>
    <tr>
        <th>Enrollment No</th>
        <th>Name</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['enrollment_no']; ?></td>
        <td><?php echo $row['student_name']; ?></td>
        <td>
            <a href="delete_student.php?id=<?php echo $row['id']; ?>" 
               class="delete"
               onclick="return confirm('Are you sure?')">
               Delete
            </a>
        </td>
    </tr>
    <?php } ?>

</table>

</div>
</div>
</body>
</html>