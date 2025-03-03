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

// ADD COMPANY
if (isset($_POST['addCompany']) && $_SERVER['HTTP_REFERER']) {
    $company = htmlspecialchars($_POST['company']);
    $url = $_SERVER['HTTP_REFERER'];

    $checkCmpny = $conn->prepare("SELECT companyName FROM company WHERE companyName = :company");
    $checkCmpny->bindParam(":company", $company);
    $checkCmpny->execute();

    $fetchCompany = $checkCmpny->fetchAll(PDO::FETCH_OBJ);

    if (count($fetchCompany) > 0) {
        redirect($url);
    } else {
        $insertcompany = $conn->prepare("INSERT INTO company (companyName, removed, def) VALUES (:companyName, 0, 0)");
        $insertcompany->bindParam(":companyName", $company);
        $insertcompany->execute();
    }
    redirect($url);
}

// user id is stored for session all over the pages
$user_id = htmlspecialchars($_SESSION['id']);

try {
    $user = $conn->prepare("SELECT user_id, admin, rm, region,firstLogin, reset, modified FROM [user] WHERE user_id = :id");
    $user->bindParam(":id", $user_id);
    $user->execute();

    $rows = $user->fetchAll(PDO::FETCH_OBJ);

    if ($rows) {
        foreach ($rows as $row) {
            $user_id = $row->user_id;
            $admin = $row->admin;
            $username = $row->rm;
            $userRegion = $row->region;
            $firstLogin = $row->firstLogin;
            $reset = $row->reset;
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
    redirect('../index.php');
    exit();
}
