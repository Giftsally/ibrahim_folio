<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.c
ss">
</head>

<body class="container mt-4">
    <h2>Add Student</h2>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars(trim($_POST['name']));
        $course = htmlspecialchars(trim($_POST['course']));
        if (!empty($name) && !empty($course)) {
            $stmt = $conn->prepare("INSERT INTO students (name, course)
VALUES (?, ?)");
            $stmt->bind_param("ss", $name, $course);
            $stmt->execute();
            echo "<div class='alert alert-success'>Student added
successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Both fields are required!
</div>";
        }
    }
    ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Student Name</label>
            <input type="text" name="name" class="form-control"
                placeholder="Enter student name">
        </div>
        <div class="mb-3">
            <label class="form-label">Course</label>
            <input type="text" name="course" class="form-control"
                placeholder="Enter course name">
        </div>
        <button type="submit" class="btn btn-success">Add Student</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</body>

</html>