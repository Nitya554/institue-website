<!DOCTYPE html>
<html>
<head>
    <title>Upload Study Material</title>
    <link rel="stylesheet" href="admin_upload.css">
</head>
<body>
<div class="form-container">
    <h2>Upload Study Material</h2>

    <form action="upload_material.php" method="POST" enctype="multipart/form-data">
 

    Branch:
    <select name="branch" required>
        <option value="computer">Computer</option>
        <option value="ai">AI</option>
          <option value="civil">Civil</option>
            <option value="electrical">Electrical</option>
              <option value="mechanical">Mechanical</option>
    </select>

    <br><br>

    Semester:
    <select name="semester" required>
        <option value="sem1">Sem 1</option>
        <option value="sem2">Sem 2</option>
        <option value="sem3">Sem 3</option>
        <option value="sem4">Sem 4</option>
        <option value="sem5">Sem 5</option>
        <option value="sem6">Sem 6</option>
        <option value="sem7">Sem 7</option>
        <option value="sem8">Sem 8</option>
    </select>

    <br><br>

    Subject:
    <input type="text" name="subject" required>

    <br><br>

    Category:
    <select name="category" required>
        <option value="notes">Notes</option>
        <option value="syllabus">Syllabus</option>
        <option value="gtu_paper">GTU Papers</option>
        <option value="practical">Practical</option>
    </select>

    <br><br>

    Title:
    <input type="text" name="title" required>

    <br><br>

    PDF:
    <input type="file" name="pdf_file" required>

    <br><br>

    <button type="submit">Upload</button>

</form>

</body>
</html>