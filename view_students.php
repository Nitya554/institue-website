<?php
$conn = mysqli_connect("localhost","root","","brainwave_db");
$result = mysqli_query($conn,"SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>

<style>

/* BODY */
body{
    font-family:'Segoe UI', sans-serif;
background: linear-gradient(to right, #114977, #043065, #0d3367);
    margin:0;
}

/* MAIN WRAPPER */
.container{
    width:90%;
    max-width:900px;
    margin:50px auto;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header h2{
    margin:0;
    color:#a3c0d8;
}

/* ADD BUTTON */
.add-btn{
    background:#2563eb;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
}

.add-btn:hover{
    background:#1e40af;
}

/* CARD */
.card{
    background:white;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
    overflow:hidden;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

/* HEADER */
th{
    background:#f1f5f9;
    padding:15px;
    text-align:left;
    font-size:14px;
}

/* DATA */
td{
    padding:14px;
    border-top:1px solid #eee;
}

/* ROW HOVER */
tr:hover{
    background:#f9fafb;
}

/* DELETE BUTTON */
.delete-btn{
    background:#ef4444;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
}

.delete-btn:hover{
    background:#dc2626;
}

</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Students</h2>
        <a href="add_student.php" class="add-btn">+ Add Student</a>
    </div>

    <div class="card">
        <table>

            <tr>
                <th>ID</th>
                <th>Enrollment Number</th>
                <th>Action</th>
            </tr>

            <?php while($row=mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['enrollment_no']; ?></td>
                <td>
                    <a class="delete-btn"
                       onclick="return confirm('Delete this student?')"
                       href="delete_student.php?id=<?php echo $row['id']; ?>">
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