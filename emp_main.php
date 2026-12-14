<?php
session_start();
require "db.php";

// send back ops!
if (!isset($_SESSION["username"]) || $_SESSION["role"] != "employee" || isset($_SESSION["must_reset_pwd"])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Select button (product ID)
$selectedID = 0;
if (isset($_POST["select_id"])) {
    $selectedID = $_POST["select_id"];
} else if (isset($_POST["productID"])) {
    $selectedID = $_POST["productID"];
}

// Price update
if (isset($_POST["save_price"])) {
    $productID = $_POST["productID"];
    $newPrice = $_POST["new_price"];

    if ($newPrice >= 0) {
        updateProductPrice($productID, $newPrice, $_SESSION["empID"]);
        $message = "Price updated.";
    } else {
        $message = "Price must be >= 0";
    }
}

// Restock update
if (isset($_POST["save_stock"])) {
    $productID = $_POST["productID"];
    $newStock = $_POST["new_stock"];

    if ($newStock >= 0) {
        restockProduct($productID, $newStock, $_SESSION["empID"]);
        $message = "Stock updated.";
    } else {
        $message = "Stock quantity must be >= 0";
    }
}

$products = getAllProducts();
$selectedProduct = null;
$stockHistory = [];
$priceHistory = [];

// If product selected -> display item + stock/price history
if ($selectedID > 0) {
    $selectedProduct = getProductByID($selectedID);
    if ($selectedProduct) {
        $stockHistory = getStockHistory($selectedID);
        $priceHistory = getPriceHistory($selectedID);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Emp Main</title>
</head>
<body>
    <form action="login.php" method="post">
        <p align="right">
            <input type="submit" value="logout" name="logout">
        </p>
    </form>
    
    <p align="left">Welcome <?php echo htmlspecialchars($_SESSION["username"]); ?></p>
    <h2>Employee Main Page</h2>
    <h3>Products</h3>
    <p>Select a product to change its price, restock it, or view its history.</p>

    <?php if ($message != "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Threshold</th>
            <th>Status</th>
            <th></th>
        </tr>
        <!-- list each product -->
        <?php foreach ($products as $p) { ?>
            <tr>
                <td><?php echo $p["productID"]; ?></td>
                <td><?php echo htmlspecialchars($p["name"]); ?></td>
                <td><?php echo htmlspecialchars($p["categoryName"]); ?></td>
                <td>$<?php echo htmlspecialchars($p["price"]); ?></td>
                <td><?php echo $p["stockQty"];
                    if ($p["stockQty"] < $p["threshold"]) {
                        echo " low";
                    }
                    ?>
                </td>
                <td><?php echo $p["threshold"]; ?></td>
                <td><?php
                    if ($p["discontinued"]) {
                        echo "discontinued";
                    } else {
                        echo "active";
                    }
                    ?></td>
                <td>
                    <form action="emp_main.php" method="post">
                        <input type="hidden" name="select_id" value="<?php echo $p["productID"]; ?>">
                        <input type="submit" name="select_btn" value="Select">
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

    <?php if ($selectedProduct) { ?>
        <hr>
        <h3><?php echo htmlspecialchars($selectedProduct["name"]); ?> (product <?php echo $selectedProduct["productID"]; ?>)</h3>

        <!-- Change price, restock buttons -->
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <td>
                    <h4>Change price</h4>
                    <form action="emp_main.php" method="post">
                        <input type="hidden" name="productID" value="<?php echo $selectedProduct["productID"]; ?>">
                        <p>New price ($)<br>
                        <input type="number" step="0.01" min="0" name="new_price" value="<?php echo htmlspecialchars($selectedProduct["price"]); ?>" required></p>
                        <input type="submit" name="save_price" value="Save price">
                    </form>
                </td>
                <td>
                    <h4>Restock</h4>
                    <form action="emp_main.php" method="post">
                        <input type="hidden" name="productID" value="<?php echo $selectedProduct["productID"]; ?>">
                        <p>New stock quantity (now <?php echo $selectedProduct["stockQty"]; ?>)<br>
                        <input type="number" min="0" name="new_stock" value="<?php echo $selectedProduct["stockQty"]; ?>" required></p>
                        <input type="submit" name="save_stock" value="Save stock">
                    </form>
                </td>
            </tr>
        </table>

        <!-- Stock history ----------------------->
        <h4>Stock history</h4>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>When</th>
                <th>Action</th>
                <th>Old stock</th>
                <th>New stock</th>
                <th>Change</th>
                <th>By</th>
                <th>Order</th>
            </tr>

            <?php foreach ($stockHistory as $row) {
                $oldS = $row["oldStock"];
                $newS = $row["newStock"];
            // calc stock difference (or leave blank)
                if ($row["action"] == "INSERT" || $oldS == null) {
                    $oldStock = "---";
                    $diff = $newS;
                } else {
                    $oldStock = $oldS;
                    $diff = $newS - $oldS;
                }

                if ($diff > 0) {
                    $changeDisplay = "+" . $diff;
                } else {
                    $changeDisplay = $diff;
                }
            // is it customer or employee making change?
                if (!empty($row["empUser"])) {
                    $byDisplay = htmlspecialchars($row["empUser"]) . " (employee)";
                } else if (!empty($row["custUser"])) {
                    $byDisplay = htmlspecialchars($row["custUser"]) . " (customer)";
                } else {
                    $byDisplay = "";
                }

                // add order number (if is customer)
                $order = "";
                if (!empty($row["orderID"])) {
                    $order = htmlspecialchars($row["orderID"]);
                }
            ?>
                <!-- fill out table -->
                <tr>
                    <td><?php echo htmlspecialchars($row["changedAt"]); ?></td>
                    <td><?php echo htmlspecialchars($row["action"]); ?></td>
                    <td><?php echo $oldStock; ?></td>
                    <td><?php echo $newS; ?></td>
                    <td><?php echo $changeDisplay; ?></td>
                    <td><?php echo $byDisplay; ?></td>
                    <td><?php echo $order; ?></td>
                </tr>
            <?php } ?>
        </table>

        <!-- Price history ----------------------->
        <h4>Price history</h4>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>When</th>
                <th>Action</th>
                <th>Old price</th>
                <th>New price</th>
                <th>Change</th>
                <th>By</th>
            </tr>
            <?php foreach ($priceHistory as $row) {
                $oldP = $row["oldPrice"];
                $newP = $row["newPrice"];

                // calc price percent change; old price
                if ($row["action"] == "INSERT" || $oldP == null || $oldP == 0) {
                    $oldPrice = "---";
                    $percentChg = "---";
                } else {
                    $oldPrice = "$" . htmlspecialchars($oldP);
                    $percent = (($newP - $oldP) / $oldP) * 100;
                    if ($percent > 0) {
                        $percentChg = "+" . round($percent, 1) . "%";
                    } else {
                        $percentChg = round($percent, 1) . "%";
                    }
                }
                
                $empDisplay = "";
                if (!empty($row["empUser"])) {
                    $empDisplay = htmlspecialchars($row["empUser"]);
                }
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["changedAt"]); ?></td>
                    <td><?php echo htmlspecialchars($row["action"]); ?></td>
                    <td><?php echo $oldPrice; ?></td>
                    <td>$<?php echo htmlspecialchars($newP); ?></td>
                    <td><?php echo $percentChg; ?></td>
                    <td><?php echo $empDisplay; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
</body>
</html>