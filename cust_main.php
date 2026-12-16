<?php
session_start();
require("db.php");

$message = "";
$showChangePwd = false;
$isLoggedIn = isset($_SESSION["username"]);

// Add to cart
if (isset($_POST["add_to_cart"]) && $isLoggedIn) {
    if (isset($_POST["productID"]) && isset($_POST["quantity"])) {
        $cartItem = $_POST["productID"];
        $cartQuant = $_POST["quantity"];
        if ($cartItem != "" && $cartQuant != "") {
            insertIntoCart($_SESSION["username"], $cartItem, $cartQuant);
        }
    }
}

// Show change pwd screen
if (isset($_POST["show_pwd_form"])) {
    $showChangePwd = true;
}

// Change password stuff
if (isset($_POST["save_pwd"]) && $isLoggedIn) {
    $username = $_SESSION["username"];
    $oldPassword = $_POST["oldPassword"];
    $newPassword = $_POST["newPassword"];

    $result = changeCustPwd($username, $oldPassword, $newPassword);
    if ($result == "ok") {
        $message = "Password updated successfully.";
        $showChangePwd = false; // back to default screen
    } else {
        $message = $result;
        $showChangePwd = true; // try again; stay here
    }
}

// Show categories, and search
$categories = listCategory();
$selectedCategory = "";
$products = [];

if (isset($_POST["show_products"]) && !empty($_POST["category"])) {
    $selectedCategory = $_POST["category"];
    $products = listSingleCategory($selectedCategory);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Online Store</title>
</head>
<body>
    <!-- Only show logout if is logged in -->
    <?php if ($isLoggedIn) { ?>
        <form action="login.php" method="post">
            <p align="right">
                <input type="submit" value="logout" name="logout">
            </p>
        </form>
        <h3>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h3>
        <br><br>
    <?php } else { ?>
    <!-- Show login to non-logged in users -->
        <form action="login.php" method="GET">
            <input type="submit" value="Login">
        </form>
    <?php } ?>
    <!-- Show output from password change handler -->
    <?php if (!empty($message)) { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <?php if (!$showChangePwd) { ?>
        <h1>Welcome to the Online Shop</h1>

        <!-- Show Change Password button to logged in -->
        <?php if ($isLoggedIn) { ?>
            <form action="cust_main.php" method="POST">
                <input type="submit" name="show_pwd_form" value="Change Password">
            </form>
            <br>
        <?php } ?>

        <hr>

        <h2>Shop by category</h2>

        <form action="cust_main.php" method="POST">
            <label for="category">Category</label>
            <select name="category" id="category">
                <option value="">-- choose a category --</option>
                <?php foreach ($categories as $cat) {
                    $catName = $cat["categoryName"];
                    $selectedAttr = ($selectedCategory == $catName) ? "selected" : "";
                ?>
                    <option value="<?php echo htmlspecialchars($catName); ?>" <?php echo $selectedAttr; ?>>
                        <?php echo htmlspecialchars($catName); ?>
                    </option>
                <?php } ?>
            </select>
            <input type="submit" name="show_products" value="Show products">
        </form>

        <?php if (!$isLoggedIn) { ?>
            <p><a href="login.php">Log in</a> to add products to your cart.</p>
        <?php } ?>

        <?php if ($selectedCategory != "") { ?>
            <br>
            <?php if (count($products) == 0) { ?>
                <p>No product match</p>
            <?php } else { ?>
                <table border="1" cellpadding="5" cellspacing="0">
                    <tr>
                        <th>Product</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>In stock</th>
                        <?php if ($isLoggedIn) { ?>
                            <th>Add to cart</th>
                        <?php } ?>
                    </tr>
                    <?php foreach ($products as $p) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p["name"]); ?></td>
                            <td><?php echo htmlspecialchars($p["description"]); ?></td>
                            <td>$<?php echo htmlspecialchars($p["price"]); ?></td>
                            <td><?php echo $p["stockQty"]; ?></td>
                            <?php if ($isLoggedIn) { ?>
                                <td>
                                    <form action="cust_main.php" method="POST">
                                        <input type="hidden" name="productID" value="<?php echo $p["productID"]; ?>">
                                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $p["stockQty"]; ?>">
                                        <input type="submit" name="add_to_cart" value="Add to cart">
                                    </form>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                </table>
            <?php } ?>
        <?php } ?>

    <?php } else { ?>
        <h2>Change Password</h2>

        <form action="cust_main.php" method="POST">
            Old Password:
            <input type="password" name="oldPassword" required>
            <br><br>

            New Password:
            <input type="password" name="newPassword" required>
            <br><br>

            <input type="submit" name="save_pwd" value="Save New Password">
        </form>

        <br>

        <form action="cust_main.php" method="POST">
            <input type="submit" value="Back to Main Page">
        </form>
    <?php } 
    if ($isLoggedIn) { ?>
    <br>
        <form action="cart.php" method="POST">
            <input type="submit" value="Go to Cart">
        </form>
        <br>
        <form action="orders.php" method="POST">
            <input type="submit" value="View Orders">
        </form>
    <?php } ?>
</body>
</html>