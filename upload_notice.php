<!DOCTYPE html>
<html>
<head>
<title>Upload Notice</title>

<style>

/* BODY */
body{
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(to right, #223e5b, #2c5681, #143d6f);
    margin:0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

/* BOX */
.box{
    width:100%;
    max-width:500px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* TITLE */
.box h2{
    text-align:center;
    margin-bottom:20px;
    color:#1e293b;
}

/* LABEL */
label{
    font-size:14px;
    color:#475569;
}

/* INPUT + TEXTAREA */
input, textarea{
    width:100%;
    padding:12px;
    margin-top:6px;
    margin-bottom:18px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:14px;
    transition:0.3s;
}

/* FOCUS EFFECT */
input:focus, textarea:focus{
    border-color:#2563eb;
    outline:none;
    box-shadow:0 0 6px rgba(37,99,235,0.4);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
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

/* OPTIONAL SMALL TEXT */
.note{
    font-size:12px;
    color:#64748b;
    text-align:center;
    margin-top:10px;
}

</style>

</head>

<body>

<div class="box">

<h2>📢 Upload Notice</h2>

<form action="save_notice.php" method="POST">

<label>Notice Title</label>
<input type="text" name="title" placeholder="Enter notice title" required>

<label>Notice</label>
<textarea name="notice" rows="6" placeholder="Write your notice here..." required></textarea>

<label>Date</label>
<input type="date" name="notice_date" required>

<button type="submit">
🚀 Upload Notice
</button>

</form>

<p class="note">Make sure all details are correct before submitting</p>

</div>

</body>
</html>