<?php
include("db.php");

/* DELETE FACULTY */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM faculty WHERE id='$id'");
    header("Location: add_faculty.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Faculty</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

/* Main Wrapper (IMPORTANT) */


/* Title */
.box h2{
    margin-bottom:20px;
    color:#1e3c72;
}

/* Input */
input{
    width:100%;
    max-width:300px;
    padding:12px;
    margin:15px auto;
    display:block;
    border:1px solid #ccc;
    border-radius:6px;
}

/* Button */
button{
    width:100%;
    padding:12px;
    margin-top:20px;
    background: linear-gradient(to right, #2563eb, #1e40af);
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}
.box{
    width:100%;              /* same as table */
    padding:30px;
    background:white;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    text-align:center;
}
button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

/* Faculty List Box (BIG + CLEAN) */
/* Container */
.container{
    width:100%;
    max-width:900px;   /* more space for table */
    margin:auto;
    display:flex;
    flex-direction:column;
    align-items:center;
}

/* SMALL top form */
.box{
    width:350px;              /* SMALL like your image */
    padding:25px;
    background:white;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    text-align:center;
}

/* BIG table below */
.table-box{
    width:100%;
    max-width:850px;         /* BIGGER than form */
    margin-top:40px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.15);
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

/* Table cells */
th, td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid #eee;
}

/* Header */
th{
    background:#f4f7fe;
}

/* Delete Button */
.delete{
    color:white;
    background:#ef4444;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:14px;
}

.delete:hover{
    background:#dc2626;
}
</style>
</head>

<body>

<div class="container">

    <!-- ADD FACULTY -->
    <div class="box">
        <h2><i class="fas fa-user-tie"></i> Add Faculty</h2>

        <form action="save_faculty.php" method="POST">
            <div class="input-group">
                <i class="fas fa-id-card"></i>
                <input type="text" name="faculty_name" placeholder="Enter Faculty Name" required>
            </div>

            <button type="submit">+ Add Faculty</button>
        </form>
    </div>

    <!-- FACULTY LIST -->
    <div class="table-box">
        <h3>Faculty List</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Action</th>
            </tr>

            <?php
            $result = mysqli_query($conn, "SELECT * FROM faculty ORDER BY id DESC");

            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['faculty_name']."</td>
                        <td>
                            <a class='delete' href='?delete=".$row['id']."'>Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </table>

    </div>

</div>

</body>
</html>