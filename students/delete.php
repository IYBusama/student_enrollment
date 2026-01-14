<?php
include "../classes/Student.php";

$id = $_GET['id'];
$s = new Student();
$s->delete($id);

header("Location: list.php");
