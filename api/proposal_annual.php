<?php

// Enable error reporting for debugging purposes
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("../config/conn.php");

// SQL query to get the annual proposals (grouped by year)
$sql = "SELECT COUNT(id) AS total, YEAR(created) AS year
        FROM form 
        WHERE user_id = :user_id
        GROUP BY YEAR(created)
        ORDER BY YEAR(created)";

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
