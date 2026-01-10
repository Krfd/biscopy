<?php

include("../../config/conn.php");

$supervisor_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;
$department = isset($_GET['department']) ? $_GET['department'] : null;
$branch_status = isset($_GET['branch_status']) ? $_GET['branch_status'] : null;

// file_put_contents('branchStat.txt', $branch_status . PHP_EOL, FILE_APPEND);

try {
    $taskLists = $conn->prepare("SELECT * FROM (
    SELECT *, ROW_NUMBER() OVER (PARTITION BY tasks ORDER BY id DESC) AS rn
    FROM tasks WHERE user_id = :user_id AND department = :department AND branch_category = :branch_category) sub WHERE rn = 1");
    $taskLists->bindParam(":user_id", $supervisor_id, PDO::PARAM_INT);
    $taskLists->bindParam(":department", $department, PDO::PARAM_STR);
    $taskLists->bindParam(":branch_category", $branch_status, PDO::PARAM_STR);
    $taskLists->execute();

    $fetchTasks = $taskLists->fetchAll(PDO::FETCH_ASSOC);

    if (count($fetchTasks) > 0) {
        header('Content-Type: application/json');
        echo json_encode(['tasks' => $fetchTasks]);
    } else {
        echo json_encode(['error' => 'No tasks found for the specified department.']);
    }
} catch (PDOException $e) {
    error_log("Error: " . $e->getMessage());
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode(['error' => 'Failed to execute the database query: ' . $e->getMessage()]);
}
