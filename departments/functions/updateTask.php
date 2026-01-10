<?php

include("config.php");

// $userId = $_POST['taskUserId'];
$userId = $_POST['taskUserId'];
$user_id = isset($_POST['user_id']) ? $_POST['user_id'] : null;
$finalUserId = !empty($user_id) ? $user_id : $userId;
$taskId = $_POST['taskId'];
$task_status = $_POST['status'];
$branch = isset($_POST['updated__branch']) && !empty($_POST['updated__branch']) ? $_POST['updated__branch'] : $_POST['branch'];
if ($task_status === "processing") {
    $task_status = isset($_POST['progress']) ? $_POST['progress'] : $task_status;
}
$branch_category = isset($_POST['branch_category']) ? $_POST['branch_category'] : $_POST['updated__branch__category'];
$dept = isset($_POST['branch_dept']) ? $_POST['branch_dept'] : $_POST['updated__dept'];

if ($branch_category == 'Transfer' || $branch_category == 'transfer') {
    $queryStat = $conn->prepare("SELECT isWarehouse FROM branches WHERE branch = :branch");
    $queryStat->execute([':branch' => $branch]);

    $queryStatus = $queryStat->fetchColumn();

    if ($queryStatus == 1) {
        $branch_category = 'Transfer Warehouse';
    } else {
        $branch_category = 'Transfer Branch';
    }
}

