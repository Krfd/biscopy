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
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

// check connection
try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

$region = isset($_GET['region']) ? $_GET['region'] : null;

if ($region) {
    // $fetch = $conn->prepare(
    //     "SELECT DISTINCT branch FROM branches WHERE area = :area OR area = NULL"
    // );
    // $fetch->bindParam(":area", $region);
    // $fetch->execute();

    $fetch = $conn->prepare("SELECT DISTINCT branch FROM [WH_SEQUENCE].dbo.WH_INFO WHERE region = :region");
    $fetch->bindParam(":region", $region);
    $fetch->execute();

    $fetchBranches = $fetch->fetchAll(PDO::FETCH_ASSOC);

    if (count($fetchBranches) <= 0) {
        // $fetch = $conn->prepare("SELECT DISTINCT branch FROM branches");
        $fetch = $conn->prepare("SELECT [branch], HUB, WHTYPEFROM [WH_SEQUENCE].dbo.WH_INFO WHERE LEN(HUB) >= 4 AND ((WHTYPE <> 'M' OR WHTYPE IS NULL) OR (WHTYPE = 'M' AND LEN(HUB) = 4 AND HUB != 'NWC1')) AND branch != 'OTON'");
        $fetch->execute();
        $fetchBranches = $fetch->fetchAll(PDO::FETCH_ASSOC);
    }
} else {
    // $fetch = $conn->prepare("SELECT DISTINCT branch FROM branches");
    $fetch = $conn->prepare("SELECT [branch], HUB, WHTYPE FROM [WH_SEQUENCE].dbo.WH_INFO WHERE LEN(HUB) >= 4 AND ((WHTYPE <> 'M' OR WHTYPE IS NULL) OR (WHTYPE = 'M' AND LEN(HUB) = 4 AND HUB != 'NWC1')) AND branch != 'OTON'");
    $fetch->execute();
    $fetchBranches = $fetch->fetchAll(PDO::FETCH_ASSOC);
}

header('Content-Type: application/json');

$response = [];

if ($fetch) {
    foreach ($fetchBranches as $data) {
        $response[] = $data['branch'];
    }
} else {
    $response = ['error' => 'Unable to fetch data from database.'];
}

echo json_encode(['options' => $response]);
