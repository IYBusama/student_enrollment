<?php
include "../classes/Enrollment.php";
include "../config/Database.php";

$db = new Database();
$e = new Enrollment();
$id = $_GET['id'];

$enrollment = $e->get($id);

if ($_POST) {
    $e->update($id, $_POST['student_id'], $_POST['course_id']);
    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Enrollment</title>
<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h3>Edit Enrollment</h3>

<form method="post">
    <label>Student</label>
    <select name="student_id" class="form-control mb-2">
        <?php
        $students = $db->conn->query("SELECT * FROM students");
        while($s = $students->fetch_assoc()){
            $selected = ($s['student_id'] == $enrollment['student_id']) ? "selected" : "";
            echo "<option value='{$s['student_id']}' $selected>{$s['name']}</option>";
        }
        ?>
    </select>

    <label>Course</label>
    <select name="course_id" class="form-control mb-2">
        <?php
        $courses = $db->conn->query("SELECT * FROM courses");
        while($c = $courses->fetch_assoc()){
            $selected = ($c['course_id'] == $enrollment['course_id']) ? "selected" : "";
            echo "<option value='{$c['course_id']}' $selected>{$c['course_name']}</option>";
        }
        ?>
    </select>

    <button class="btn btn-primary">Update</button>
    <a href="list.php" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>
