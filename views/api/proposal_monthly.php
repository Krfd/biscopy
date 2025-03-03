<?php

// Enable error reporting for debugging purposes
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection parameters
$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$password = "SB1Admin";

// Attempt to connect to the database
try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", "sa", $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Log the error and return a JSON error message
    error_log("Connection failed: " . $e->getMessage()); // Log to PHP error log
    echo json_encode(['error' => 'Connection failed', 'message' => $e->getMessage()]);
    exit;
}

$sql = "SELECT COUNT(id) AS total, DATENAME(MONTH, created) AS month 
            FROM form 
            WHERE CAST(created AS DATE) = CAST(GETDATE() AS DATE) 
            AND user_id = :user_id
            GROUP BY CAST(created AS DATE), DATENAME(MONTH, created)";

try {
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $_GET['user_id'], PDO::PARAM_INT);
    $stmt->execute();

    $data = array();
    foreach ($stmt as $row) {
        $data[] = $row;
    }

    echo json_encode($data); // Send back as JSON
} catch (Exception $e) {
    // Log the error and return a JSON error message
    error_log("Database query failed: " . $e->getMessage());
    echo json_encode(['error' => 'Database query failed', 'message' => $e->getMessage()]);
}

$conn = null;
