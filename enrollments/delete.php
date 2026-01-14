<?php
include "../classes/Enrollment.php";

$id = $_GET['id'];
$e = new Enrollment();
$e->delete($id);

header("Location: list.php");
