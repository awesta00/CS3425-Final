<!-- NOT USED; kept to show as progress update -->
<?php
require_once("db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $newPassword = $_POST["newPassword"];

    $message = change_password($username, $newPassword);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
</head>
<body>

<h2>Change Password</h2>

<?php
if (!empty($message)) {
    echo "$message</p>";
}
?>

<form method="POST">

    Username:
    <input type="text" name="username" required>
    <br><br>

    New Password:
    <input type="password" name="newPassword" required>
    <br><br>

    <input type="submit" value="Change Password">

</form>

<br>

<form action="cust_main.php" method="GET">
    <input type="submit" value="Back to Main Page">
</form>

</body>
</html>
