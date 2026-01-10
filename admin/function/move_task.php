<?php

include("../../config/conn.php");

if (!isset($_GET['id']) || !isset($_GET['user_id']) || !isset($_GET['dept']) || !isset($_GET['supervisor'])) {
    echo "Invalid request";
    exit();
}

$task_id = $_GET['id'];
$user_id = $_GET['user_id'];
$dept = $_GET['dept'];
$supervisor = $_GET['supervisor'];

try {
    $move = $conn->prepare("UPDATE tasks SET user_id = :user_id, supervisor = :supervisor, department = :department, status = 0, task_status = NULL, proj_date = SYSDATETIME() WHERE id = :id");
    $move->bindParam(":user_id", $user_id);
    $move->bindParam(":supervisor", $supervisor);
    $move->bindParam(":department", $dept);
    $move->bindParam(":id", $task_id);
    $move->execute();

    echo "moved";
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
