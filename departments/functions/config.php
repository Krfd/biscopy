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

if (!isset($_SESSION['id'])) {
    redirect('../index.php');
}

$user_id = htmlspecialchars($_SESSION['id']);

try {
    $user = $conn->prepare("SELECT user_id, rm, region, profile, disabled, firstLogin, modified FROM [user] WHERE user_id = :user_id");
    $user->bindParam(":user_id", $user_id);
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
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "Error: " . $e->getMessage();
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
    $deviceInfo = $hostname;

    include("../../functions/activityLog.php");
    actLog($deviceInfo, $userName, 'LOGGED OUT - ' . $userName);

    redirect("../index.php");
    exit();
}
