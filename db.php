<?php
function connectDB()
{
$config = parse_ini_file("/local/my_web_files/adwestan/db.ini");
$dbh = new PDO($config['dsn'], $config['username'], $config['password']);
$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
return $dbh;
}

//return number of rows matching the given user and passwd.
function authenticateEmp($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd); //Use PHP's hash function, same as sha2()
        $statement = $dbh->prepare("SELECT username, employeeID, hasTempPwd FROM employee ".
                                    "where username = :username and password = :password");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        //TODO: bind the password parameter
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row;
    }catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
    }
}

function authenticateCust($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd); //Use PHP's hash function, same as sha2()
        $statement = $dbh->prepare("SELECT username, customerID FROM customer ".
                                    "where username = :username and password = :password");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row;
    }catch (PDOException $e) {
            print "Error!" . $e->getMessage() . "<br/>";
            die();
    }
}

function usernameExists($username) {
    if (usernameExists($username)) {
        return "taken";
    }
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $password);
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
        return $ok;
    } catch (PDOException $e) {
        return false;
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

function get_accounts($user) {
//connect to database
//retrieve the data and display
    try {
        //TODO: replace ??? to connect to the database
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT account_no, balance FROM lab8_accounts where username =
                                    :username ");
        //TODO: replace ??? to bind the username parameter and execute the statement
        $statement->bindParam(":username", $user);
        $statement->execute();
        $result = $statement->fetchAll();
        $dbh = null;
        return $result;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function transfer($from, $to, $amount, $user) {
    try {
        $dbh = connectDB();
        $dbh->beginTransaction();
        // check if there are enough balance in the from account
        $statement = $dbh->prepare("select balance from lab8_accounts where account_no=:from ");
        $statement->bindParam(":from", $from);
        $result = $statement->execute();
        $row = $statement->fetch();
        // if the from account exists
        if ($row) {
            $currentBalance = $row[0];
        if ($currentBalance < $amount) {
            $dbh->rollBack();
            $dbh = null;
        return "Not enough balance in $from";
        }
        } else {
            $dbh->rollBack();
            $dbh = null;
            return "Account $from does not exist";
        }
        // withdraw the money from the source account
        $statement = $dbh->prepare("update lab8_accounts set balance = balance - :amount " .
                                    "where account_no=:from");
        //bind the parameter and execute the statement
        $statement->bindParam(":amount", $amount);
        $statement->bindParam(":from", $from);
        $statement->execute();
        //find the rowcount that has been updated
        $rowCount = $statement->rowCount();
        if ($rowCount != 1) {
            $dbh->rollback();
            return "Something is not right because the total number of rows that will be affected is " .
            $rowCount;
        }
        //deposit the money from the source account
        $statement = $dbh->prepare("UPDATE lab8_accounts SET balance = balance + :amount WHERE account_no = :to");
        $statement->bindParam(":amount", $amount);
        $statement->bindParam(":to", $to);
        $statement->execute();

        //find the rowcount that has been updated.
        // if it is not 1, then roll back the transaction and then return an error message
        $rowCount = $statement->rowCount();
        if ($rowCount != 1) {
            $dbh->rollBack();
            $dbh = null;
            return "Something is not right because the total number of rows that will be affected is " .
            $rowCount;
        }
        
        // commit the transaction
        $dbh->commit();
        $dbh = null;
        return "Money has been transfered successfully";
    } catch (Exception $e) {
        $dbh->rollBack();
        echo "Failed: " . $e->getMessage();
    }
}
?>