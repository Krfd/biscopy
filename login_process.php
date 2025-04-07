<?php

session_start();

function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the error handler
set_error_handler("errorHandler");

// connection configuration

$servername = "192.168.101.68";
$db = "BPHUB_TEST";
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

if (!isset($_POST['rm']) || !isset($_POST['password']) || !isset($_POST['key']) || !isset($_POST['key'])) {
    header("Location: index.php");
    exit();
}
// Login user
$rm = htmlspecialchars($_POST['rm']);
$pass = htmlspecialchars($_POST['password']);
$key = htmlspecialchars($_POST['key']);
$token = hash_hmac('sha256', 'For login', $key);

try {

    $query = $conn->prepare("SELECT user_id, admin, rm, pass, disabled FROM [user] WHERE rm = :rm");
    $query->bindParam(":rm", $rm);
    $query->execute();

    $rows = $query->fetchAll(PDO::FETCH_OBJ);

    if ($rows) {
        foreach ($rows as $row) {
            if (hash_equals($token, $_POST['token'])) {
                if (password_verify($pass, $row->pass)) {
                    if ($row->disabled == 1) {
                        echo "banned";
                        exit();
                    } else {
                        if ($row->admin == 1 && $row->rm == $rm) {
                            $_SESSION['id'] = $row->user_id;
                            echo "admin";
                            exit();
                        } elseif ($row->admin && $row->rm != $rm) {
                            echo "invalid";
                            exit();
                        } else {
                            if ($row->admin == 0 && $row->rm == $rm) {
                                $_SESSION['id'] = $row->user_id;
                                echo "user";
                                exit();
                            } else {
                                echo "invalid";
                                exit();
                            }
                        }
                    }
                } else {
                    echo "invalid";
                    exit();
                }
            } else {
                echo "invalidcsrf";
                exit();
            }
        }
    } else {
        echo "unknown";
        exit();
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo $e->getMessage();
    exit();
}
