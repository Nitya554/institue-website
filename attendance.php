<?php
include("db.php");

$result = mysqli_query($conn,"SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>Mark Attendance</title>

<style>

body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, #1e3c72, #2a5298);
    margin:0;
}

/* Container */
.container{
    width:90%;
    max-width:1000px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* Title */
h2{
    text-align:center;
    color:#1e3c72;
    margin-bottom:20px;
}

/* Form Inputs */
label{
    font-weight:600;
    color:#333;
}

input{
    width:250px;
    padding:10px;
    margin:10px 20px 20px 0;
    border:1px solid #ccc;
    border-radius:6px;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    border-radius:10px;
    overflow:hidden;
}

/* Header */
th{
    background:#1e3c72;
    color:white;
    padding:12px;
}

/* Table rows */
td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #eee;
}

/* Zebra Effect */
tr:nth-child(even){
    background:#f9fbff;
}

/* Dropdown */
select{
    padding:6px 10px;
    border-radius:6px;
    border:1px solid #ccc;
}

/* Button */
button{
    display:block;
    margin:25px auto 0;
    padding:12px 25px;
    background: linear-gradient(to right, #2563eb, #1e40af);
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}
</style>

</head>

<body>

<div class="container">

<h2>Mark Attendance</h2>

<form action="save_attendance.php" method="post">

<div style="margin-bottom:20px;">
    <label>Subject</label><br>
    <input type="text" name="subject" required>
<br><br>
    <label>Date</label><br>
    <input type="date" name="attendance_date" required>
</div>

<table>

<tr>
<th>Enrollment</th>
<th>Name</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['enrollment_no']; ?></td>


<td><?php echo $row['student_name']; ?></td>

<td>

<select name="status[<?php echo $row['enrollment_no']; ?>]">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>

</td>

</tr>

<?php } ?>

</table>

<br>

<button type="submit">Save Attendance</button>

</form>

</div>

</body>
</html>