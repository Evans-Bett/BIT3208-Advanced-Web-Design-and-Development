<?php
include "db.php";

$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$illness = $_POST['illness'];

$conn->query("INSERT INTO patients (name, age, gender, illness)
VALUES ('$name', '$age', '$gender', '$illness')");

header("Location: index.php");
?>