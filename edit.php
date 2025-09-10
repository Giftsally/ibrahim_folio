<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.c
ss">
</head>

<body class="container mt-4">
    <?php
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $student = $result->fetch_assoc();
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars(trim($_POST['name']));
        $course = htmlspecialchars(trim($_POST['course']));
        if (!empty($name) && !empty($course)) {
            $stmt = $conn->prepare("UPDATE students SET name=?, course=? WHERE
id=?");
            $stmt->bind_param("ssi", $name, $course, $id);
            $stmt->execute();
            echo "<div class='alert alert-success'>Student updated
successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Both fields are required!
</div>";
        }
    }
    ?>
    <h2>Edit Student</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Student Name</label>
            <input type="text" name="name" value="<?= $student['name'] ?>"
                class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Course</label>
            <input type="text" name="course" value="<?= $student['course'] ?>"
                class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Update Student</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</body>

</html>