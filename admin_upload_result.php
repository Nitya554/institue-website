<!DOCTYPE html>
<html>
<head>
<title>Upload Result</title>

<style>

/* BODY */
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, #2c3e50, #34495e, #4b6584);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

/* BOX */
.box{
    width:100%;
    max-width:420px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    text-align:center;
}

/* TITLE */
.box h2{
    margin-bottom:20px;
    color:#1e293b;
}

/* FILE INPUT WRAPPER */
.file-input{
    position:relative;
    border:2px dashed #cbd5e1;
    padding:25px;
    border-radius:12px;
    cursor:pointer;
    transition:0.3s;
}

/* HOVER EFFECT */
.file-input:hover{
    border-color:#2563eb;
    background:#f8fafc;
}

/* HIDE DEFAULT INPUT */
.file-input input{
    position:absolute;
    width:100%;
    height:100%;
    opacity:0;
    cursor:pointer;
    top:0;
    left:0;
}

/* TEXT INSIDE FILE BOX */
.file-input p{
    margin:0;
    font-size:14px;
    color:#475569;
}

/* BUTTON */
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
    transition:0.3s;
}

/* BUTTON HOVER */
button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

/* SMALL TEXT */
.note{
    font-size:12px;
    color:#64748b;
    margin-top:10px;
}

</style>

</head>

<body>

<div class="box">

<h2>📊 Upload Student Result</h2>

<form action="import_result.php" method="post" enctype="multipart/form-data">

<div class="file-input">
    <input type="file" name="excel" required>
    <p>📂 Click or Drag & Drop Excel File</p>
</div>

<button type="submit" name="upload">
🚀 Upload Excel
</button>

</form>

<p class="note">Only .xlsx or .csv files are allowed</p>

</div>

</body>
</html>