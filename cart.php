<?php
session_start();
include("db.php");

if (!isset($_SESSION["username"])) {
    header("Location:login.php");
    exit();
}

$username = $_SESSION["username"];

$message = "";

/* UPDATE ITEM */
if (isset($_POST["update"])) {

    $productID = $_POST["productID"];
    $quantity = $_POST["quantity"];

    updateCartQuantity($username, $productID, $quantity);

    header("Location: cart.php");
    exit();
}

/* REMOVE ITEM */
if (isset($_POST["remove"])) {

    $productID = $_POST["productID"];

    removeFromCart($username, $productID);

    header("Location: cart.php");
    exit();
}

/* CHECKOUT */
if (isset($_POST["checkout"])) {

    $result = checkout($username);

    if ($result === true) {
        $message = "Thank you! Your order was placed successfully.";
    } else {
        $message = $result;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
</head>

<body>

<h2>Your Shopping Cart</h2>

<?php
if ($message != "") {
    echo "<p><strong>$message</strong></p>";
}

$cartItems = displayCart($username);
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
            <th>Action</th>
        </tr>

        <?php foreach ($cartItems as $item) {

            $subtotal = $item["price"] * $item["quantity"];
            $total += $subtotal;
        ?>

        <tr>
            <td><?php echo $item["name"]; ?></td>
            <td><?php echo $item["description"]; ?></td>
            <td>
                $<?php echo number_format($item["price"], 2); ?>
            </td>

            <td>

                <form method="POST">

                    <input
                        type="hidden"
                        name="productID"
                        value="<?php echo $item['productID']; ?>">

                    <input
                        type="number"
                        name="quantity"
                        value="<?php echo $item['quantity']; ?>"
                        min="1"
                        style="width:60px;">

                    <input
                        type="submit"
                        name="update"
                        value="Update">
            </td>

            <td>
                $<?php echo number_format($subtotal, 2); ?>
            </td>
            <td>
                    <input
                        type="submit"
                        name="remove"
                        value="Remove">

                </form>
            </td>
        </tr>
        <?php } ?>

    </table>

    <p>
        <strong>
            Total: $<?php echo number_format($total, 2); ?>
        </strong>
    </p>

    <form method="POST">
        <input type="submit"
               name="checkout"
               value="Checkout">
    </form>

<?php } ?>

<br>
<form action="orders.php" method="POST">
    <input type="submit" value="View Orders">
</form>
    <br>
<form action="cust_main.php" method="POST">
    <input type="submit" value="Back to Main Page">
</form>

</body>
</html>