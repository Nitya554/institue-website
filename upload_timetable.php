<!DOCTYPE html>
<html>
<head>

<title>Upload Timetable</title>

<style>

/* BODY */
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298, #1e40af);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

/* CARD */
.container{
    width:100%;
    max-width:450px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    padding:30px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
    color:white;
    border:1px solid rgba(255,255,255,0.2);
}

/* TITLE */
h2{
    text-align:center;
    color:#93c5fd;
    margin-bottom:20px;
}

/* LABEL */
label{
    font-size:14px;
    color:#dbeafe;
}

/* INPUT + SELECT */
select, input{
    width:100%;
    padding:12px;
    margin-top:6px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid rgba(255,255,255,0.2);
    background: rgba(255,255,255,0.1);
    color:white;
    font-size:14px;
    transition:0.3s;
}

/* FILE INPUT FIX */
input[type="file"]{
    background:transparent;
    color:white;
}

/* FOCUS EFFECT */
select:focus, input:focus{
    border-color:#60a5fa;
    outline:none;
    box-shadow:0 0 10px rgba(96,165,250,0.6);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    background: linear-gradient(to right, #3b82f6, #2563eb);
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
    transition:0.3s;
}

/* HOVER */
button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(0,0,0,0.4);
}
select{
    width:100%;
    padding:12px;
    margin-top:6px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid rgba(255,255,255,0.2);
    background: rgba(255,255,255,0.1);
    color:white;
    font-size:14px;

    /* IMPORTANT FIX */
    appearance:none;
    -webkit-appearance:none;
    -moz-appearance:none;

    cursor:pointer;
}

/* Dropdown options */
select option{
    background:#1e3c72;   /* dark blue */
    color:white;
}
</style>

</head>

<body>

<div class="container">

<h2>📅 Upload Timetable</h2>

<form method="post" enctype="multipart/form-data">

<label>Branch</label>
<select name="branch" required>
<option value="">Select Branch</option>
<option>Computer Engineering</option>
<option>Information Technology</option>
<option>Artificial Intelligence</option>
<option>Mechanical Engineering</option>
<option>Civil Engineering</option>
<option>Electrical Engineering</option>
</select>

<label>Semester</label>
<select name="semester" required>
<option value="">Select Semester</option>
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
<option>6</option>
<option>7</option>
<option>8</option>
</select>

<label>Select Timetable PDF</label>
<input type="file" name="pdf" accept=".pdf" required>

<button name="upload">🚀 Upload Timetable</button>

</form>

</div>

</body>
</html>