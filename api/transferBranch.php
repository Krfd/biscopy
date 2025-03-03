<?php

// Custom error handler to log errors
function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the custom error handler
set_error_handler("errorHandler");

// Simulate fetching the region value (normally you'd get this from $_GET['region'])
$region = isset($_GET['region']) ? $_GET['region'] : null;

// Database connection configuration
$servername = "192.168.101.68";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

try {
    // Establish connection to the SQL Server database
    $conn = new PDO("sqlsrv:server=$servername;database=IAP_BPHUB;TrustServerCertificate=true", "sa", $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Log error and stop script if connection fails
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

// SQL query depending on whether a region is provided
if ($region) {
    $fetch = $conn->prepare(
        "SELECT DISTINCT branch FROM branches WHERE area = :area OR area = NULL"
    );
    $fetch->bindParam(":area", $region);
    $fetch->execute();

    // Fetch branches for the given region
    $fetchBranches = $fetch->fetchAll(PDO::FETCH_ASSOC);

    // If no branches found for the specific region, fetch all branches
    if (count($fetchBranches) <= 0) {
        $fetch = $conn->prepare("SELECT DISTINCT branch FROM branches");
        $fetch->execute();
        $fetchBranches = $fetch->fetchAll(PDO::FETCH_ASSOC);
    }
} else {
    // If no region is specified, fetch all branches
    $fetch = $conn->prepare("SELECT DISTINCT branch FROM branches");
    $fetch->execute();
    $fetchBranches = $fetch->fetchAll(PDO::FETCH_ASSOC);
}

// Output branch names based on the query result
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
