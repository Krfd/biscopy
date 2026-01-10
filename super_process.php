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

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";

include("functions/activityLog.php");

$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
$deviceInfo = $hostname;

// INTERNET CONNECTION
try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

if (!isset($_POST['username']) || !isset($_POST['password']) || !isset($_POST['key']) || !isset($_POST['key'])) {
    header("Location: user.php");
    exit();
}

// LOGIN USER
$username = trim(htmlspecialchars($_POST['username']));
$password = trim(htmlspecialchars($_POST['password']));
$key = htmlspecialchars($_POST['key']);
$token = hash_hmac('sha256', 'For super login', $key);

try {

    $user = $conn->prepare("SELECT id, username, password FROM admin WHERE username = :username");
    $user->bindParam(":username", $username);
    $user->execute();

    $rows = $user->fetchAll(PDO::FETCH_OBJ);

    if ($rows) {
        foreach ($rows as $row) {
            if (hash_equals($token, $_POST['token'])) {
                if ($user->rowCount() == 1) {
                    if (password_verify($password, $row->password)) {
                        $_SESSION['id'] = $row->id;

                        actLog($deviceInfo, $row->username, "LOGGED IN - " . $row->username);
                        echo "user";
                        exit();
                    } else {
                        echo "invalid";
                        exit();
                    }
                } else {
                    echo "unknown";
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
    echo $e->getMessage();
    exit();
}
