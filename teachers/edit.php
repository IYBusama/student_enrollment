<?php
include "../config/Database.php";
include "../classes/Teacher.php";

$db = new Database();
$id = $_GET['id'];

$result = $db->conn->query("SELECT * FROM teachers WHERE teacher_id=$id");
$teacher = $result->fetch_assoc();

if ($_POST) {
    $name = $_POST['name'];
    $dept = $_POST['department'];

    $db->conn->query(
        "UPDATE teachers SET name='$name', department='$dept'
         WHERE teacher_id=$id"
    );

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

<h3>Edit Teacher</h3>

<form method="post">
<input class="form-control mb-2" name="name"
 value="<?= $teacher['name'] ?>">
<input class="form-control mb-2" name="department"
 value="<?= $teacher['department'] ?>">
<button class="btn btn-primary">Update</button>
</form>

</body>
</html>
