<?php
require "db.php";
session_start();

if (isset($_POST["logout"])) {
    session_destroy();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
</head>
<body>
    <h1>Login</h1>
    <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post">
        <p>username: <input type="text" name="username" placeholder="Username"></p>  
        <p>password: <input type="password" name="password" placeholder="Password"></p>
        <input type="submit" name="login" value="login">
    <?php
    if (isset($_POST["login"])) {
        if (authenticate($_POST["username"], $_POST["password"]) ==1) {
                $_SESSION["username"]=$_POST["username"];
                header("LOCATION:main.php");
                return;
        } else {
            echo '<p style="color:red">incorrect username and password</p>';
        }
    }
    
    
    ?>
    </form>
</body >
</html>