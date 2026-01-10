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
    redirect('../index.php');
}

$user_id = htmlspecialchars($_SESSION['id']);

try {
    $user = $conn->prepare("SELECT user_id, admin, rm, region, areas, firstLogin, modified FROM [user] WHERE user_id = :id");
    $user->bindParam(":id", $user_id);
    $user->execute();

    $rows = $user->fetchAll(PDO::FETCH_OBJ);

    if ($rows) {
        foreach ($rows as $row) {
            $user_id = $row->user_id;
            $admin = $row->admin;
            $username = $row->rm;
            $userRegion = $row->region;
            $areaResponsibility = $row->areas;
            $firstLogin = $row->firstLogin;
            $created = $row->modified;
        }
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Logout functionality
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
    $deviceInfo = $hostname;

    include("../functions/activityLog.php");
    actLog($deviceInfo, $username, 'LOGGED OUT - ' . $username);

    redirect('../index.php');
    exit();
}
