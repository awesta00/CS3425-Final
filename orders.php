<?php
session_start();
include("db.php");

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION["username"];
$orders = getOrders($username);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
</head>
<body>
<h2>Your Orders</h2>

<?php if (count($orders) == 0) { ?>
    <p>You have no orders.</p>
<?php } else { ?>
    <?php foreach ($orders as $order) {
        $items = getOrderItems($order["orderID"]);
    ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <caption>
                <!-- Table header -->
                Order #<?php echo $order["orderID"]; ?>
                - <?php echo $order["orderDate"]; ?>
                - <?php echo $order["status"]; ?>
                - total $<?php echo $order["cost"]; ?>
            </caption>
            <tr>
                <th>Product ID</th>
                <th>Product</th>
                <th>Price at order</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
            <?php foreach ($items as $item) { ?>
                <tr>
                    <td><?php echo $item["productID"]; ?></td>
                    <td><?php echo $item["name"]; ?></td>
                    <td>$<?php echo $item["price"]; ?></td>
                    <td><?php echo $item["quantity"]; ?></td>
                    <td>$<?php echo $item["price"] * $item["quantity"]; ?></td>
                </tr>
            <?php } ?>
        </table>
        <br>
    <?php } ?>
<?php } ?>

<form action="cart.php" method="POST">
    <input type="submit" value="View Cart">
</form>
<br>
<form action="cust_main.php" method="POST">
    <input type="submit" value="Back to Main Page">
</form>

</body>
</html>