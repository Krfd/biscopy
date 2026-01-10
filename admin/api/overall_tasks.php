<?php

include("../../config/conn.php");

try {
    // 1. Fetch tasks (not removed)
    $getTasks = $conn->prepare("SELECT * FROM tasks WHERE removed = 0");
    $getTasks->execute();
    $tasks = $getTasks->fetchAll(PDO::FETCH_OBJ);

    // 2. Fetch branch_tasks for this branch
    $getBranchTasks = $conn->prepare("SELECT * FROM branch_tasks WHERE branch = :branch ORDER BY task_id");
    $getBranchTasks->execute([':branch' => $branch]);
    $branchTasks = $getBranchTasks->fetchAll(PDO::FETCH_OBJ);

    // 3. Fetch all modified timestamps from form table for this branch
    $formStmt = $conn->prepare("SELECT modified FROM form WHERE branch = :branch AND modified IS NOT NULL");
    $formStmt->execute([':branch' => $branch]);
    $formModified = $formStmt->fetchAll(PDO::FETCH_COLUMN);

    // 4. Fetch all modified timestamps from tasks table (not removed and modified IS NOT NULL)
    $taskModStmt = $conn->prepare("SELECT modified FROM tasks WHERE removed = 0 AND modified IS NOT NULL");
    $taskModStmt->execute();
    $taskModified = $taskModStmt->fetchAll(PDO::FETCH_COLUMN);

    // 5. Fetch all modified timestamps from branch_tasks table for branch (modified IS NOT NULL)
    $branchTaskModStmt = $conn->prepare("SELECT modified FROM branch_tasks WHERE branch = :branch AND modified IS NOT NULL");
    $branchTaskModStmt->execute([':branch' => $branch]);
    $branchTaskModified = $branchTaskModStmt->fetchAll(PDO::FETCH_COLUMN);

    // Combine all timestamps
    $allModified = array_merge($formModified, $taskModified, $branchTaskModified);

    // Find latest timestamp (initialize with zero)
    $latestTimestamp = 0;
    $latestModified = null;

    foreach ($allModified as $mod) {
        $timestamp = strtotime($mod);
        if ($timestamp === false) continue; // skip invalid timestamps
        if ($timestamp > $latestTimestamp) {
            $latestTimestamp = $timestamp;
            $latestModified = $mod;
        }
    }

    // Debug output for verification (will go to PHP error log)
    error_log("Latest modified timestamp across all tables: " . var_export($latestModified, true));

    // 6. Prepare tasksById keyed array and overwrite modified with latestModified
    $tasksById = [];

    foreach ($tasks as $task) {
        if ($latestModified !== null) {
            $task->modified = $latestModified;
        }
        $tasksById[$task->id] = $task;
    }

    foreach ($branchTasks as $btask) {
        // Normalize to use id key
        $btask->id = $btask->task_id;
        unset($btask->task_id);

        // Rename remarks to description
        $btask->description = $btask->remarks ?? null;
        unset($btask->remarks);

        if ($latestModified !== null) {
            $btask->modified = $latestModified;
        }

        $tasksById[$btask->id] = $btask; // overwrite if exists
    }

    // Optional sort by id ascending
    ksort($tasksById);

    // Output JSON
    header('Content-Type: application/json');
    echo json_encode(array_values($tasksById));
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    exit();
}
