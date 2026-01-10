<?php

session_start();

function errorHandler($errno, $errstr, $errfile, $errline)
{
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

function redirect($location)
{
    header("location: $location");
    exit();
}

if (!isset($_SESSION['id'])) {
    redirect('../user.php');
}

$id = htmlspecialchars($_SESSION['id']);

try {
    $user = $conn->prepare("SELECT id, username, firstLogin, reset, modified FROM admin WHERE id = :id");
    $user->bindParam(":id", $id);
    $user->execute();

    $rows = $user->fetchAll(PDO::FETCH_OBJ);

    if ($rows) {
        foreach ($rows as $row) {
            $user_id = $row->id;
            $username = $row->username;
            $firstLogin = $row->firstLogin;
            $reset = $row->reset;
            $created = $row->modified;
        }
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
    $deviceInfo = $hostname;

    include("../functions/activityLog.php");
    actLog($deviceInfo, $username, 'LOGGED OUT - ' . $username);

    redirect('../user.php');
    exit();
}
