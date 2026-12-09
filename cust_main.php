<?php 
session_start();

if (!isset($_SESSION["username"])) {
    header("LOCATION:login.php");
    exit;
}
?>
<?php
 if (!isset($_SESSION["username"])) {
    header("LOCATION:login.php");
 } else {
    echo '<p align="right"> Welcome '. $_SESSION["username"].'</p>';
?>
 <form action="login.php" method="post">
    <p align="right">
            <input type="submit" value="logout" name="logout">
    </p>
</form> 
<?php
 }
?>

<!DOCTYPE html>
<html>
<head>
	<title>Cust Main</title>
</head>
<body>
	<h1>Welcome!</h1>
	<p>Customer Main</p>
    <p>We can help you transfer the money or display your accounts.</p>
    <p>What would you like to do? Please click one of the buttons</p>
    <form method="post" action="bankoperation.php">
        <!-- <input type="hidden" name="transfer" value="transfer"> -->
        <button type="submit" name="transfer" value="transfer">Transfer</button> 
    </form>
    <form method="post" action="bankoperation.php">
        <!-- <input type="hidden" name="accounts" value="accounts"> -->
        <button type="submit" name="accounts" value="accounts">Accounts</button> 
    </form>

</body>
</html>
