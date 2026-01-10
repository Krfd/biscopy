<?php

// include("../config/conn.php");

header('Content-Type: application/json');

$branch = $_GET['branch'] ?? null;
$task_ids = $_GET['task_id'] ?? null;
$user_ids = $_GET['user_id'] ?? null;
$branch_status = $_GET['branch_status'] ?? null;

if (!$branch || !$task_ids || !$user_ids) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing required parameters']);
    exit;
}

try {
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

    if (!is_array($task_ids)) {
        $task_ids = explode(',', $task_ids);
    }
    if (!is_array($user_ids)) {
        $user_ids = explode(',', $user_ids);
    }

    $task_ids = array_filter(array_map('trim', $task_ids), fn($v) => $v !== '' && $v !== 'null');
    $user_ids = array_filter(array_map('trim', $user_ids), fn($v) => $v !== '' && $v !== 'null');

    $task_ids = array_map('intval', $task_ids);
    $user_ids = array_map('intval', $user_ids);

    if (empty($task_ids) || empty($user_ids)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid task or user IDs']);
        exit;
    }

    $task_placeholders = implode(',', array_fill(0, count($task_ids), '?'));
    $user_placeholders = implode(',', array_fill(0, count($user_ids), '?'));

    $query = "SELECT user_id, task_id, modified 
              FROM startingDates 
              WHERE user_id IN ($user_placeholders) 
              AND task_id IN ($task_placeholders)
              AND branch = ?";

    $stmt = $conn->prepare($query);
    $params = array_merge($user_ids, $task_ids, [$branch]);
    $stmt->execute($params);

    $result = $stmt->fetchAll(PDO::FETCH_OBJ);

    if ($result && count($result) > 0) {
        echo json_encode(['status' => 'found', 'data' => $result]);
    } else {
        echo json_encode(['status' => 'not_found']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
