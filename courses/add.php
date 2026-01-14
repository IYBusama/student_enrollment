<?php
include "../classes/Course.php";


$db = new Database();

if ($_POST) {
    $c = new Course($_POST['course_name'], $_POST['teacher_id']);
    $c->create();
    echo "<div class='alert alert-success'>Course Added</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Add Course</h3>

<form method="post">

<input class="form-control mb-2"
 name="course_name" placeholder="Course Name">

<select name="teacher_id" class="form-control mb-2">
<option value="">Select Teacher</option>
<?php
$r = $db->conn->query("SELECT * FROM teachers");
while($t = $r->fetch_assoc()){
    echo "<option value='{$t['teacher_id']}'>{$t['name']}</option>";
}
?>
</select>

<button class="btn btn-success">Save</button>
</form>
<a href="../index.html" class="btn btn-secondary">Back to Dashboard</a>
<a href="list.php" class="btn btn-secondary mt-3">← Course List</a>

</body>
</html>
