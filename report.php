<?php
include "config/Database.php";
$db = new Database();

$sql = "
SELECT students.name AS student,
       courses.course_name,
       teachers.name AS teacher
FROM enrollments
JOIN students ON enrollments.student_id=students.student_id
JOIN courses ON enrollments.course_id=courses.course_id
JOIN teachers ON courses.teacher_id=teachers.teacher_id
";

$r = $db->conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Enrollment Report</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<div class="mb-4 d-flex justify-content-between align-items-center">
    <h3>Student Enrollment Report</h3>
    <a href="index.html" class="btn btn-secondary">Back to Dashboard</a>
</div>

<table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Student</th>
            <th>Course</th>
            <th>Teacher</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $r->fetch_assoc()){ ?>
        <tr>
            <td><?= htmlspecialchars($row['student']) ?></td>
            <td><?= htmlspecialchars($row['course_name']) ?></td>
            <td><?= htmlspecialchars($row['teacher']) ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
