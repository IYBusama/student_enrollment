<?php
include_once "Person.php";
require_once __DIR__ . "/../config/database.php";

class Teacher extends Person {
    private $department;
    private $conn;

    public function __construct($name="", $department="") {
        $this->name = $name;
        $this->department = $department;
        $db = new Database();
        $this->conn = $db->conn;
    }

    public function getRole() {
        return "Teacher";
    }

    public function create() {
        return $this->conn->query(
            "INSERT INTO teachers (name,department) VALUES ('$this->name','$this->department')"
        );
    }

    public function read() {
        return $this->conn->query("SELECT * FROM teachers");
    }
}
