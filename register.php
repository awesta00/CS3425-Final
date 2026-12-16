<!-- NOT USED; kept to show as progress update -->

<?php
require "db2.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];

    // Example registration query
    $sql = "INSERT INTO Customer
            (firstName, lastName, username, password, email)
            VALUES
            ('$firstName', '$lastName', '$username', '$password', '$email')";

    if (mysqli_query($conn, $sql)) {
        $message = "Registration successful!";
    } else {
        $message = "Registration failed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration</title>
</head>
<body>

<h2>Create an Account</h2>

<?php
if (!empty($message)) {
    echo "<p>$message</p>";
}
?>

<form action="register.php" method="POST">

    First Name:
    <input type="text" name="firstName" required>
    <br><br>

    Last Name:
    <input type="text" name="lastName" required>
    <br><br>

    Username:
    <input type="text" name="username" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    Shipping Address:
    <input type="shipping address" name="shipping address" required>
    <br><br>

    <input type="submit" value="Register">

</form>

<br>

<!-- Back to Login Button -->
<form action="CustomerLogin.php" method="GET">
    <input type="submit" value="Back to Login">
</form>

</body>
</html>
