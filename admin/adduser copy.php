<?php

session_start();

function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the error handler
set_error_handler("errorHandler");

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

function redirect($location)
{
    header("location: $location");
    exit();
}

if (!isset($_POST['username']) || !isset($_POST['region']) && !isset($_SERVER['HTTP_REFERER'])) {
    header("location: config.php?logout=true");
    exit();
}

$root = "../users/";
// Login admin
$rm = htmlspecialchars($_POST['username']);
$rm = strtoupper(trim($rm));
$region = trim($_POST['region']);
if (isset($_POST['newRegion'])) {
    $newRegion = trim(($_POST['newRegion']));
    $newRegion = htmlspecialchars_decode($newRegion, ENT_QUOTES);
}

$hashedPassword = password_hash("Password", PASSWORD_DEFAULT);
$key = htmlspecialchars($_POST['key']);
$token = hash_hmac('sha256', 'For new user', $key);

try {
    $stmt = $conn->prepare("SELECT rm, region FROM [user] WHERE rm = :rm OR region = :region");
    $stmt->bindParam(":rm", $rm);
    if (!empty($newRegion)) {
        $stmt->bindParam(":region", $newRegion);
    } else {
        $stmt->bindParam(":region", $region);
    }
    $stmt->execute();

    $fetchStmt = $stmt->fetchAll(PDO::FETCH_OBJ);

    if (!empty($newRegion)) {
        if ($region != "others") {
            $checkRegion = $conn->prepare("SELECT region FROM regionlist WHERE region = :region");
            $checkRegion->bindParam(":region", $newRegion);
            $checkRegion->execute();

            $validateRegion = $checkRegion->fetchAll(PDO::FETCH_OBJ);

            if (count($validateRegion) >= 1) {
                echo "region existed";
                exit();
            }
        }
    }

    if (hash_equals($token, $_POST['token'])) {
        if (count($fetchStmt) >= 1) {
            echo "existed";
            exit();
        } else {

            $selectUser = $conn->prepare("SELECT rm FROM [user]");
            $selectUser->execute();

            $fetchUsers = $selectUser->fetchAll(PDO::FETCH_OBJ);

            if ($fetchUsers) {
                foreach ($fetchUsers as $user) {
                    $user = $user->rm;

                    if ($rm == $user) {
                        echo "exists";
                        exit();
                    }
                }
            }

            $adduser = $conn->prepare("INSERT INTO [user] (admin, rm, region, pass, disabled, firstLogin, reset, modified) VALUES (0, :rm, :region, :pass, 0, 1, 1, SYSDATETIME())");
            $adduser->bindParam(":rm", $rm);
            if (!empty($newRegion)) {
                $adduser->bindParam(":region", $newRegion);
            } else {
                $adduser->bindParam(":region", $region);
            }
            $adduser->bindParam(":pass", $hashedPassword);
            $adduser->execute();

            // ADDING A NEW REGION TO THE LIST
            $selectRegion = $conn->prepare("SELECT region FROM regionlist WHERE region = :region");
            if (!empty($newRegion)) {
                $selectRegion->bindParam(":region", $newRegion);
            } else {
                $selectRegion->bindParam(":region", $region);
            }
            $selectRegion->execute();

            $fetchSelectedRegion = $selectRegion->fetchAll(PDO::FETCH_OBJ);

            if (count($fetchSelectedRegion) < 1) {
                $region = htmlspecialchars($region);
                $insertRegion = $conn->prepare("INSERT INTO regionlist (region) VALUES (:region)");
                if (!empty($newRegion)) {
                    $insertRegion->bindParam(":region", $newRegion);
                } else {
                    $insertRegion->bindParam(":region", $region);
                }
                $insertRegion->execute();
            }

            $entry = $conn->prepare("SELECT user_id, rm FROM [user] WHERE admin = 0 AND rm = :rm");
            $entry->bindParam(":rm", $rm);
            $entry->execute();

            $entries = $entry->fetchAll(PDO::FETCH_ASSOC);

            if ($entry->rowCount() == 1) {
                foreach ($entries as $key) {
                    $rm = $key['rm'];
                    $ids = $key['user_id'];

                    if (!is_dir($root . "/" . $ids . " - " . $rm)) {
                        mkdir($root . "/" . $ids . " - " . $rm);
                        mkdir($root . "/" . $ids . " - " . $rm . "/profile");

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
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        echo "invalidcsrf";
        exit();
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "error";
    exit();
}
