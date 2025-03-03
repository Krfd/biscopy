<?php

function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the error handler
set_error_handler("errorHandler");

$servername = "192.168.101.68";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

// check connection
try {
    $conn = new PDO("sqlsrv:server=$servername;database=IAP_BPHUB;TrustServerCertificate=true", "sa", $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

try {

    $regionLists = $conn->prepare("SELECT region FROM regionlist ORDER BY region");
    $regionLists->execute();

    $fetchRegions = $regionLists->fetchAll(PDO::FETCH_OBJ);
    $regionsArray = [];
    $region_names = [];

    if ($fetchRegions) {
        foreach ($fetchRegions as $region) {

            $checkRegion = $conn->prepare("SELECT region FROM [user] WHERE region = :region");
            $checkRegion->bindParam(":region", $region->region);
            $checkRegion->execute();

            $fetchUserRegion = $checkRegion->fetchAll(PDO::FETCH_OBJ);

            if (!$fetchUserRegion) {
                $regionsArray[] = $region->region;
            }
        }
    }
    echo json_encode($regionsArray);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode(["error" => "Error occurred: " . $e->getMessage()]);
}
