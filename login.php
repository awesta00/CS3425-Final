<?php
require "db.php";
session_start();

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header("LOCATION:login.php");
    exit;
}
$error = "";

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $role     = $_POST["role"]; // customer or employee

    if ($role == "employee") {
        $emp = authenticateEmp($username, $password);
        if ($emp) {
            $_SESSION["username"] = $emp["username"];
            $_SESSION["empID"]    = $emp["employeeID"];
            $_SESSION["role"]     = "employee";
            
            if ($emp['hasTempPwd'] == 1) {
                // Emp has temp pwd
                $_SESSION["must_reset_pwd"] = true;
                // echo '<p style="color:red">temp pwd needed</p>';
            } else {
                header("LOCATION:emp_main.php");
                exit;
            }
        } else {
            $error = "Incorrect username and password";
        }
    } else {
        // Role = customer
        $cust = authenticateCust($username, $password);
        if ($cust) {
            $_SESSION["username"] = $cust["username"];
            $_SESSION["custID"]    = $cust["customerID"];
            $_SESSION["role"]= "customer";

            header("LOCATION:cust_main.php");
            exit;
        } else {
            $error = "Incorrect username and password";
        }
    }

}

// Handle if employee has a temp pwd
if (isset($_POST["change_pwd"]) && isset($_SESSION["must_reset_pwd"])) {
    $newPwd = $_POST["new_pwd"];
    updateEmpPwd($_SESSION["empID"], $newPwd);
    unset($_SESSION["must_reset_pwd"]);
    header("LOCATION: emp_main.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
</head>
<body>
<?php if (isset($_SESSION["must_reset_pwd"])) {?>
    <h1>Reset Temporary Password</h1>
    <p>Please enter a new password</p>
    <form action="login.php" method="post">
        <p>New Password: <input type="password" name="new_pwd" required></p>
        <input type="submit" name="change_pwd" value="Update Password">
    </form>

<?php } else { ?>
    <h1>Login</h1>

    <?php if ($error != "") { ?>
        <p style="color:red"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post">
        <p>username: <input type="text" name="username" placeholder="Username" required></p>  
        <p>password: <input type="password" name="password" placeholder="Password" required></p>
        <p>
            <label><input type="radio" name="role" value="customer" checked>Customer</label>
            <label><input type="radio" name="role" value="employee">Employee</label>
        </p>
        <input type="submit" name="login" value="login">
    </form>
<?php
    }
?>
</body >
</html>