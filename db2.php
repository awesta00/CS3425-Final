<!-- NOT USED; kept to show as progress update -->
<?php
function connectDB()
{
    $config = parse_ini_file("/local/my_web_files/adwestan/db.ini");
    $dbh = new PDO($config['dsn'], $config['username'], $config['password']);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $dbh;
}

function authenticateEmp($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);
        $statement = $dbh->prepare(
            "SELECT username, employeeID, hasTempPwd FROM employee " .
            "WHERE username = :username AND password = :password"
        );
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $statement->execute();
        $row = $statement->fetch();
        $dbh = null;
        return $row;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function authenticateCust($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);
        $statement = $dbh->prepare(
            "SELECT username, customerID FROM customer " .
            "WHERE username = :username AND password = :password"
        );
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $statement->execute();
        $row = $statement->fetch();
        $dbh = null;
        return $row;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function usernameExists($username) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT customerID FROM customer WHERE username = :username");
        $statement->bindParam(":username", $username);
        $statement->execute();
        $row = $statement->fetch();
        $dbh = null;

        if ($row) {
            return true;
        } else {
            return false;
        }
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function registerCust($firstName, $lastName, $username, $password, $email, $shippingAddress) {
    if (usernameExists($username)) {
        return "taken";
    }

    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $password);
        $statement = $dbh->prepare(
            "INSERT INTO customer (username, password, firstName, lastName, email, shippingAddress) " .
            "VALUES (:username, :password, :firstName, :lastName, :email, :shippingAddress)"
        );
        $statement->bindParam(":username", $username);
        $statement->bindParam(":password", $hashed);
        $statement->bindParam(":firstName", $firstName);
        $statement->bindParam(":lastName", $lastName);
        $statement->bindParam(":email", $email);
        $statement->bindParam(":shippingAddress", $shippingAddress);
        $ok = $statement->execute();
        $dbh = null;

        if ($ok) {
            return "ok";
        } else {
            return "error";
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            return "taken";
        }
        return "error";
    }
}

function updateEmpPwd($empID, $newPasswd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $newPasswd);
        $statement = $dbh->prepare(
            "UPDATE employee SET password = :password, hasTempPwd = 0 " .
            "WHERE employeeID = :empID"
        );
        $statement->bindParam(":password", $hashed);
        $statement->bindParam(":empID", $empID);
        $statement->execute();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
