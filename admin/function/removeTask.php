<?php

include("../../config/conn.php");

if (!isset($_GET['id'])) {
    echo "Invalid request";
    exit();
}
$task_id = $_GET['id'];
try {
    $removeTask = $conn->prepare("UPDATE tasks SET removed = 1 WHERE id = :id");
    $removeTask->bindParam(":id", $task_id);
    $removeTask->execute();

    echo "removed";
    exit();
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
