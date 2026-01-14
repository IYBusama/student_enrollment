<?php
include_once __DIR__ . "/../config/Database.php";

class Enrollment {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conn;
    }

    public function enroll($student, $course) {
        return $this->conn->query(
            "INSERT INTO enrollments (student_id, course_id)
             VALUES ($student, $course)"
        );
    }

    // Add other CRUD methods here
}
