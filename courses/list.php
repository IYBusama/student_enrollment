<?php
include "../classes/Course.php";
$c = new Course();
$data = $c->read();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Courses List</h3>

<table class="table table-bordered">
<tr>
<th>Course</th>
<th>Teacher</th>
<th>Action</th>
</tr>

<?php while($row = $data->fetch_assoc()) { ?>
<tr>
<td><?= $row['course_name'] ?></td>
<td><?= $row['teacher_name'] ?></td>
<td>
<a href="edit.php?id=<?= $row['course_id'] ?>">Edit</a> |
<a href="delete.php?id=<?= $row['course_id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>
<a href="add.php" class="btn btn-secondary mt-3">← Back</a>
</body>
</html>