try {
    // $taskItem = $conn->prepare("SELECT * FROM tasks WHERE id = :id");
    $taskItem = $conn->prepare("SELECT * FROM tasks WHERE id = ?");
    // $taskItem->bindParam(":id", $taskId);
    $taskItem->execute([$taskId]);

    $fetchTask = $taskItem->fetchAll(PDO::FETCH_OBJ);

    if (!$fetchTask) {
        echo 'Task not found';
        exit();
    }

    if ((int)$task_status === 100) {
        $checkStarting = $conn->prepare("SELECT task_id, user_id FROM startingDates WHERE branch = ? AND task_id = ? AND user_id = ? AND dept = ? AND branch_status = ?");
        $checkStarting->execute([$branch, $taskId, $userId, $dept, $branch_category]);
        $res = $checkStarting->fetch(PDO::FETCH_OBJ);

        if ($res) {
            $updateStarting = $conn->prepare("UPDATE startingDates SET modified = SYSDATETIME() WHERE task_id = ? AND user_id = ? AND branch = ? AND dept = ? AND branch_status = ?");
            $updateStarting->execute([$taskId, $userId, $branch, $dept, $branch_category]);
        } else {
            $insertStarting = $conn->prepare("INSERT INTO startingDates (task_id, user_id, branch, dept, branch_status, modified) 
            VALUES (?, ?, ?, ?, ?, SYSDATETIME())");
            $insertStarting->execute([$taskId, $finalUserId, $branch, $dept, $branch_category]);
        }
    }

    if (isset($_POST['updated__branch'])) {
        if ($fetchTask) {
            foreach ($fetchTask as $item) {
                $status = $item->status;
                $prqDept = $item->prqDept;
                $duration = $item->duration;
                $created = $item->created;

                $createdDate = new DateTime(date('Y-m-d', strtotime($created)));
                $today = new DateTime(date('Y-m-d'));

                $daysPassed = $createdDate->diff($today)->days;
                $expectedStatus = '';

                if ($duration > 0) {
                    $expectedStatus = ($daysPassed / $duration) * 100;

                    if ($expectedStatus > 100) {
                        $expectedStatus = 100;
                    }
                    $expectedStatus = floor($expectedStatus);
                } else {
                    $expectedStatus = 0;
                }

                $created_Date = date('Y-m-d', strtotime($created));
                $currentDate = date('Y-m-d');

                $taskStatus = '';

                if ($prqDept && $task_status == 0) {
                    $taskStatus = 'Waiting';
                } elseif ($createdDate == $currentDate && $task_status == 0 && $task_status < 100) {
                    $taskStatus = 'In Progress';
                } elseif ($task_status < $expectedStatus || (($expectedStatus == 0 && $task_status < 100) && !$status)) {
                    $taskStatus = 'Delay';
                } elseif ($task_status == $expectedStatus && $expectedStatus != 0) {
                    $taskStatus = 'On track';
                } elseif ($task_status == 100) {
                    $taskStatus = 'Done';
                } else {
                    $taskStatus = 'Advance';
                }
            }
            $update_branch_task = $conn->prepare("UPDATE branch_tasks SET status = :status, modified = SYSDATETIME() WHERE branch = :branch AND task_id  =:task_id");
            $update_branch_task->bindParam(":status", $task_status);
            $update_branch_task->bindParam(":branch", $branch);
            $update_branch_task->bindParam(":task_id", $taskId);
            $update_branch_task->execute();

            echo 'updated';
            exit();
        }
    } else {
        if ($fetchTask) {
            foreach ($fetchTask as $item) {
                $task_id = $item->id;
                $supervisor = $item->supervisor;
                $department = $item->department;
                $task = $item->tasks;
                $duration = $item->duration;
                $prqDept = $item->prqDept;
                $prq = $item->prq;
                $status = $item->status;
                $remarks = $item->description;
                $created = $item->created;

                $createdDate = new DateTime(date('Y-m-d', strtotime($created)));
                $today = new DateTime(date('Y-m-d'));

                $daysPassed = $createdDate->diff($today)->days;
                $expectedStatus = '';

                if ($duration > 0) {
                    $expectedStatus = ($daysPassed / $duration) * 100;

                    if ($expectedStatus > 100) {
                        $expectedStatus = 100;
                    }
                    $expectedStatus = floor($expectedStatus);
                } else {
                    $expectedStatus = 0;
                }

                $created_Date = date('Y-m-d', strtotime($created));
                $currentDate = date('Y-m-d');

                $taskStatus = '';

                if ($prqDept && $task_status == 0) {
                    $taskStatus = 'Waiting';
                } elseif ($createdDate == $currentDate && $task_status == 0 && $task_status < 100) {
                    $taskStatus = 'In Progress';
                } elseif ($task_status < $expectedStatus || (($expectedStatus == 0 && $task_status < 100) && !$task_status)) {
                    $taskStatus = 'Delay';
                } elseif ($task_status == $expectedStatus && $expectedStatus != 0) {
                    $taskStatus = 'On track';
                } elseif ($task_status == 100) {
                    $taskStatus = 'Done';
                } else {
                    $taskStatus = 'Advance';
                }

                $checkTask = $conn->prepare("SELECT id FROM branch_tasks WHERE task_id = :task_id AND user_id = :user_id AND branch = :branch");
                $checkTask->bindParam(":task_id", $task_id);
                $checkTask->bindParam(":user_id", $userId);
                $checkTask->bindParam(":branch", $branch);
                $checkTask->execute();

                $getTaskRow = $checkTask->fetchAll(PDO::FETCH_OBJ);

                if (count($getTaskRow) >= 1) {

                    $updateTask = $conn->prepare("UPDATE branch_tasks SET status = :status, modified = SYSDATETIME() WHERE task_id = :task_id AND branch = :branch");
                    $updateTask->bindParam(":status", $task_status);
                    $updateTask->bindParam(":task_id", $task_id);
                    $updateTask->bindParam(":branch", $branch);
                    $updateTask->execute();

                    echo "updated";
                    exit();
                } else {
                    $branch_task = $conn->prepare("INSERT INTO branch_tasks (task_id, user_id, branch, supervisor, department, branch_category, tasks, duration, prqDept, prq, status, task_status, remarks, removed, created, modified)
                VALUES (:task_id, :user_id, :branch, :supervisor, :department, :branch_category, :tasks, :duration, :prqDept, :prq, :status, :task_status, :remarks, 0, :created, SYSDATETIME())");
                    $branch_task->bindParam(":task_id", $task_id);
                    $branch_task->bindParam(":user_id", $userId);
                    $branch_task->bindParam(":branch", $branch);
                    $branch_task->bindParam(":supervisor", $supervisor);
                    $branch_task->bindParam(":department", $department);
                    $branch_task->bindParam(":branch_category", $branch_category);
                    $branch_task->bindParam(":tasks", $task);
                    $branch_task->bindParam(":duration", $duration);
                    $branch_task->bindParam(":prqDept", $prqDept);
                    $branch_task->bindParam(":prq", $prq);
                    $branch_task->bindParam(":status", $task_status);
                    $branch_task->bindParam(":task_status", $taskStatus);
                    $branch_task->bindParam(":remarks", $remarks);
                    $branch_task->bindParam(":created", $created);
                    $branch_task->execute();

                    echo "updated";
                    exit();
                }
            }
        } else {
            echo 'empty fetch task';
            exit();
        }
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "Error " . $e->getMessage();
}
