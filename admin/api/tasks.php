<?php

include("../../config/conn.php");

$branch = isset($_GET['branch']) ? $_GET['branch'] : null;
$branch_status = isset($_GET['branch_status']) ? $_GET['branch_status'] : null;
$department = isset($_GET['department']) ? $_GET['department'] : null;
$supervisor = isset($_GET['supervisor']) ? $_GET['supervisor'] : null;

try {
    $getTasks = $conn->prepare("SELECT * 
    FROM tasks t WHERE t.department = :department 
    AND t.supervisor = :supervisor AND branch_category = :branch_category
    AND NOT EXISTS (SELECT 1 FROM branch_tasks bt
    WHERE bt.task_id = t.id AND bt.department = t.department AND bt.supervisor = t.supervisor
    AND bt.branch = :branch) ORDER BY t.id");
    $getTasks->execute([':department' => $department, ':supervisor' => $supervisor, ':branch_category' => $branch_status, ':branch' => $branch]);
    $tasks = $getTasks->fetchAll(PDO::FETCH_OBJ);

    $getBranchTasks = $conn->prepare("SELECT * FROM branch_tasks WHERE branch = :branch AND department = :department AND supervisor = :supervisor ORDER BY task_id");
    $getBranchTasks->execute([':branch' => $branch, ':department' => $department, ':supervisor' => $supervisor]);
    $branchTasks = $getBranchTasks->fetchAll(PDO::FETCH_OBJ);

    // FILTER STARTING DATE FOR TASK
    $started = $conn->prepare("SELECT modified FROM form WHERE branch = :branch");
    $started->bindParam(":branch", $branch);
    $started->execute();
    $formModifiedTimestamps = $started->fetchAll(PDO::FETCH_COLUMN);

    $latestFormModified = null;
    foreach ($formModifiedTimestamps as $mod) {
        $timestamp = strtotime($mod);
        if ($latestFormModified === null || $timestamp > strtotime($latestFormModified)) {
            $latestFormModified = $mod;
        }
    }

    $finalTasks = [];

    foreach ($tasks as $task) {
        if (isset($latestFormModified) && strtotime($latestFormModified) > strtotime($task->modified)) {
            $task->modified = $latestFormModified;
        }
        $finalTasks[$task->id] = $task;
    }

    foreach ($branchTasks as $btask) {
        $btask->description = $btask->remarks;
        unset($btask->remarks);

        if (isset($latestFormModified) && strtotime($latestFormModified) > strtotime($btask->modified)) {
            $btask->modified = $latestFormModified;
        }

        // use branch_tasks.id instead of task_id
        $finalTasks["branch_" . $btask->id] = $btask;
    }


    ksort($finalTasks);

    echo json_encode(array_values($finalTasks));
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
}
