<!DOCTYPE html>
<html>
<head>
    <title>Patient Record Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Patient Record Management System</h1>

<div class="form-container">

<form action="add.php" method="POST">
    <input type="text" name="name" placeholder="Patient Name" required><br><br>
    <input type="number" name="age" placeholder="Age" required><br><br>
    <input type="text" name="gender" placeholder="Gender" required><br><br>
    <input type="text" name="illness" placeholder="Illness" required><br><br>

    <button type="submit">Save Patient</button>
</form>

</div>

</body>
</html>