<?php

// include("../config/conn.php");
session_start();

function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

set_error_handler("errorHandler");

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

$user_id = isset($_GET['user_id']) ? explode(',', $_GET['user_id']) : [];
$id = isset($_GET['id']) ? explode(',', $_GET['id']) : [];
$branch = isset($_GET['branch']) && $_GET['branch'] !== 'undefined' ? $_GET['branch'] : null;
$branch_status = isset($_GET['branch_status']) ? $_GET['branch_status'] : null;

if ($branch_status == 'Transfer' || $branch_status == 'transfer') {
    $queryStat = $conn->prepare("SELECT isWarehouse FROM branches WHERE branch = :branch");
    $queryStat->execute([':branch' => $branch]);

    $queryStatus = $queryStat->fetchColumn();

    if ($queryStatus == 1) {
        $branch_status = 'Transfer Warehouse';
    } else {
        $branch_status = 'Transfer Branch';
    }
}
if (empty($user_id) || empty($id) || !$branch) {
    echo json_encode(['error' => 'Missing required parameters']);
    exit();
}

try {
    $placeholdersUser = implode(',', array_fill(0, count($user_id), '?'));
    $placeholdersId = implode(',', array_fill(0, count($id), '?'));

    $sql = "SELECT bt.*, t.status AS task_status FROM branch_tasks bt
        LEFT JOIN tasks t ON bt.task_id = t.id
        WHERE bt.user_id IN ($placeholdersUser) AND bt.task_id IN ($placeholdersId) AND bt.branch = ? ORDER BY bt.department";

    $stmt = $conn->prepare($sql);
    $stmt->execute(array_merge($user_id, $id, [$branch]));
    $resultsBranchTasks = $stmt->fetchAll(PDO::FETCH_OBJ);

    $branchTaskIds = [];
    foreach ($resultsBranchTasks as $item) {
        $branchTaskIds[] = $item->task_id;
    }

    $sql = "SELECT * FROM tasks WHERE user_id IN ($placeholdersUser) AND id IN ($placeholdersId) ORDER BY department";
    $stmt = $conn->prepare($sql);
    $stmt->execute(array_merge($user_id, $id));
    $resultsTasks = $stmt->fetchAll(PDO::FETCH_OBJ);

    $filteredTasks = array_filter($resultsTasks, function ($task) use ($branchTaskIds) {
        return !in_array($task->id, $branchTaskIds);
    });

    $formStmt = $conn->prepare("SELECT modified FROM form WHERE branch = :branch AND modified IS NOT NULL");
    $formStmt->execute([':branch' => $branch]);
    $formModified = $formStmt->fetchAll(PDO::FETCH_COLUMN);

    $sqlBranchMod = "SELECT modified FROM branch_tasks WHERE user_id IN ($placeholdersUser) AND task_id IN ($placeholdersId) AND branch = ? AND modified IS NOT NULL";
    $stmt = $conn->prepare($sqlBranchMod);
    $stmt->execute(array_merge($user_id, $id, [$branch]));
    $branchTaskModified = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $sqlTaskMod = "SELECT modified FROM tasks WHERE user_id IN ($placeholdersUser) AND id IN ($placeholdersId) AND modified IS NOT NULL";
    $stmt = $conn->prepare($sqlTaskMod);
    $stmt->execute(array_merge($user_id, $id));
    $taskModified = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $allModified = array_merge($formModified, $branchTaskModified, $taskModified);

    $latestTimestamp = 0;
    $latestModified = null;
    foreach ($allModified as $mod) {
        $timestamp = strtotime($mod);
        if ($timestamp === false) continue;
        if ($timestamp > $latestTimestamp) {
            $latestTimestamp = $timestamp;
            $latestModified = $mod;
        }
    }

    $results = array_merge($resultsBranchTasks, $filteredTasks);

    foreach ($results as $item) {
        if ($latestModified !== null) {
            $item->modified = $latestModified;
        }
    }

    echo json_encode(array_values($results));
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
}
