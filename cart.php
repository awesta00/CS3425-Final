<?php
session_start();
include("db.php");

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html>
<head>
<title>Shopping Cart</title>

</head>

<body>

<h2>Your Shopping Cart</h2>

<?php
$cartItems = displayCart($_SESSION["username"]);
$total = 0;
?>

<?php if (count($cartItems) == 0) { ?>
    <p>Your cart is empty.</p>
<?php } else { ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Product</th>
            <th>Description</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($cartItems as $item) { 
            $subtotal = $item["price"] * $item["quantity"];
            $total += $subtotal;
        ?>
            <tr>
                <td><?php echo htmlspecialchars($item["name"]); ?></td>
                <td><?php echo htmlspecialchars($item["description"]); ?></td>
                <td>$<?php echo htmlspecialchars($item["price"]); ?></td>
                <td><?php echo $item["quantity"]; ?></td>
                <td>$<?php echo number_format($subtotal, 2); ?></td>
            </tr>
        <?php } ?>
    </table>
    <p><strong>Total: $<?php echo number_format($total, 2); ?></strong></p>
<?php } ?>

<form action="cust_main.php" method="POST">
            <input type="submit" value="Back to Main Page">
        </form>

</body>
</html>
