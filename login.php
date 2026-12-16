<?php
require "db.php";
session_start();

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header("LOCATION:login.php");
    exit;
}
if (isset($_GET["cancel_register"])) {
    unset($_SESSION["is_registering"]);
    header("LOCATION:login.php");
    exit;
}
$error = "";
$success = "";

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $role = $_POST["role"]; // customer or employee

    if ($role == "employee") {
        $emp = authenticateEmp($username, $password);
        if ($emp) {
            $_SESSION["username"] = $emp["username"];
            $_SESSION["empID"]    = $emp["employeeID"];
            $_SESSION["role"]     = "employee";
            
            if ($emp['hasTempPwd'] == 1) {
                // Emp has temp pwd
                $_SESSION["must_reset_pwd"] = true;
                // echo '<p>temp pwd needed</p>';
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
// Registration view
if (isset($_POST["register"])) {
    $_SESSION["is_registering"] = true;
}
// Registration submission
if (isset($_POST["submit_register"])) {

    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    $shippingAddress = $_POST["shippingAddress"];

    // Register the user
    $registering = registerCust($firstName, $lastName, $username, $password, $email, $shippingAddress);

    if ($registering == "ok") {
        unset($_SESSION["is_registering"]);
        $success = "Registration successful! Please log in.";
    } else if ($registering == "taken") {
        $error = "Username already taken. Please choose another.";
    } else {
        $error = "Registration failed. Try again";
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
<!-- Employee needs password reset -->
<?php if (isset($_SESSION["must_reset_pwd"])) {?>
    <h1>Reset Temporary Password</h1>
    <p>Please enter a new password</p>
    <form action="login.php" method="post">
        <p>New Password: <input type="password" name="new_pwd" required></p>
        <input type="submit" name="change_pwd" value="Update Password">
    </form>

<!-- Customer is registering -->
<?php } else if (!empty($_SESSION["is_registering"])) {?>
<h2>Create an Account</h2>
<?php if ($error != "") { ?>
    <p><?php echo htmlspecialchars($error); ?></p>
<?php } ?>
<form action="login.php" method="POST">
    First Name: <input type="text" name="firstName" required><br><br>
    Last Name: <input type="text" name="lastName" required><br><br>
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Shipping Address: <input type="text" name="shippingAddress" required><br><br>
    <input type="submit" name="submit_register" value="Register">
</form>
<br>
<!-- Back to Login Button -->
<form action="login.php" method="get">
    <input type="hidden" name="cancel_register" value="1">
    <input type="submit" value="Back to Login">
</form>
<!-- Default screen -->
<?php } else { ?>
    <h1>Login</h1>

    <?php if ($error != "") { ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>
    <?php if ($success != "") { ?>
        <p><?php echo htmlspecialchars($success); ?></p>
    <?php } ?>

    <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post">
        <p>username: <input type="text" name="username" placeholder="Username" required></p>  
        <p>password: <input type="password" name="password" placeholder="Password" required></p>
        <p>
            <label><input type="radio" name="role" value="customer" checked>Customer</label>
            <label><input type="radio" name="role" value="employee">Employee</label>
        </p>
        <input type="submit" name="login" value="Login">
    </form>
    <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post">
        <br>
        <p>New customer? <input type="submit" name="register" value="register now!"></p>
    </form>
<?php
    }
?>
</body >
</html>