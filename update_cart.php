<!-- NOT USED; kept to show as progress update -->

<?php
session_start();
include("db2.php");

$cart_id = $_POST['cart_id'];
$quantity = $_POST['quantity'];

$sql = "UPDATE cart
        SET quantity = ?
        WHERE cart_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $quantity, $cart_id);
$stmt->execute();

$_SESSION['message'] = "The quantity was updated.";

header("Location: cart.php");
exit();
?>
