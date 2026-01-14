<?php
include "../classes/Teacher.php";
$t = new Teacher();
$data = $t->read();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Teachers List</h3>

<table class="table table-bordered">
<tr>
<th>Name</th>
<th>Department</th>
<th>Action</th>
</tr>

<?php while($row = $data->fetch_assoc()) { ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['department'] ?></td>
<td>
<a href="edit.php?id=<?= $row['teacher_id'] ?>">Edit</a> |
<a href="delete.php?id=<?= $row['teacher_id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
<a href="add.php" class="btn btn-secondary mt-3">← Back to Menu</a>
</table>
</body>
</html>
