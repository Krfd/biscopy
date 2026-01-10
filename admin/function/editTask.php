<?php

include("../../config/conn.php");

$taskId = $_POST['taskId'];
$task = $_POST['taskUpdate'];
$remarks = $_POST['remarksUpdate'];
$duration = $_POST['durationUpdate'];

try {
    $taskItem = $conn->prepare("SELECT tasks FROM tasks WHERE id = :id");
    $taskItem->bindParam(":id", $taskId);
    $taskItem->execute();

    $branchItem = $conn->prepare("SELECT tasks FROM branch_tasks WHERE task_id = :task_id");
    $branchItem->bindParam(":task_id", $taskId);
    $branchItem->execute();

    $fetchTask = $taskItem->fetch(PDO::FETCH_OBJ);
    $fetchBranchItem = $branchItem->fetch(PDO::FETCH_OBJ);

    if ($fetchTask) {

        $updateTask = $conn->prepare("UPDATE tasks SET tasks = :tasks, description = :description, duration = :duration WHERE id = :id");
        $updateTask->bindParam(":tasks", $task);
        $updateTask->bindParam(":description", $remarks);
        $updateTask->bindParam(":duration", $duration);
        $updateTask->bindParam(":id", $taskId);
        $updateTask->execute();

        if ($fetchBranchItem) {
            $updateBranchItem = $conn->prepare("UPDATE branch_tasks SET tasks = :tasks, remarks = :remarks, duration = :duration WHERE task_id = :task_id");
            $updateBranchItem->bindParam(":tasks", $task);
            $updateBranchItem->bindParam(":remarks", $remarks);
            $updateBranchItem->bindParam(":duration", $duration);
            $updateBranchItem->bindParam(":task_id", $taskId);
            $updateBranchItem->execute();
        }

        echo 'updated';
        exit();
    }
} catch (PDOException $e) {
    $errorMessage = "PDOException: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine() . "\n";
    file_put_contents('error_log.txt', $errorMessage, FILE_APPEND);
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "Error " . $e->getMessage();
}
