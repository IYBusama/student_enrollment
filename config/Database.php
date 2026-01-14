<?php
class Database {
    public $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "student_enrollment");
        if ($this->conn->connect_error) {
            die("DB Connection Failed");
        }
    }
}
