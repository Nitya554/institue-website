<?php
$conn=mysqli_connect("localhost","root","","brainwave_db");
$result=mysqli_query($conn,"SELECT * FROM faculty");
?>

<!DOCTYPE html>
<html>
<head>

<title>Faculty List</title>

<style>

/* BODY */
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, #084684, #0f365e, #223d5f);
    margin:0;
}

/* CONTAINER */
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
    color:white;
    margin:0;
}

/* ADD BUTTON */
.add-btn{
    background:#10b981;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
}

.add-btn:hover{
    background:#059669;
}

/* CARD */
.card{
    background:white;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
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
        <h2>Faculty List</h2>
        <a href="add_faculty.php" class="add-btn">+ Add Faculty</a>
    </div>

    <div class="card">

        <table>

            <tr>
                <th>ID</th>
                <th>Faculty ID</th>
                <th>Action</th>
            </tr>

            <?php while($row=mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['faculty_id']; ?></td>
                <td>
                    <a class="delete-btn"
                       onclick="return confirm('Delete this faculty?')"
                       href="delete_faculty.php?id=<?php echo $row['id']; ?>">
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