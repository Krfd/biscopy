<?php

include("../config/conn.php");

$user_id = isset($_GET['user_id']) ? explode(',', $_GET['user_id']) : [];
$id = isset($_GET['id']) ? explode(',', $_GET['id']) : [];
$branch = isset($_GET['branch']) && $_GET['branch'] !== 'undefined' ? $_GET['branch'] : null;

if (empty($user_id) || empty($id) || !$branch) {
    echo json_encode(['error' => 'Missing required parameters']);
    exit();
}

try {
    $placeholdersUser = implode(',', array_fill(0, count($user_id), '?'));
    $placeholdersId = implode(',', array_fill(0, count($id), '?'));

    // Fetch branch_tasks filtered by user_id, id and branch with only the necessary columns
    $sql = "SELECT task_id, prqDept, status, created, duration, modified FROM branch_tasks WHERE user_id IN ($placeholdersUser) AND task_id IN ($placeholdersId) AND branch = ? ORDER BY department";
    $stmt = $conn->prepare($sql);
    $stmt->execute(array_merge($user_id, $id, [$branch]));
    $resultsBranchTasks = $stmt->fetchAll(PDO::FETCH_OBJ);

    // Fetch tasks filtered by user_id and id with only the necessary columns
    $sql = "SELECT id, prqDept, status, created, duration, modified FROM tasks WHERE user_id IN ($placeholdersUser) AND id IN ($placeholdersId) ORDER BY department";
    $stmt = $conn->prepare($sql);
    $stmt->execute(array_merge($user_id, $id));
    $resultsTasks = $stmt->fetchAll(PDO::FETCH_OBJ);

    $allResults = array_merge($resultsBranchTasks, $resultsTasks);
    $seen = [];
    $results = [];

    foreach ($allResults as $item) {
        $taskId = property_exists($item, 'id') ? $item->id : $item->task_id;
        if (isset($seen[$taskId])) continue;
        $seen[$taskId] = true;
        $results[] = $item;
    }

    // Current date for comparison
    $currentDate__ = date("Y-m-d");

    $processedResults = [];

    foreach ($results as $item) {
        $task__prqDept = $item->prqDept;
        $task__status = $item->status;
        $task__created = $item->created;
        $task__modified = $item->modified;
        $task_duration = $item->duration;

        $taskInfo = '';

        $taskDate = date("Y-m-d", strtotime($task__created));

        if ($taskDate == $currentDate__ && ($task__status === null || $task__status === '' || $task__status == 0 || $task__status === '0')) {
            $taskInfo = '<span class="text-primary">New</span>';
        } elseif ($taskDate == $currentDate__ && $task__status > 0 && $task__status < 100) {
            $taskInfo = '<span class="text-success">Advance</span>';
        } elseif ($task__prqDept && ($task__status === null || $task__status === '')) {
            $taskInfo = '<span class="text-warning">Waiting</span>';
        } elseif ($task__status < 100) {
            $taskInfo = '<span class="text-danger">Delay</span>';
        } elseif ($task__status == 100) {
            $taskInfo = '<span class="text-success">Done</span>';
        } else {
            $taskInfo = '<span class="text-success">Advance</span>';
        }

        // Add taskInfo dynamically to the result
        $processedResults[] = [
            'id' => property_exists($item, 'id') ? $item->id : $item->task_id,
            'prqDept' => $task__prqDept,
            'status' => $task__status,
            'created' => $task__created,
            'duration' => $task_duration,
            'modified' => $task__modified,
            'taskInfo' => $taskInfo
        ];
    }

    // Return the manipulated data as JSON
    echo json_encode($processedResults);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    exit();
}
