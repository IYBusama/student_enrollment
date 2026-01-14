<?php include "../classes/Student.php"; ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Add Student</h3>
<form method="post">
<input name="name" class="form-control mb-2" placeholder="Name">
<input name="email" class="form-control mb-2" placeholder="Email">
<button class="btn btn-success">Save</button>
</form>
<a href="../index.html" class="btn btn-secondary">Back to Dashboard</a>
<a href="list.php" class="btn btn-secondary mt-3">← Name List</a>

<?php
if($_POST){
    $s = new Student($_POST['name'],$_POST['email']);
    $s->create();
    echo "<div class='alert alert-success'>Saved</div>";
}
?>
</body>
</html>
