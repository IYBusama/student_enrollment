<?php
include_once "../config/Database.php";

class Course {
    private $name;
    private $teacher_id;
    private $conn;

    public function __construct($name="", $teacher_id=0) {
        $this->name = $name;
        $this->teacher_id = $teacher_id;
        $db = new Database();
        $this->conn = $db->conn;
    }

    public function create() {
        return $this->conn->query(
            "INSERT INTO courses (course_name,teacher_id)
             VALUES ('$this->name',$this->teacher_id)"
        );
    }

    public function read() {
        return $this->conn->query(
            "SELECT courses.*, teachers.name AS teacher
             FROM courses JOIN teachers ON courses.teacher_id = teachers.teacher_id"
        );
    }
}
