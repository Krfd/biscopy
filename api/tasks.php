<?php

include("../config/conn.php");

$branch = isset($_GET['branch']) ? $_GET['branch'] : null;
$branch_status = isset($_GET['branch_status']) ? trim($_GET['branch_status']) : null;

try {
    $getTasks = $conn->prepare("SELECT * FROM tasks WHERE removed = 0 AND branch_category = :branch_category");
    $getTasks->execute([':branch_category' => $branch_status]);
    $tasks = $getTasks->fetchAll(PDO::FETCH_OBJ);

    // $getBranchTasks = $conn->prepare("SELECT * FROM branch_tasks WHERE branch = :branch ORDER BY task_id");
    $getBranchTasks = $conn->prepare("SELECT * FROM branch_tasks WHERE branch = :branch AND branch_category = :branch_category ORDER BY task_id");
    // $getBranchTasks->execute([':branch' => $branch]);
    $getBranchTasks->execute([':branch' => $branch, ':branch_category' => $branch_status]);
    $branchTasks = $getBranchTasks->fetchAll(PDO::FETCH_OBJ);

    // $formModifiedStmt = $conn->prepare("SELECT MAX(modified) FROM form WHERE branch = :branch");
    // $branchTaskModifiedStmt = $conn->prepare("SELECT MAX(modified) FROM branch_tasks WHERE branch = :branch AND task_id = :task_id");
    // $taskModifiedStmt = $conn->prepare("SELECT modified FROM tasks WHERE id = :task_id");

    $formModifiedStmt = $conn->prepare("SELECT MAX(modified) FROM form WHERE branch = :branch AND branch_status = :branch_status");
    $branchTaskModifiedStmt = $conn->prepare("SELECT MAX(modified) FROM branch_tasks WHERE branch = :branch AND branch_category = :branch_category AND task_id = :task_id");
    $taskModifiedStmt = $conn->prepare("SELECT modified FROM tasks WHERE id = :task_id AND branch_category = :branch_category");

    $tasksById = [];

    function getLatestDate($dates)
    {
        $latest = null;
        foreach ($dates as $date) {
            if ($date === null) continue;
            if ($latest === null || strtotime($date) > strtotime($latest)) {
                $latest = $date;
            }
        }
        return $latest;
    }

    foreach ($tasks as $task) {

        // $formModifiedStmt->execute([':branch' => $branch]);
        $formModifiedStmt->execute([':branch' => $branch, ':branch_status' => $branch_status]);
        $formModified = $formModifiedStmt->fetchColumn();

        // $branchTaskModifiedStmt->execute([':branch' => $branch, ':task_id' => $task->id]);
        $branchTaskModifiedStmt->execute([':branch' => $branch, ':branch_category' => $branch_status, ':task_id' => $task->id]);
        $branchTaskModified = $branchTaskModifiedStmt->fetchColumn();

        // $taskModifiedStmt->execute([':task_id' => $task->id]);
        $taskModifiedStmt->execute([':task_id' => $task->id, ':branch_category' => $branch_status]);
        $taskModified = $taskModifiedStmt->fetchColumn();

        $latestModified = getLatestDate([$formModified, $branchTaskModified, $taskModified]);

        if ($latestModified !== null) {
            $task->modified = $latestModified;
        }

        $tasksById[$task->id] = $task;
    }

    // Process branch tasks
    foreach ($branchTasks as $btask) {
        $btask->id = $btask->task_id;
        unset($btask->task_id);
        $btask->description = $btask->remarks;
        unset($btask->remarks);

        // Get modified dates for this branch task

        $formModifiedStmt->execute([':branch' => $branch]);
        $formModified = $formModifiedStmt->fetchColumn();

        $branchTaskModifiedStmt->execute([':branch' => $branch, ':task_id' => $btask->id]);
        $branchTaskModified = $branchTaskModifiedStmt->fetchColumn();

        $taskModifiedStmt->execute([':task_id' => $btask->id]);
        $taskModified = $taskModifiedStmt->fetchColumn();

        $latestModified = getLatestDate([$formModified, $branchTaskModified, $taskModified]);

        if ($latestModified !== null) {
            $btask->modified = $latestModified;
        }

        $tasksById[$btask->id] = $btask;
    }

    echo json_encode(array_values($tasksById));
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    exit();
}
