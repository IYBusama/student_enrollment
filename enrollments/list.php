<?php
include_once __DIR__ . "/../config/Database.php";

class Enrollment {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conn;
    }

    // Add a new enrollment
    public function enroll($student_id, $course_id) {
        return $this->conn->query(
            "INSERT INTO enrollments (student_id, course_id)
             VALUES ($student_id, $course_id)"
        );
    }

    // Read all enrollments with student, course, teacher info
    public function read() {
        $sql = "
            SELECT enrollments.enrollment_id,
                   students.name AS student_name,
                   courses.course_name,
                   teachers.name AS teacher_name
            FROM enrollments
            JOIN students ON enrollments.student_id = students.student_id
            JOIN courses ON enrollments.course_id = courses.course_id
            JOIN teachers ON courses.teacher_id = teachers.teacher_id
        ";
        return $this->conn->query($sql);
    }

    // Get single enrollment (for editing)
    public function get($id) {
        $result = $this->conn->query(
            "SELECT * FROM enrollments WHERE enrollment_id=$id"
        );
        return $result->fetch_assoc();
    }

    // Update enrollment
    public function update($id, $student_id, $course_id) {
        return $this->conn->query(
            "UPDATE enrollments 
             SET student_id=$student_id, course_id=$course_id
             WHERE enrollment_id=$id"
        );
    }

    // Delete enrollment
    public function delete($id) {
        return $this->conn->query(
            "DELETE FROM enrollments WHERE enrollment_id=$id"
        );
    }
}
$e = new Enrollment();
$data = $e->read();
?>

<!DOCTYPE html>
<html>
<head>
<title>Enrollments</title>
<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Enrollments List</h3>
    <a href="../enroll.php" class="btn btn-success">Add Enrollment</a>
</div>

<table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Student</th>
            <th>Course</th>
            <th>Teacher</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $data->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= htmlspecialchars($row['course_name']) ?></td>
            <td><?= htmlspecialchars($row['teacher_name']) ?></td>
            <td>
                <a href="edit.php?id=<?= $row['enrollment_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="delete.php?id=<?= $row['enrollment_id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete this enrollment?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