// -------------- Customer Main ----------------
// change password
function changeCustPwd($username, $oldPasswd, $newPasswd) {
    // Confirm old pwd
    $cust = authenticateCust($username, $oldPasswd);
    if (!$cust) {
        return "Old password is incorrect.";
    }

    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $newPasswd);
        $statement = $dbh->prepare(
            "UPDATE customer SET password = :password WHERE username = :username"
        );
        $statement->bindParam(":password", $hashed);
        $statement->bindParam(":username", $username);
        $statement->execute();
        $dbh = null;
        return "ok";
    } catch (PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

// list rows from categoryt
function listCategory() {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT categoryName FROM category ORDER BY categoryName");
        $statement->execute();
        $rows = $statement->fetchAll();
        $dbh = null;
        return $rows;
    } catch (PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

// list single category
function listSingleCategory($categoryName) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare(
            "SELECT productID, name, description, price, stockQty " .
            "FROM product WHERE categoryName = :category AND discontinued = 0 " .
            "ORDER BY productID");
        $statement->bindParam(":category", $categoryName);
        $statement->execute();
        $rows = $statement->fetchAll();
        $dbh = null;
        return $rows;
    } catch (PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

// CART STUFF
function insertIntoCart($user, $id, $quant) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("INSERT INTO cart (customerID, productID, quantity) " .
                           "SELECT customerID, :productID, :quantity FROM customer WHERE username = :username " .
                           "ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":productID", $id);
        $statement->bindParam(":quantity", $quant);
        $statement->execute();
        $dbh = null;
    } catch (PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

function displayCart($user) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT p.productID, p.name, p.description, p.price, c.quantity " .
                                   "FROM cart c JOIN customer u ON c.customerID = u.customerID " .
                                   "JOIN product p ON c.productID = p.productID " .
                                   "WHERE u.username = :username");
        $statement->bindParam(":username", $user);
        $statement->execute();
        $rows = $statement->fetchAll();
        $dbh = null;
        return $rows;
    } catch (PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}
// -------------- Employee main ---------------------------

// Get products for emp main page table
function getAllProducts() {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare(
            "SELECT productID, name, categoryName, price, stockQty, threshold, discontinued " .
            "FROM product ORDER BY productID"
        );
        $statement->execute();
        $rows = $statement->fetchAll();
        $dbh = null;
        return $rows;
    } catch (PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

// Get single product
function getProductByID($productID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare(
            "SELECT productID, name, categoryName, price, stockQty, threshold, discontinued " .
            "FROM product WHERE productID = :productID"
        );
        $statement->bindParam(":productID", $productID);
        $statement->execute();
        $row = $statement->fetch();
        $dbh = null;
        return $row;
    } catch (PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

// update product stock and log to productHistory
function restockProduct($productID, $newStock, $empID) {
    try {
        $dbh = connectDB();
        $dbh->beginTransaction();

        // get current stock
        $stmt = $dbh->prepare("SELECT stockQty FROM product WHERE productID = :productID");
        $stmt->bindParam(":productID", $productID);
        $stmt->execute();
        $oldStock = $stmt->fetchColumn();

        // Update stock
        $update = $dbh->prepare("UPDATE product SET stockQty = :newStock WHERE productID = :productID");
        $update->bindParam(":newStock", $newStock);
        $update->bindParam(":productID", $productID);
        $update->execute();

        // Log stock change
        $log = $dbh->prepare("CALL log_product_update(:productID, 'UPDATE', NULL, NULL, :oldStock, :newStock, :empID, NULL, NULL)");
        $log->bindParam(":productID", $productID);
        $log->bindParam(":oldStock", $oldStock);
        $log->bindParam(":newStock", $newStock);
        $log->bindParam(":empID", $empID);
        $log->execute();

        $dbh->commit();
        $dbh = null;
        return true;
    } catch (PDOException $e) {
        if ($dbh->inTransaction()) {
            $dbh->rollBack();
        }
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

// Update product price and log to productHistory
function updateProductPrice($productID, $newPrice, $empID) {
    try {
        $dbh = connectDB();
        $dbh->beginTransaction();

        // Get current price
        $stmt = $dbh->prepare("SELECT price FROM product WHERE productID = :productID");
        $stmt->bindParam(":productID", $productID);
        $stmt->execute();
        $oldPrice = $stmt->fetchColumn();

        // Update price
        $update = $dbh->prepare("UPDATE product SET price = :newPrice WHERE productID = :productID");
        $update->bindParam(":newPrice", $newPrice);
        $update->bindParam(":productID", $productID);
        $update->execute();

        // log price change
        $log = $dbh->prepare("CALL log_product_update(:productID, 'UPDATE', :oldPrice, :newPrice, NULL, NULL, :empID, NULL, NULL)");
        $log->bindParam(":productID", $productID);
        $log->bindParam(":oldPrice", $oldPrice);
        $log->bindParam(":newPrice", $newPrice);
        $log->bindParam(":empID", $empID);
        $log->execute();

        $dbh->commit();
        $dbh = null;
        return true;
    } catch (PDOException $e) {
        if ($dbh->inTransaction()) {
            $dbh->rollBack();
        }
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

// Get stock history for certain product
function getStockHistory($productID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare(
            "SELECT h.changedAt, h.action, h.oldStock, h.newStock, h.orderID, e.username AS empUser, c.username AS custUser " .
            "FROM productHistory h LEFT JOIN employee e ON h.employeeID = e.employeeID " .
            "LEFT JOIN orders o ON h.orderID = o.orderID LEFT JOIN customer c ON o.customerID = c.customerID " .
            "WHERE h.productID = :productID AND h.newStock IS NOT NULL " .
            "ORDER BY h.changedAt ASC"
        );
        $statement->bindParam(":productID", $productID);
        $statement->execute();
        $rows = $statement->fetchAll();
        $dbh = null;
        return $rows;
    } catch (PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

// Get price history for certain product
function getPriceHistory($productID) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare(
            "SELECT h.changedAt, h.action, h.oldPrice, h.newPrice, e.username AS empUser " .
            "FROM productHistory h LEFT JOIN employee e ON h.employeeID = e.employeeID " .
            "WHERE h.productID = :productID AND h.newPrice IS NOT NULL " .
            "ORDER BY h.changedAt ASC"
        );
        $statement->bindParam(":productID", $productID);
        $statement->execute();
        $rows = $statement->fetchAll();
        $dbh = null;
        return $rows;
    } catch (PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

function updateCartQuantity($username, $productID, $quantity)
{
    try {
        $dbh = connectDB();
 
        $statement = $dbh->prepare(
            "UPDATE cart c
             JOIN customer u ON c.customerID = u.customerID
             SET c.quantity = :quantity
             WHERE u.username = :username
             AND c.productID = :productID"
        );
 
        $statement->bindParam(":quantity", $quantity);
        $statement->bindParam(":username", $username);
        $statement->bindParam(":productID", $productID);
 
        $statement->execute();
 
        $dbh = null;
        return true;
 
    } catch(PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}




function removeFromCart($username, $productID)
{
    try {
        $dbh = connectDB();

        $statement = $dbh->prepare(
            "DELETE c
             FROM cart c
             JOIN customer u ON c.customerID = u.customerID
             WHERE u.username = :username
             AND c.productID = :productID"
        );

        $statement->bindParam(":username", $username);
        $statement->bindParam(":productID", $productID);

        $statement->execute();

        $dbh = null;
        return true;

    } catch(PDOException $e) {
        print "Error! " . $e->getMessage() . "<br/>";
        die();
    }
}

function checkout($username)
{
    try
    {
        $dbh = connectDB();

        $dbh->beginTransaction();

        // Get customer ID
        $statement = $dbh->prepare(
            "SELECT customerID
             FROM customer
             WHERE username = :username"
        );

        $statement->bindParam(":username", $username);
        $statement->execute();

        $customer = $statement->fetch();
        $customerID = $customer['customerID'];

        // Get cart contents
        $statement = $dbh->prepare(
            "SELECT p.productID,
                    p.name,
                    p.price,
                    p.stockQty,
                    c.quantity
             FROM cart c
             JOIN product p
             ON c.productID = p.productID
             WHERE c.customerID = :customerID"
        );

        $statement->bindParam(":customerID", $customerID);
        $statement->execute();

        $items = $statement->fetchAll();

        // Check inventory
        foreach ($items as $item)
        {
            if ($item['quantity'] > $item['stockQty'])
            {
                $dbh->rollBack();

                return "Not enough stock for "
                    . $item['name']
                    . ". Only "
                    . $item['stockQty']
                    . " left.";
            }
        }

        // Create order
        $statement = $dbh->prepare(
            "INSERT INTO orders(customerID)
             VALUES(:customerID)"
        );

        $statement->bindParam(":customerID", $customerID);
        $statement->execute();

        $orderID = $dbh->lastInsertId();

        // Add items to order and reduce stock
        foreach ($items as $item)
        {
            $statement = $dbh->prepare(
                "INSERT INTO hasItem
                (orderID, productID, quantity, price)
                VALUES
                (:orderID, :productID, :quantity, :price)"
            );

            $statement->execute([
                ':orderID' => $orderID,
                ':productID' => $item['productID'],
                ':quantity' => $item['quantity'],
                ':price' => $item['price']
            ]);

            $statement = $dbh->prepare(
                "UPDATE product
                 SET stockQty = stockQty - :quantity
                 WHERE productID = :productID"
            );

            $statement->execute([
                ':quantity' => $item['quantity'],
                ':productID' => $item['productID']
            ]);
        }

        // Clear cart
        $statement = $dbh->prepare(
            "DELETE FROM cart
             WHERE customerID = :customerID"
        );

        $statement->bindParam(":customerID", $customerID);
        $statement->execute();

        $dbh->commit();

        return true;
    }
    catch(PDOException $e)
    {
        if ($dbh->inTransaction())
        {
            $dbh->rollBack();
        }

        return "Checkout failed: " . $e->getMessage();
    }
}
?>
