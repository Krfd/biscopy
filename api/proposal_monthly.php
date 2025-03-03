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

$sql = "WITH AllMonths AS (
    SELECT 1 AS month_num, 'January' AS month
    UNION SELECT 2, 'February'
    UNION SELECT 3, 'March'
    UNION SELECT 4, 'April'
    UNION SELECT 5, 'May'
    UNION SELECT 6, 'June'
    UNION SELECT 7, 'July'
    UNION SELECT 8, 'August'
    UNION SELECT 9, 'September'
    UNION SELECT 10, 'October'
    UNION SELECT 11, 'November'
    UNION SELECT 12, 'December'
)
SELECT 
    ISNULL(COUNT(f.id), 0) AS total,
    m.month
FROM AllMonths m
LEFT JOIN form f 
    ON MONTH(f.created) = m.month_num
    AND YEAR(f.created) = YEAR(GETDATE()) 
    AND f.user_id = :user_id
GROUP BY m.month, m.month_num
ORDER BY m.month_num";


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
