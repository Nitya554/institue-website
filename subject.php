<?php

$branch=$_GET['branch'];
$semester=$_GET['semester'];
$subject=$_GET['subject'];

?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $subject; ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>

/* BODY */
body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e3c72);
    color:white;
}

/* HEADER */
h1{
    text-align:center;
    margin-top:40px;
}

/* INFO */
.info{
    width:80%;
    margin:20px auto;
    text-align:center;
    color:#cbd5f5;
}

/* GRID */
.card-container{
    width:90%;
    max-width:900px;
    margin:40px auto;
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap:20px;
}

/* CARD */
.card{
    background:white;
    color:#1e3c72;
    padding:25px;
    border-radius:15px;
    text-decoration:none;
    box-shadow:0 10px 20px rgba(0,0,0,0.3);
    transition:0.3s;
    position:relative;
}

.card h3{
    margin:0 0 10px;
}

.card p{
    font-size:14px;
    color:#555;
}

.card:hover{
    transform:translateY(-8px);
}

/* BADGE */
.badge{
    position:absolute;
    top:10px;
    right:10px;
    background:#2563eb;
    color:white;
    font-size:12px;
    padding:4px 10px;
    border-radius:20px;
}

/* EXTRA */
.extra{
    width:85%;
    margin:40px auto;
    background: rgba(255,255,255,0.1);
    padding:25px;
    border-radius:15px;
    text-align:center;
}

/* FOOTER */
.footer{
    margin-top:50px;
    background:#0f172a;
    padding:20px;
    text-align:center;
    font-size:14px;
    color:#aaa;
}

.footer span{
    color:#60a5fa;
}

</style>

</head>

<body>

<h1><?php echo $subject; ?></h1>

<!-- INFO -->
<div class="info">
    <p>
        Access all study resources for <b><?php echo $subject; ?></b> including notes, syllabus, previous papers, and practical materials.
    </p>
</div>

<!-- CARDS -->
<div class="card-container">

<a class="card"
href="study_material.php?branch=<?php echo $branch; ?>&semester=<?php echo $semester; ?>&subject=<?php echo $subject; ?>&category=notes">

<span class="badge">PDF</span>
<h3>Notes</h3>
<p>Lecture notes and study materials for better understanding.</p>

</a>

<a class="card"
href="study_material.php?branch=<?php echo $branch; ?>&semester=<?php echo $semester; ?>&subject=<?php echo $subject; ?>&category=syllabus">

<span class="badge">Guide</span>
<h3>Syllabus</h3>
<p>Complete syllabus and course structure for this subject.</p>

</a>

<a class="card"
href="study_material.php?branch=<?php echo $branch; ?>&semester=<?php echo $semester; ?>&subject=<?php echo $subject; ?>&category=gtu_paper">

<span class="badge">Exam</span>
<h3>GTU Papers</h3>
<p>Previous year question papers for exam preparation.</p>

</a>

<a class="card"
href="study_material.php?branch=<?php echo $branch; ?>&semester=<?php echo $semester; ?>&subject=<?php echo $subject; ?>&category=practical">

<span class="badge">Lab</span>
<h3>Practicals</h3>
<p>Lab manuals, experiments, and practical resources.</p>

</a>

</div>

<!-- EXTRA -->
<div class="extra">
    <h3> Available Resources</h3>
    <p>
         Notes & PDFs <br>
         Assignments <br>
         Previous Papers <br>
         Lab Practicals <br>
         Exam Preparation Material
    </p>
</div>

<!-- FOOTER -->
<div class="footer">
    © 2026 <span>Brainwave Institute</span> | Student Learning Portal <br>
     Empowering Digital Education
</div>

</body>
</html>