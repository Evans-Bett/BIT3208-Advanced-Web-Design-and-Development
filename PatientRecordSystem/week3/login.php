<!DOCTYPE html>
<html>
<head>
    <title>Login - Patient System</title>
</head>

<body style="background-color:#87CEEB; text-align:center; font-family:Arial;">

    <h2>Login Page</h2>

    <form method="POST" onsubmit="return validateForm()">
        <input type="email" id="email" name="email" placeholder="Email"><br><br>
        <input type="password" id="password" name="password" placeholder="Password"><br><br>

        <button type="submit">Login</button>
    </form>

<script>
function validateForm() {
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if (email.trim() === "") {
        alert("Email cannot be empty");
        return false;
    }

    if (password.trim() === "") {
        alert("Password cannot be empty");
        return false;
    }

    return true;
}
</script>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $pass = $_POST['password'];

    // SIMPLE LOGIN (for school project only)
    if ($email == "admin@gmail.com" && $pass == "1234") {
        header("Location: index.php");
        exit();
    } else {
        echo "<p style='color:red;'>Invalid login details</p>";
    }
}
?>

</body>
</html>