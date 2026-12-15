<?php
session_start();

include("db2.php");

$dbh = connectDB();

if (!isset($_SESSION['username']))
{
    header("Location: CustomerLogin.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT c.cart_id,
               c.quantity,
               p.product_id,
               p.product_name,
               p.price
        FROM cart c
        JOIN products p
            ON c.product_id = p.product_id
        WHERE c.username = ?";

$stmt = $dbh->prepare($sql);
$stmt->execute([$username]);

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Shopping Cart</title>

</head>

<body>

<h2>Your Shopping Cart</h2>

<?php
if(isset($_SESSION['message']))
{
    echo "<div class='message'>";
    echo $_SESSION['message'];
    echo "</div>";

    unset($_SESSION['message']);
}
?>

<table>

<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Subtotal</th>
    <th>Remove</th>
</tr>

<?php
foreach($result as $row)
{
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
?>

<tr>

<td><?php echo htmlspecialchars($row['product_name']); ?></td>

<td>
$
<?php echo number_format($row['price'],2); ?>
</td>

<td>

<form action="update_cart.php" method="post">

<input type="hidden"
       name="cart_id"
       value="<?php echo $row['cart_id']; ?>">

<input type="number"
       name="quantity"
       value="<?php echo $row['quantity']; ?>"
       min="1"
       style="width:60px;">

<input type="submit"
       value="Update"
       class="button">

</form>

</td>

<td>
$
<?php echo number_format($subtotal,2); ?>
</td>

<td>

<form action="remove_item.php" method="post">

<input type="hidden"
       name="cart_id"
       value="<?php echo $row['cart_id']; ?>">

<input type="submit"
       value="Remove"
       class="remove">

</form>

</td>

</tr>

<?php
}
?>

<tr>
    <td colspan="3">
        <strong>Total</strong>
    </td>

    <td colspan="2">
        <strong>
        $<?php echo number_format($total,2); ?>
        </strong>
    </td>
</tr>

</table>

<br>

<a href="main.php" class="button">
Continue Shopping
</a>

<a href="checkout.php" class="button">
Checkout
</a>

</body>
</html>