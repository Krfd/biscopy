<?php

session_start();

function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

set_error_handler("errorHandler");

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password, $options);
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
$rm = $_POST['username'];
$region = $_POST['region'];
$rm = strtoupper(trim($rm));
if (isset($_POST['regions'])) {
    $regions = implode(', ', $_POST['regions']);
} else {
    $regions = NULL;
}
$hashedPassword = password_hash("Password", PASSWORD_DEFAULT);
$key = $_POST['newAdminKey'];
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
                        $adduser = $conn->prepare("INSERT INTO [user] (admin, rm, region, pass, areas, disabled, firstLogin, resigned, modified) 
                        VALUES (1, :rm, :region, :pass, :areas, 0, 1, 0, SYSDATETIME())");
                        $adduser->bindParam(":rm", $rm);
                        $adduser->bindParam(":region", $region);
                        $adduser->bindParam(":pass", $hashedPassword);
                        $adduser->bindParam(":areas", $regions);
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
            $adduser = $conn->prepare("INSERT INTO [user] (admin, rm, region, pass, areas, disabled, firstLogin, resigned, modified) 
            VALUES (1, :rm, :region, :pass, :areas, 0, 1, 0, SYSDATETIME())");
            $adduser->bindParam(":rm", $rm);
            $adduser->bindParam(":region", $region);
            $adduser->bindParam(":pass", $hashedPassword);
            $adduser->bindParam(":areas", $regions);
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
