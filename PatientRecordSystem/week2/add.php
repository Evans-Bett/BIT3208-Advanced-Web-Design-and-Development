<?php
$conn = new mysqli("localhost", "root", "", "hospital");

if ($conn->connect_error) {
    die("Connection failed");
}

$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$illness = $_POST['illness'];

$sql = "INSERT INTO patients (name, age, gender, illness)
VALUES ('$name', '$age', '$gender', '$illness')";

$conn->query($sql);

header("Location: index.php");
?>