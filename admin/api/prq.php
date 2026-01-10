<?php

include("../../config/conn.php");

$user_id = isset($_GET['user_id']) ? explode(',', $_GET['user_id']) : [];
$id = isset($_GET['id']) ? explode(',', $_GET['id']) : [];
$branch = isset($_GET['branch']) && $_GET['branch'] !== 'undefined' ? $_GET['branch'] : null;

try {
    $placeholdersUser = implode(',', array_fill(0, count($user_id), '?'));
    $placeholdersId = implode(',', array_fill(0, count($id), '?'));

    $results = [];
    $foundTaskIds = [];

    // First, try to get matching records from branch_tasks
    if ($branch) {
        $sqlBranch = "SELECT * FROM branch_tasks WHERE user_id IN ($placeholdersUser) AND task_id IN ($placeholdersId) AND branch = ? ORDER BY department";
        $stmt = $conn->prepare($sqlBranch);
        $stmt->execute(array_merge($user_id, $id, [$branch]));
        $branchResults = $stmt->fetchAll(PDO::FETCH_OBJ);
        foreach ($branchResults as $row) {
            $results[] = $row;
            $foundTaskIds[] = $row->task_id;
        }
    }

    // Then fallback to tasks for any task_id not found in branch_tasks
    $missingIds = array_diff($id, $foundTaskIds);
    if (!empty($missingIds)) {
        $placeholdersMissingId = implode(',', array_fill(0, count($missingIds), '?'));
        $sqlTasks = "SELECT * FROM tasks WHERE user_id IN ($placeholdersUser) AND id IN ($placeholdersMissingId) ORDER BY department";
        $stmt = $conn->prepare($sqlTasks);
        $stmt->execute(array_merge($user_id, $missingIds));
        $taskResults = $stmt->fetchAll(PDO::FETCH_OBJ);
        $results = array_merge($results, $taskResults);
    }

    echo json_encode($results);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Query failed: ' . $e->getMessage()]);
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
}
