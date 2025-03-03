<?php

include("config.php");

$userId = htmlspecialchars($_POST['taskUserId']);
$taskId = htmlspecialchars($_POST['taskId']);
$status = htmlspecialchars($_POST['status']);
if ($status == "processing") {
    $progress = htmlspecialchars($_POST['progress']);

    $status = $progress;
}

try {
    $task = $conn->prepare("UPDATE tasks SET status = :status, modified = SYSDATETIME() WHERE id = :id AND user_id = :user_id");
    $task->bindParam(":status", $status);
    $task->bindParam(":id", $taskId);
    $task->bindParam(":user_id", $userId);
    $task->execute();

    echo "updated";
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "Error " . $e->getMessage();
}
