<!-- NOT USED; kept to show as progress update -->

<?php
session_start();
include("db2.php");

$cart_id = $_POST['cart_id'];

$sql = "DELETE FROM cart
        WHERE cart_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cart_id);
$stmt->execute();

$_SESSION['message'] = "The item was removed from your cart.";

header("Location: cart.php");
exit();
?>
