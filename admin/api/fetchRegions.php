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
    // Step 1: Get all regions from the regionlist
    $regionLists = $conn->prepare("SELECT region FROM regionlist ORDER BY region");
    $regionLists->execute();
    $fetchRegions = $regionLists->fetchAll(PDO::FETCH_OBJ);
    $regionsArray = [];

    // Step 2: Get regions from the user table with resigned = 1 (these should be included)
    // $checkResigned = $conn->prepare("SELECT DISTINCT region FROM [user] WHERE resigned = 1");
    // $checkResigned->execute();
    // $fetchResignedRegions = $checkResigned->fetchAll(PDO::FETCH_OBJ);

    // // Step 3: Include regions with resigned = 1
    // foreach ($fetchResignedRegions as $resignedRegion) {
    //     // Add regions with resigned = 1 to the result set
    //     if (!in_array($resignedRegion->region, $regionsArray)) {
    //         $regionsArray[] = $resignedRegion->region;
    //     }
    // }

    // Step 4: Fetch regions from user table where resigned = 0 (these should be excluded)
    $excludedRegions = [];
    $checkNotResigned = $conn->prepare("SELECT DISTINCT region FROM [user] WHERE resigned = 0");
    $checkNotResigned->execute();
    $fetchNotResignedRegions = $checkNotResigned->fetchAll(PDO::FETCH_OBJ);

    // Add regions with resigned = 0 to the exclusion list
    foreach ($fetchNotResignedRegions as $notResignedRegion) {
        $excludedRegions[] = $notResignedRegion->region;

        try {
            $excludedClusters = $conn->prepare("SELECT region FROM [user] WHERE region = :region AND resigned = 1");
            $excludedClusters->bindParam("region", $notResignedRegion->region);
            $excludedClusters->execute();

            $fetchExcludedClusters = $excludedClusters->fetchAll(PDO::FETCH_OBJ);

            foreach ($fetchExcludedClusters as $excluded) {
                $excludedRegions[] = $excluded->region;
            }
        } catch (PDOException $e) {
            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
            echo json_encode(["error" => "Error occurred: " . $e->getMessage()]);
        }
    }

    // echo json_encode($excludedRegions);
    $excludedRegions = array_unique($excludedRegions);

    // Step 5: Now, include all regions from regionlist that are not in the excluded list
    foreach ($fetchRegions as $region) {
        // if (!in_array($region->region, $excludedRegions) && !in_array($region->region, $regionsArray)) {
        if (!in_array($region->region, $excludedRegions)) {
            $regionsArray[] = $region->region;
        }
    }
    echo json_encode($regionsArray);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode(["error" => "Error occurred: " . $e->getMessage()]);
}
