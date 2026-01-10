<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include("../config/conn.php");

if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    echo json_encode(['error' => 'Invalid user_id parameter']);
    exit;
}

$sql = "SELECT COUNT(*) AS status_count, status FROM form WHERE user_id = :user_id GROUP BY status
ORDER BY status_count DESC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $_GET['user_id'], PDO::PARAM_INT);
    $stmt->execute();

    $data = array();
    foreach ($stmt as $row) {
        $data[] = $row;
    }

    echo json_encode($data);
} catch (Exception $e) {
    error_log("Database query failed: " . $e->getMessage());
    // echo json_encode(['error' => 'Database query failed', 'message' => $e->getMessage()]);
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}

$conn = null;
