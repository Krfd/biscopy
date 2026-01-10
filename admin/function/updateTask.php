<?php

include("../../config/conn.php");

$userId = htmlspecialchars($_POST['taskUserId']);
$taskId = htmlspecialchars($_POST['taskId']);
$task_status = htmlspecialchars($_POST['status']);
$branch = isset($_POST['branch']) && !empty($_POST['branch']) ? $_POST['branch'] : $_POST['updated__branch'];
$branch_status = isset($_POST['branch_status']) && !empty($_POST['branch_status']) ? $_POST['branch_status'] : $_POST['branch__status'];
$dept = htmlspecialchars($_POST['dept']);

if ($branch_status == 'Transfer' || $branch_status == 'transfer') {
    // $queryStat = $conn->prepare("SELECT isWarehouse FROM branches WHERE branch = :branch");
    // $queryStat->execute([':branch' => $branch]);

    // $queryStatus = $queryStat->fetchColumn();

    // if ($queryStatus == 1) {
    //     $branch_status = 'Transfer Warehouse';
    // } else {
    //     $branch_status = 'Transfer Branch';
    // }

    $checkWarehouse =  $conn->prepare("SELECT [branch]
    FROM [WH_SEQUENCE].dbo.WH_INFO
    WHERE WHTYPE = 'M'
      AND (LEN(HUB) > 4 OR HUB = 'NWC1')
      AND branch = :branch");
    $checkWarehouse->execute([':branch' => $branch]);

    if ($checkWarehouse) {
        $branch_status = 'Transfer Warehouse';
    }

    $checkBranch = $conn->prepare("SELECT [branch]
    FROM [WH_SEQUENCE].dbo.WH_INFO
    WHERE LEN(HUB) >= 4
      AND (
            (WHTYPE <> 'M' OR WHTYPE IS NULL)
            OR (WHTYPE = 'M' AND LEN(HUB) = 4 AND HUB != 'NWC1')
          )
      AND branch != 'OTON'
      AND branch = :branch");
    $checkBranch->execute([':branch' => $branch]);

    $fetchWarehouse = $checkWarehouse->fetchColumn();
    $fetchBranch = $checkBranch->fetchColumn();

    if ($checkBranch) {
        $branch_status = 'Transfer Branch';
    }
}

if ($task_status == "processing") {
    $progress = htmlspecialchars($_POST['progress']);

    $task_status = $progress;
}

$expectedStatus = '';
$taskStatus = '';
$currentDate = date('Y-m-d');
$today = new DateTime(date('Y-m-d'));

try {
    $taskItem = $conn->prepare("SELECT * FROM tasks WHERE id = :id");
    $taskItem->bindParam(":id", $taskId);
    $taskItem->execute();

    $fetchTask = $taskItem->fetch(PDO::FETCH_OBJ);

    // UPDATE STARTING DATES IF ANY 

    $checkStartingDate = $conn->prepare("SELECT id, task_id FROM startingDates WHERE task_id = :task_id AND user_id = :user_id AND branch = :branch AND dept = :dept AND branch_status = :branch_status");
    $checkStartingDate->bindParam(":task_id", $taskId);
    $checkStartingDate->bindParam(":user_id", $userId);
    $checkStartingDate->bindParam(":branch", $branch);
    $checkStartingDate->bindParam(":dept", $dept);
    $checkStartingDate->bindParam(":branch_status", $branch_status);
    $checkStartingDate->execute();

    $getStartingDate = $checkStartingDate->fetchColumn();

    if ((int)$task_status === 100) {
        if ($getStartingDate) {
            $update_modified_date = $conn->prepare('UPDATE startingDates SET modified = SYSDATETIME() WHERE task_id = :task_id AND user_id = :user_id AND branch = :branch AND dept = :dept AND branch_status = :branch_status');
            $update_modified_date->bindParam(":task_id", $taskId);
            $update_modified_date->bindParam(":user_id", $userId);
            $update_modified_date->bindParam(":branch", $branch);
            $update_modified_date->bindParam(":dept", $dept);
            $update_modified_date->bindParam(":branch_status", $branch_status);
            $update_modified_date->execute();
        } else {
            $insert_starting_date = $conn->prepare("INSERT INTO startingDates (task_id, user_id, branch, dept, branch_status, modified)
        VALUES(:task_id, :user_id, :branch, :dept, :branch_status, SYSDATETIME())");
            $insert_starting_date->bindParam(":task_id", $taskId);
            $insert_starting_date->bindParam(":user_id", $userId);
            $insert_starting_date->bindParam(":branch", $branch);
            $insert_starting_date->bindParam(":dept", $dept);
            $insert_starting_date->bindParam(":branch_status", $branch_status);
            $insert_starting_date->execute();
        }
    }

    // END UPDATING STARTING DATE

    if (isset($_POST['updated__branch']) && !empty($_POST['updated__branch'])) {
        if ($fetchTask) {
            $id = $fetchTask->id;
            $status = $fetchTask->status;
            $prqDept = $fetchTask->prqDept;
            $duration = $fetchTask->duration;
            $created = $fetchTask->created;
            $task__status = $fetchTask->task_status;

            $createdDate = new DateTime(date('Y-m-d', strtotime($created)));

            $daysPassed = $createdDate->diff($today)->days;

            if ($duration > 0) {
                $expectedStatus = ($daysPassed / $duration) * 100;

                if ($expectedStatus > 100) {
                    $expectedStatus = 100;
                }
                $expectedStatus = floor($expectedStatus);
            } else {
                $expectedStatus = 0;
            }

            $created__ = date('Y-m-d', strtotime($created));

            if ($created__ == $currentDate && ($task_status == 0 && $task_status < 100)) {
                $taskStatus = 'In Progress';
            } elseif ($task_status < $expectedStatus || (($expectedStatus == 0 && $task_status < 100) && !$task_status)) {
                $taskStatus = 'Delay';
            } elseif ($task_status == $expectedStatus && $expectedStatus != 0) {
                $taskStatus = 'On Track';
            } elseif ($task_status == 100) {
                $taskStatus = 'Done';
            } else {
                $taskStatus = 'Advanced';
            }

            $update_branch_task = $conn->prepare("UPDATE branch_tasks SET branch_category = :branch_category, status = :status, task_status = :task_status, modified = SYSDATETIME() WHERE task_id = :task_id AND user_id = :user_id AND branch = :branch");
            $update_branch_task->bindParam(":branch_category", $branch_status);
            $update_branch_task->bindParam(":status", $task_status);
            $update_branch_task->bindParam(":task_status", $taskStatus);
            $update_branch_task->bindParam(":task_id", $id);
            $update_branch_task->bindParam(":user_id", $userId);
            $update_branch_task->bindParam(":branch", $branch);
            $update_branch_task->execute();

            echo 'updated';
            exit();
        }
    } else {
        if ($fetchTask) {
            $task_id = $fetchTask->id;
            $supervisor = $fetchTask->supervisor;
            $department = $fetchTask->department;
            $task = $fetchTask->tasks;
            $duration = $fetchTask->duration;
            $prqDept = $fetchTask->prqDept;
            $prq = $fetchTask->prq;
            $status = $fetchTask->status;
            $task__status = $fetchTask->task_status;
            $remarks = $fetchTask->description;
            $created = $fetchTask->created;

            $createdDate = new DateTime();
            if (!empty($fetchTask->created) && !($prqDept && $prq)) {
                $createdDate = new DateTime(date('Y-m-d', strtotime($fetchTask->created)));
            }

            $daysPassed = $createdDate->diff($today)->days;

            if ($duration > 0) {
                $expectedStatus = ($daysPassed / $duration) * 100;

                if ($expectedStatus > 100) {
                    $expectedStatus = 100;
                }
                $expectedStatus = floor($expectedStatus);
            } else {
                $expectedStatus = 0;
            }

            $created__ = date('Y-m-d', strtotime($created));

            if ($created__ == $currentDate && ($task_status == 0 && $task_status < 100)) {
                $taskStatus = 'In Progress';
            } elseif ($task_status < $expectedStatus || (($expectedStatus == 0 && $task_status < 100) && !$task_status)) {
                $taskStatus = 'Delay';
            } elseif ($task_status == $expectedStatus && $expectedStatus != 0) {
                $taskStatus = 'On Track';
            } elseif ($task_status == 100) {
                $taskStatus = 'Done';
            } else {
                $taskStatus = 'Advanced';
            }

            $checkTask = $conn->prepare("SELECT id FROM branch_tasks WHERE task_id = :task_id AND branch = :branch");
            $checkTask->bindParam(":task_id", $task_id);
            $checkTask->bindParam(":branch", $branch);
            $checkTask->execute();

            $getTaskRow = $checkTask->fetchAll(PDO::FETCH_OBJ);

            if ($getTaskRow) {

                $updateTask = $conn->prepare("UPDATE branch_tasks SET branch_category = :branch_category, status = :status, task_status = :task_status, modified = SYSDATETIME() WHERE task_id = :task_id AND branch = :branch");
                $updateTask->bindParam(":branch_category", $branch_status);
                $updateTask->bindParam(":status", $task_status);
                $updateTask->bindParam(":task_status", $taskStatus);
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
                $branch_task->bindParam(":branch_category", $branch_status);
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
    }
} catch (PDOException $e) {
    $errorMessage = "PDOException: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine() . "\n";

    // Log the error to a text file
    file_put_contents('error_log.txt', $errorMessage, FILE_APPEND);

    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "Error " . $e->getMessage();
}
