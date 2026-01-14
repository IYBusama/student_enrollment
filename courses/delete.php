<?php
include "../classes/Course.php";

$id = $_GET['id'];
$c = new Course();
$c->delete($id);

header("Location: list.php");
