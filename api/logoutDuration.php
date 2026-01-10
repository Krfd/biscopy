<?php
header('Content-Type: application/json');
include('../config/conn.php');

try {
    $query = $conn->query("SELECT TOP 1 logoutDuration FROM autoLogout");
    $row = $query->fetch(PDO::FETCH_ASSOC);
    $limit = $row ? intval($row['logoutDuration']) : 15;

    echo json_encode(['logoutDuration' => $limit]);
} catch (Exception $e) {
    echo json_encode(['logoutDuration' => 15]);
}
