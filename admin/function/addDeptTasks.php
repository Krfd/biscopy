<?php

// file_put_contents('debug_log.txt', print_r($_POST, true), FILE_APPEND);
$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";

function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

set_error_handler("errorHandler");

try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}

$supId = $_POST['sup_id'];
$supervisor = $_POST['supervisor'];
$department = $_POST['department'];
$branch = $_POST['branch'];
$desc = $_POST['description'];
if (isset($_POST['prerequisiteDept'])) {
    $prqDept = $_POST['prerequisiteDept'];

    if ($prqDept && !empty($prqDept)) {
        $prqDeptItem = implode(",", $prqDept);
    } else {
        $prqDeptItem = '';
    }

    if (isset($_POST['prerequisite'])) {
        $prq = $_POST['prerequisite'];
        if ($prq && !empty($prq)) {
            $prqItem = implode(",", $prq);
        }
    } else {
        $prqItem = '';
    }
} else {
    $prqDeptItem = '';
    $prqItem = '';
}

if (
    isset($_POST['task']) && is_array($_POST['task']) && is_array($desc) && count($_POST['task']) === count($desc)
) {
    $tasks = $_POST['task'];

    $status = 0;

    // Loop through each task and its corresponding description
    foreach ($tasks as $index => $task) {
        try {
            $description = $desc[$index]; // Get the corresponding description
            $removed = 0;

            $addTasks = $conn->prepare("INSERT INTO tasks (user_id, supervisor, department, branch, tasks, prqDept, prq, status, description, removed, created, modified)
            VALUES (:user_id, :supervisor, :department, :branch, :tasks, :prqDept, :prq, :status, :description, :removed, SYSDATETIME(), SYSDATETIME())");

            $addTasks->bindParam(":user_id", $supId);
            $addTasks->bindParam(":supervisor", $supervisor);
            $addTasks->bindParam(":department", $department);
            $addTasks->bindParam(":branch", $branch);
            $addTasks->bindParam(":tasks", $task);
            $addTasks->bindParam(":prqDept", $prqDeptItem);
            $addTasks->bindParam(":prq", $prqItem);
            $addTasks->bindParam(":status", $status);
            $addTasks->bindParam(":description", $description);
            $addTasks->bindParam(":removed", $removed);
            $addTasks->execute();
        } catch (PDOException $e) {
            echo $e->getMessage();
            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        }
    }
    echo 'added';
    exit();
} else {
    echo 'Error: tasks and descriptions do not match in length or one of them is not an array';
    exit();
}
