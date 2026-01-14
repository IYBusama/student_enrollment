<?php
include "../config/Database.php";
include "../classes/Student.php";

$db = new Database();
$id = $_GET['id'];

$result = $db->conn->query("SELECT * FROM students WHERE student_id=$id");
$student = $result->fetch_assoc();

if ($_POST) {
    $s = new Student($_POST['name'], $_POST['email']);
    $s->update($id);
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

<h3>Edit Student</h3>

<form method="post">
<input class="form-control mb-2" name="name"
 value="<?= $student['name'] ?>">
<input class="form-control mb-2" name="email"
 value="<?= $student['email'] ?>">
<button class="btn btn-primary">Update</button>
</form>

</body>
</html>
