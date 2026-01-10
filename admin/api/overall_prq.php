<?php

include("../../config/conn.php");

try {
    // Prepare placeholders for IN clauses
    $placeholdersUser = implode(',', array_fill(0, count($user_id), '?'));
    $placeholdersId = implode(',', array_fill(0, count($id), '?'));

    // Query branch_tasks with filters
    $sqlBranchTasks = "SELECT * FROM branch_tasks WHERE user_id IN ($placeholdersUser) AND task_id IN ($placeholdersId) AND branch = ? ORDER BY department";
    $stmt = $conn->prepare($sqlBranchTasks);
    $stmt->execute(array_merge($user_id, $id, [$branch]));
    $resultsBranchTasks = $stmt->fetchAll(PDO::FETCH_OBJ);

    // Collect task_ids present in branch_tasks to exclude from tasks query
    $branchTaskIds = [];
    foreach ($resultsBranchTasks as $item) {
        $branchTaskIds[] = $item->task_id;
    }

    // Query tasks with filters
    $sqlTasks = "SELECT * FROM tasks WHERE user_id IN ($placeholdersUser) AND id IN ($placeholdersId) ORDER BY department";
    $stmt = $conn->prepare($sqlTasks);
    $stmt->execute(array_merge($user_id, $id));
    $resultsTasks = $stmt->fetchAll(PDO::FETCH_OBJ);

    // Filter out tasks whose id is already present in branch_tasks
    $filteredTasks = array_filter($resultsTasks, function ($task) use ($branchTaskIds) {
        return !in_array($task->id, $branchTaskIds);
    });

    // Fetch modified timestamps from form table for this branch
    $formStmt = $conn->prepare("SELECT modified FROM form WHERE branch = :branch AND modified IS NOT NULL");
    $formStmt->execute([':branch' => $branch]);
    $formModified = $formStmt->fetchAll(PDO::FETCH_COLUMN);

    // Fetch modified timestamps from branch_tasks filtered by user_id, id, branch
    // Using same filters as main branch_tasks query to be consistent
    $sqlBranchMod = "SELECT modified FROM branch_tasks WHERE user_id IN ($placeholdersUser) AND task_id IN ($placeholdersId) AND branch = ? AND modified IS NOT NULL";
    $stmt = $conn->prepare($sqlBranchMod);
    $stmt->execute(array_merge($user_id, $id, [$branch]));
    $branchTaskModified = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Fetch modified timestamps from tasks filtered by user_id and id
    $sqlTaskMod = "SELECT modified FROM tasks WHERE user_id IN ($placeholdersUser) AND id IN ($placeholdersId) AND modified IS NOT NULL";
    $stmt = $conn->prepare($sqlTaskMod);
    $stmt->execute(array_merge($user_id, $id));
    $taskModified = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Combine all modified timestamps
    $allModified = array_merge($formModified, $branchTaskModified, $taskModified);

    // Find the latest modified timestamp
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

    // Override modified with latestModified on all results (branch_tasks + filtered tasks)
    $results = array_merge($resultsBranchTasks, $filteredTasks);

    foreach ($results as $item) {
        if ($latestModified !== null) {
            $item->modified = $latestModified;
        }
    }

    echo json_encode(array_values($results));
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    exit();
}
