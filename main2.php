<!-- NOT USED; kept to show as progress update -->

<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Shop</title>
</head>
<body>

    <h1>Welcome to the Online Shop</h1>

    <!-- Login Button -->
    <form action="CustomerLogin.php" method="GET">
        <input type="submit" value="Login">
    </form>

    <hr>

    <h2>Search Products by Category</h2>

    <form action="search.php" method="GET">

        <label for="category">Select Category:</label>

        <select name="category" id="category">
            <option value="Grocery">Grocery</option>
            <option value="Clothing">Clothing</option>
            <option value="Kitchen">Kitchen</option>
            <option value="Office">Office</option>
        </select>

        <br><br>

        <input type="submit" value="Search">

    </form>

</body>
</html>
