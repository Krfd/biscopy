<?php

include("../../config/conn.php");

$supId = $_POST['sup_id'];
$supervisor = $_POST['supervisor'];
$department = $_POST['department'];
$branch_category = $_POST['category'];
$desc = $_POST['description'];
if (isset($_POST['prerequisiteDept'])) {
    $prqDept = $_POST['prerequisiteDept'];

    if ($prqDept && !empty($prqDept)) {
        $prqDeptItem = implode(",", $prqDept);
    } else {
        $prqDeptItem = NULL;
    }

    if (isset($_POST['prerequisite'])) {
        $prq = $_POST['prerequisite'];
        if ($prq && !empty($prq)) {
            $prqItem = implode(",", $prq);
        }
    } else {
        $prqItem = NULL;
    }
} else {
    $prqDeptItem = NULL;
    $prqItem = NULL;
}
$duration = $_POST['duration'];

if (
    isset($_POST['task']) && is_array($_POST['task']) && is_array($desc) && count($_POST['task']) === count($desc)
) {
    $tasks = $_POST['task'];
    $status = 0;
    $task_status = 'New';

    foreach ($tasks as $index => $task) {
        try {
            $description = $desc[$index];
            $removed = 0;

            $stmt = $conn->prepare("INSERT INTO tasks (user_id, supervisor, department, branch_category, tasks, duration, prqDept, prq, status, task_status, description, removed, created, modified)
            VALUES (:user_id, :supervisor, :department, :branch_category, :tasks, :duration, :prqDept, :prq, :status, :task_status, :description, :removed, SYSDATETIME(), SYSDATETIME())");
            $stmt->bindValue(':user_id', $supId);
            $stmt->bindValue(':supervisor', $supervisor);
            $stmt->bindValue(':department', $department);
            $stmt->bindValue(':branch_category', $branch_category);
            $stmt->bindValue(':tasks', $task);
            $stmt->bindValue(':duration', $duration);
            $stmt->bindValue(':prqDept', $prqDeptItem);
            $stmt->bindValue(':prq', $prqItem);
            $stmt->bindValue(':status', $status);
            $stmt->bindValue(':task_status', $task_status);
            $stmt->bindValue(':description', $description);
            $stmt->bindValue(':removed', $removed);
            $stmt->execute();
        } catch (PDOException $e) {
            echo $e->getMessage();
            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        }
    }
    echo "added";
    exit();
} else {
    echo 'Error: tasks and descriptions do not match in length or one of them is not an array';
    exit();
}
