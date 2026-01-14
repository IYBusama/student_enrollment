<?php
include "../classes/Teacher.php";

if ($_POST) {
    $t = new Teacher($_POST['name'], $_POST['department']);
    $t->create();
    echo "<div class='alert alert-success'>Teacher Added</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Add Teacher</h3>

<form method="post">
<input class="form-control mb-2" name="name"
 placeholder="Teacher Name">
<input class="form-control mb-2" name="department"
 placeholder="Department">
<button class="btn btn-success">Save</button>
</form>
<a href="../index.html" class="btn btn-secondary">Back to Dashboard</a>
<a href="list.php" class="btn btn-secondary mt-3">← Name List</a>
</body>
</html>
