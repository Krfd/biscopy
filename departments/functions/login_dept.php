<?php

session_start();

if (!isset($_POST['dept']) || !isset($_POST['supervisor']) || !isset($_POST['password']) || !isset($_POST['key']) || !isset($_POST['token'])) {
    header("Location: config.php?logout=true");
}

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

try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

$dept = trim(htmlspecialchars($_POST['dept']));
$supervisor = trim(htmlspecialchars($_POST['supervisor']));
$pass = trim(htmlspecialchars($_POST['password']));
$key = trim(htmlspecialchars($_POST['key']));
$token = hash_hmac('sha256', 'For login supervisor', $key);

try {
    $user = $conn->prepare("SELECT user_id, pass, rm, disabled FROM [user] WHERE rm = :rm AND region = :region");
    $user->bindParam(":rm", $supervisor);
    $user->bindParam(":region", $dept);
    $user->execute();

    $row = $user->fetchAll(PDO::FETCH_OBJ);

    if (hash_equals($token, htmlspecialchars($_POST['token']))) {
        if ($row) {
            foreach ($row as $row) {
                $userpass = $row->pass;
                $user_id = $row->user_id;
                $rm = $row->rm;
                $disabled = $row->disabled;

                if (password_verify($pass, $userpass)) {
                    if ($disabled == 1) {
                        echo "banned";
                        exit();
                    } else {
                        $_SESSION['id'] = $user_id;
                        echo 'authenticate';
                        exit();
                    }
                } else {
                    echo 'incorrect';
                    exit();
                }
            }
        } else {
            echo "unknown";
            exit();
        }
    } else {
        echo "csrf";
        exit();
    }
} catch (PDOException $e) {
    echo $e->getMessage();
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
}
