<?php

session_start();

function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the error handler
set_error_handler("errorHandler");

// connection configuration

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";

// check connection
try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

if (!isset($_POST['username']) || !isset($_POST['region']) && !isset($_SERVER['HTTP_REFERER'])) {
    header("location: config.php?logout=true");
    exit();
}

$root = "../users/";
// CREATE ADMIN
$rm = htmlspecialchars($_POST['username']);
$region = htmlspecialchars($_POST['region']);
$rm = strtoupper(trim($rm));
$hashedPassword = password_hash("Password", PASSWORD_DEFAULT);
$key = htmlspecialchars($_POST['newAdminKey']);
$token = hash_hmac('sha256', 'For new admin', $key);

try {
    if (hash_equals($token, $_POST['newAdminToken'])) {

        $validateUser = $conn->prepare("SELECT rm FROM [user]");
        $validateUser->execute();

        $fetchUsers = $validateUser->fetchAll(PDO::FETCH_OBJ);

        if ($fetchUsers) {
            foreach ($fetchUsers as $users) {
                $name = $users->rm;

                try {
                    if ($rm == $name) {
                        echo "exists";
                        exit();
                    } else {
                        $adduser = $conn->prepare("INSERT INTO [user] (admin, rm, region, pass, disabled, firstLogin, reset, resigned, modified) VALUES (1, :rm, :region, :pass, 0, 1, 1, 0, SYSDATETIME())");
                        $adduser->bindParam(":rm", $rm);
                        $adduser->bindParam(":region", $region);
                        $adduser->bindParam(":pass", $hashedPassword);
                        $adduser->execute();

                        $entry = $conn->prepare("SELECT user_id, rm FROM [user] WHERE admin = 1 AND rm = :rm");
                        $entry->bindParam(":rm", $rm);
                        $entry->execute();

                        $createUserFolder = $entry->fetchAll(PDO::FETCH_OBJ);

                        if (count($createUserFolder) == 1) {
                            foreach ($createUserFolder as $add) {
                                $user = $add->rm;
                                $user_id = $add->user_id;

                                if (!is_dir($root . "/" . $user_id . " - " . $user)) {
                                    mkdir($root . "/" . $user_id . " - " . $user);

                                    echo "created";
                                    exit();
                                } else {

                                    echo "invalid";
                                    exit();
                                }
                            }
                        }
                    }
                } catch (PDOException $e) {
                    echo $e->getMessage();
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                    exit();
                }
            }
        } else {
            $adduser = $conn->prepare("INSERT INTO [user] (admin, rm, region, pass, disabled, firstLogin, reset, resigned, modified) VALUES (1, :rm, :region, :pass, 0, 1, 1, 0, SYSDATETIME())");
            $adduser->bindParam(":rm", $rm);
            $adduser->bindParam(":region", $region);
            $adduser->bindParam(":pass", $hashedPassword);
            $adduser->execute();

            $entry = $conn->prepare("SELECT user_id, rm FROM [user] WHERE admin = 1 AND rm = :rm");
            $entry->bindParam(":rm", $rm);
            $entry->execute();

            $createUserFolder = $entry->fetchAll(PDO::FETCH_OBJ);

            if (count($createUserFolder) == 1) {
                foreach ($createUserFolder as $add) {
                    $user = $add->rm;
                    $user_id = $add->user_id;

                    if (!is_dir($root . "/" . $user_id . " - " . $user)) {
                        mkdir($root . "/" . $user_id . " - " . $user);

                        echo "created";
                        exit();
                    } else {

                        echo "invalid";
                        exit();
                    }
                }
            }
        }
    } else {
        echo "invalidcsrf";
        exit();
    }
} catch (PDOException $e) {
    echo $e->getMessage();
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
}
