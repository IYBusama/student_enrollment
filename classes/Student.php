<?php
include_once "Person.php";
require_once __DIR__ . "/../config/database.php";

class Student extends Person {
    private $email;
    private $conn;

    public function __construct($name = "", $email = "") {
        $this->name = $name;
        $this->email = $email;
        $db = new Database();
        $this->conn = $db->conn;
    }

    public function getRole() {
        return "Student";
    }

    public function create() {
        return $this->conn->query(
            "INSERT INTO students (name,email) VALUES ('$this->name','$this->email')"
        );
    }

    public function read() {
        return $this->conn->query("SELECT * FROM students");
    }

    public function update($id) {
        return $this->conn->query(
            "UPDATE students SET name='$this->name', email='$this->email' WHERE student_id=$id"
        );
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM students WHERE student_id=$id");
    }
}
