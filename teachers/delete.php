<?php
include "../config/Database.php";

$db = new Database();
$id = $_GET['id'];

$db->conn->query("DELETE FROM teachers WHERE teacher_id=$id");

header("Location: list.php");
