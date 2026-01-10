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
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
$deviceInfo = $hostname;

try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", "sa", $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    header("Location: maintenance.php");
    exit();
}

function redirect($location)
{
    header("location: $location");
    exit();
}

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

$user_id = htmlspecialchars($_SESSION['id']);

try {
    $user = $conn->prepare("SELECT user_id, rm, region, profile, disabled, firstLogin, modified FROM [user] WHERE user_id = :id");
    $user->bindParam(":id", $user_id);
    $user->execute();

    $fetchUser = $user->fetchAll(PDO::FETCH_OBJ);

    if ($fetchUser) {
        foreach ($fetchUser as $row) {
            $user_id = $row->user_id;
            $userName = $row->rm;
            $region = $row->region;
            $profile = $row->profile;
            $disabled = $row->disabled;
            $firstLogin = $row->firstLogin;
            $created = $row->modified;
        }
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    session_write_close();

    include("functions/activityLog.php");
    actLog($deviceInfo, $userName, 'LOGGED OUT - ' . $userName);

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

    header('Location: index.php');
    exit();
}
