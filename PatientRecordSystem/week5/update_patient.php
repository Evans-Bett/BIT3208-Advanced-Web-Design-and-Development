<?php
include 'db.php';

if(isset($_POST['update'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $illness = $_POST['illness'];

    $sql = "UPDATE patients SET
            name='$name',
            age='$age',
            gender='$gender',
            illness='$illness'
            WHERE id='$id'";

    mysqli_query($conn, $sql);

    echo "Patient updated successfully!";
}
?>

<form method="POST">
    <input type="number" name="id" placeholder="Patient ID" required><br><br>
    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="number" name="age" placeholder="Age"><br><br>
    <input type="text" name="gender" placeholder="Gender"><br><br>
    <input type="text" name="illness" placeholder="Illness"><br><br>

    <button type="submit" name="update">Update</button>
</form>