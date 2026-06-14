<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Record Management System</title>

    <!-- CSS CONNECTION -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
<h2>Patient Record Management System</h2>

<form action="add.php" method="POST">
    <input type="text" name="name" placeholder="Patient Name" required><br><br>
    <input type="number" name="age" placeholder="Age" required><br><br>
    <input type="text" name="gender" placeholder="Gender" required><br><br>
    <input type="text" name="illness" placeholder="Illness" required><br><br>

    <button type="submit">Save Patient</button>
</form>

<hr>

 <h3 style="text-align:center;">Patient List</h3>

<table border="1" cellpadding="10" cellspacing="0" align="center">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Illness</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM patients");

while($row = $result->fetch_assoc()) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['age']; ?></td>
    <td><?php echo $row['gender']; ?></td>
    <td><?php echo $row['illness']; ?></td>
</tr>

<?php
}
?>

</table>
<script>

// DOM MANIPULATION + JAVASCRIPT BASICS

document.querySelector("form").addEventListener("submit", function(event) {

    let name = document.querySelector('input[name="name"]').value;

    if(name.length < 3) {

        alert("Patient name must be at least 3 characters");

        event.preventDefault();

    } else {

        alert("Patient Saved Successfully!");

    }

});

</script>
</body>
</html>