<?php
include "../config/Database.php";
include "../classes/Course.php";

$db = new Database();
$id = $_GET['id'];

$result = $db->conn->query(
    "SELECT * FROM courses WHERE course_id=$id"
);
$course = $result->fetch_assoc();

if ($_POST) {
    $c = new Course($_POST['course_name'], $_POST['teacher_id']);
    $c->update($id);
    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Edit Course</h3>

<form method="post">

<input class="form-control mb-2"
 name="course_name"
 value="<?= $course['course_name'] ?>">

<select name="teacher_id" class="form-control mb-2">
<?php
$r = $db->conn->query("SELECT * FROM teachers");
while($t = $r->fetch_assoc()){
    $selected = ($t['teacher_id'] == $course['teacher_id']) ? "selected" : "";
    echo "<option value='{$t['teacher_id']}' $selected>{$t['name']}</option>";
}
?>
</select>

<button class="btn btn-primary">Update</button>
</form>

</body>
</html>
