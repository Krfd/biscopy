<?php

// include("../config/conn.php");

$user_id = isset($_GET['user_id']) ? explode(',', $_GET['user_id']) : [];
$id = isset($_GET['id']) ? explode(',', $_GET['id']) : [];
$branch = isset($_GET['branch']) && $_GET['branch'] !== 'undefined' ? $_GET['branch'] : null;
$branch_status = isset($_GET['branch_status']) ? $_GET['branch_status'] : null;
// file_put_contents('branch_status_log.txt', $branch_status . PHP_EOL, FILE_APPEND);



if (empty($user_id) || empty($id) || !$branch) {
    echo json_encode(['error' => 'Missing required parameters']);
    exit();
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

    $placeholdersUser = implode(',', array_fill(0, count($user_id), '?'));
    $placeholdersId = implode(',', array_fill(0, count($id), '?'));

    // $branchCategories = ['Transfer Branch', 'Transfer Warehouse'];
    // $placeholderBranch = implode(", ", array_fill(0, count($branchCategories), '?'));

    // $sql = "SELECT * FROM branch_tasks WHERE user_id IN ($placeholdersUser) AND task_id IN ($placeholdersId) AND branch = ? ORDER BY department";

    if ($branch_status !== 'Transfer Branch' || $branch_status !== 'Transfer Warehouse') {
        $sql = "SELECT * FROM branch_tasks WHERE user_id IN ($placeholdersUser) AND task_id IN ($placeholdersId) AND branch = ? ORDER BY department";
        $stmt = $conn->prepare($sql);
        $stmt->execute(array_merge($user_id, $id, [$branch]));
    } else {
        $sql = "SELECT * FROM branch_tasks WHERE user_id IN ($placeholdersUser) AND task_id IN ($placeholdersId) AND branch = ? AND (branch_category = 'Transfer Branch' OR branch_category = 'Transfer Warehouse') ORDER BY department";
        $stmt = $conn->prepare($sql);
        $stmt->execute(array_merge($user_id, $id, [$branch]));
    }
    $resultsBranchTasks = $stmt->fetchAll(PDO::FETCH_OBJ);

    $branchTaskIds = [];
    foreach ($resultsBranchTasks as $item) {
        $branchTaskIds[] = $item->task_id;
    }

    $sql = "SELECT * FROM tasks WHERE user_id IN ($placeholdersUser) AND id IN ($placeholdersId) AND branch_category = ? ORDER BY department";
    $stmt = $conn->prepare($sql);
    $stmt->execute(array_merge($user_id, $id, [$branch_status]));
    $resultsTasks = $stmt->fetchAll(PDO::FETCH_OBJ);

    $filteredTasks = array_filter($resultsTasks, function ($task) use ($branchTaskIds) {
        return !in_array($task->id, $branchTaskIds);
    });

    $sqlBranchMod = "SELECT modified FROM branch_tasks WHERE user_id IN ($placeholdersUser) AND task_id IN ($placeholdersId) AND branch = ? AND modified IS NOT NULL AND branch_category = ?";
    $stmt = $conn->prepare($sqlBranchMod);
    $stmt->execute(array_merge($user_id, $id, [$branch, $branch_status]));
    $branchTaskModified = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $sqlTaskMod = "SELECT modified FROM tasks WHERE user_id IN ($placeholdersUser) AND id IN ($placeholdersId) AND modified IS NOT NULL AND branch_category = ?";
    $stmt = $conn->prepare($sqlTaskMod);
    $stmt->execute(array_merge($user_id, $id, [$branch_status]));
    $taskModified = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $formBranchStatus = ($branch_status == 'Transfer Branch' || $branch_status == 'Transfer Warehouse')
        ? 'Transfer'
        : $branch_status;


    $formStmt = $conn->prepare("SELECT modified FROM form WHERE branch = :branch AND modified IS NOT NULL AND branch_status = :branch_status");
    $formStmt->execute([':branch' => $branch, ':branch_status' => $formBranchStatus]);
    $formModified = $formStmt->fetchAll(PDO::FETCH_COLUMN);

    $latestModified = null;
    $latestTimestamp = 0;

    $allModified = array_merge($branchTaskModified, $formModified, $taskModified);

    foreach ($allModified as $mod) {
        $timestamp = strtotime($mod);
        if ($timestamp !== false && $timestamp > $latestTimestamp) {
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
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    exit();
}
