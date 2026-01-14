<?php
include "classes/Enrollment.php";


$db = new Database();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Enroll Student</h3>

<form method="post">

<select name="student" class="form-control mb-2">
<?php
$r = $db->conn->query("SELECT * FROM students");
while($s = $r->fetch_assoc()){
    echo "<option value='{$s['student_id']}'>{$s['name']}</option>";
}
?>
</select>

<select name="course" class="form-control mb-2">
<?php
$r = $db->conn->query("SELECT * FROM courses");
while($c = $r->fetch_assoc()){
    echo "<option value='{$c['course_id']}'>{$c['course_name']}</option>";
}
?>
</select>

<button class="btn btn-success">Enroll</button>
</form>
<a href="index.html" class="btn btn-secondary">Back to Dashboard</a>
<a href="enrollments/list.php" class="btn btn-secondary mt-3">← List</a>
<?php
if ($_POST) {
    $e = new Enrollment();
    $e->enroll($_POST['student'], $_POST['course']);
    echo "<div class='alert alert-success mt-2'>Enrolled Successfully</div>";
}
?>

</body>
</html>
