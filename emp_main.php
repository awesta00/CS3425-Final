<?php
session_start();
// send ops back!
if (!isset($_SESSION["username"]) || $_SESSION["role"] != "employee" || isset($_SESSION["must_reset_pwd"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Emp Main</title>
</head>
<body>
    <p align="right">Welcome <?php echo htmlspecialchars($_SESSION["username"]); ?></p>
    <form action="login.php" method="post">
        <p align="right">
            <input type="submit" value="logout" name="logout">
        </p>
    </form>

    <h1>Welcome!</h1>
    <p>Employee Main</p>
    <p>We can help you transfer the money or display your accounts.</p>
    <p>What would you like to do? Please click one of the buttons</p>

    <form method="post" action="bankoperation.php">
        <button type="submit" name="transfer" value="transfer">Transfer</button>
    </form>
    <form method="post" action="bankoperation.php">
        <button type="submit" name="accounts" value="accounts">Accounts</button>
    </form>
</body>
</html>