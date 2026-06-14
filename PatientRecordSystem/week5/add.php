<?php
include 'db.php';

if(isset($_POST['save'])) {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $illness = $_POST['illness'];

    $sql = "INSERT INTO patients(name, age, gender, illness)
            VALUES('$name','$age','$gender','$illness')";

    mysqli_query($conn, $sql);

    echo "Patient added successfully!";
}
?>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="number" name="age" placeholder="Age" required><br><br>
    <input type="text" name="gender" placeholder="Gender" required><br><br>
    <input type="text" name="illness" placeholder="Illness" required><br><br>

    <button type="submit" name="save">Save Patient</button>
</form>