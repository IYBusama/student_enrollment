<?php
include "../classes/Student.php";
$s = new Student();
$data = $s->read();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Students List</h3>
    <a href="add.php" class="btn btn-success">Add Student</a>
</div>

<table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th style="width:150px;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($r = $data->fetch_assoc()){ ?>
        <tr>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= htmlspecialchars($r['email']) ?></td>
            <td>
                <a href="edit.php?id=<?= $r['student_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="delete.php?id=<?= $r['student_id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<a href="../index.html" class="btn btn-secondary">Back to Dashboard</a>
<a href="list.php" class="btn btn-secondary mt-3">← Name List</a>
</body>
</html>
