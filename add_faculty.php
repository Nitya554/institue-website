<?php
include("db.php");

/* DELETE FACULTY */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM faculty WHERE id='$id'");
    header("Location: add_faculty.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Faculty Management</title>

<style>
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, #1e3c72, #2a5298);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:100%;
    max-width:900px;
    display:flex;
    flex-direction:column;
    align-items:center;
}

/* FORM BOX */
.box{
    width:350px;
    padding:25px;
    background:white;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    text-align:center;
}

.box h2{
    color:#1e3c72;
}

input{
    width:100%;
    padding:12px;
    margin:15px 0;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    width:100%;
    padding:12px;
    background: linear-gradient(to right, #2563eb, #1e40af);
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    opacity:0.9;
}

/* TABLE */
.table-box{
    width:100%;
    margin-top:30px;
    background:white;
    padding:20px;
    border-radius:15px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:12px;
    border-bottom:1px solid #eee;
}

th{
    background:#f4f7fe;
}

.delete{
    background:red;
    color:white;
    padding:5px 10px;
    border-radius:5px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

    <!-- ADD FORM -->
    <div class="box">
        <h2>Add Faculty</h2>

       <form action="save_faculty.php" method="POST">

<input type="text" name="faculty_id" placeholder="Enter Faculty ID" required>
<button type="submit">+ Add Faculty</button>

</form>
    </div>

    <!-- TABLE -->
    <div class="table-box">
        <h3>Faculty List</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Action</th>
            </tr>

         <?php
$result = mysqli_query($conn, "SELECT * FROM faculty ORDER BY faculty_id DESC");

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
            <td>".$row['faculty_id']."</td>
            <td>".$row['faculty_name']."</td>
            <td>
                <a class='delete' href='?delete=".$row['faculty_id']."'>Delete</a>
            </td>
          </tr>";
}
?>
        </table>
    </div>

</div>

</body>
</html>