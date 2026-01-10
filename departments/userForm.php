<?php

use function PHPSTORM_META\type;

include("functions/config.php");

if (isset($_GET['branch'])) {
    $branch = $_GET['branch'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proposal</title>
    <link rel="icon" href="../icons/logo.jpg" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/shadow.css" />
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        .form-control,
        .form-select {
            border: 0px solid transparent;
            outline: 0.3px solid grey;
            box-shadow: 5px 5px transparent;
        }

        .form-control:focus,
        .form-select:focus {
            border: 0px solid #333333;
            outline: 0.3px solid #333333;
            box-shadow: 5px 5px #333333;
        }

        body {
            background: #e4e9f7;
        }

        .overall-progress {
            overflow-y: auto;
        }

        .overall-progress::-webkit-scrollbar {
            width: 5px;
        }

        .overall-progress::-webkit-scrollbar-track {
            background: #CECECE;
            border-radius: 50px;
        }

        .overall-progress::-webkit-scrollbar-thumb {
            background: #33A1F1;
            border-radius: 50px;
        }

        table thead {
            position: sticky;
            top: 0;
            z-index: 1;
            background-color: #f8f9fa
        }
    </style>
</head>

<body>
    <?php

    // UPDATED TASKS
    $branchContainer = $conn->prepare("SELECT id, task_id, user_id, branch, supervisor, department, branch_category, tasks, prqDept, prq, status, remarks, created FROM branch_tasks WHERE user_id = :user_id AND branch = :branch ORDER BY id");
    $branchContainer->bindParam(":user_id", $user_id);
    $branchContainer->bindParam(":branch", $branch);
    $branchContainer->execute();

    $fetchBranchTasks = $branchContainer->fetchAll(PDO::FETCH_OBJ);

    // NON-UPDATED TASKS
    $taskContainer = $conn->prepare("SELECT id, user_id, supervisor, department, branch_category, tasks, prqDept, prq, status, description, created FROM tasks ORDER BY id");
    $taskContainer->execute();

    $fetchTaskLists = $taskContainer->fetchAll(PDO::FETCH_OBJ);

    // UPDATED TASKS
    if ($fetchBranchTasks) {
        foreach ($fetchBranchTasks as $updated_item) {

            $branch__task_id = $updated_item->id;
            $branch__task_id_ = $updated_item->task_id;
            $task__user_id = $updated_item->user_id;
            $task__branch = $updated_item->branch;
            $task__branch__category = $updated_item->branch_category;
            $task__sup = $updated_item->supervisor;
            $task__dept = $updated_item->department;
            $task__ = $updated_item->tasks;
            $prq__Dept = $updated_item->prqDept;
            $prq__ = $updated_item->prq;
            $remarks__ = $updated_item->remarks;
            $created__task = $updated_item->created;
            $updated__date_start = date('F j, Y', strtotime($created__task));
            $updated__task_status = $updated_item->status;

            if (is_array($prq__)) {
                $prq__ = implode(",", $prq__);
            } else {
                $prq__ = (string) $prq__;
            }

            if (is_array($prq__Dept)) {
                $prq__Dept = implode(",", $prq__Dept);
            } else {
                $prq__Dept = (string) $prq__Dept;
            }
    ?>
            <div class="modal p-4 py-md-5 fade" tabindex="-1"
                role="dialog"
                id="task__<?php echo $branch__task_id ?>">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <form method="post" id="updateTask_<?php echo $branch__task_id ?>">
                            <input type="hidden" name="taskId" value="<?php echo $branch__task_id_ ?>">
                            <input type="hidden" name="taskUserId" value="<?php echo $branch__task_id ?>">
                            <input type="hidden" name="user_id" value="<?php echo $task__user_id ?>">
                            <input type="hidden" name="updated__branch" value="<?php echo $task__branch ?>">
                            <input type="hidden" name="updated__branch__category" value="<?php echo $task__branch__category ?>">
                            <input type="hidden" name="updated__dept" value="<?php echo $task__dept ?>">
                            <div class="modal-body text-start mx-auto">
                                <div class="d-flex justify-content-between w-100">
                                    <h3 class="mb-0 fw-bold text-center w-100 text-secondary-emphasis" style="letter-spacing: -1px;">Update Task</h5>
                                </div>
                                <hr>
                                <div class="mt-3 p-2">
                                    <h3 class="fw-bold text-secondary-emphasis" style="letter-spacing: -1px;">
                                        TASK: <?php echo $task__ ?>
                                    </h3>
                                    <p class="text-secondary-emphasis mt-3"><span class="fw-bold">Remarks: </span> <?php echo $remarks__ ?></p>
                                    <?php

                                    $updatedPrqContainer = explode(",", $prq__);

                                    foreach ($updatedPrqContainer as $prq_item) {
                                        $checkPreq__ = $conn->prepare("SELECT status FROM branch_tasks WHERE id = :id AND branch = :branch");
                                        $checkPreq__->bindParam(":id", $prq_item);
                                        $checkPreq__->bindParam(":branch", $branch);
                                        $checkPreq__->execute();

                                        $fetchPreq__ = $checkPreq__->fetchAll(PDO::FETCH_OBJ);

                                        $allStatus__ = true;

                                        if ($fetchPreq__) {
                                            foreach ($fetchPreq__ as $preq__) {
                                                $preq__ = $preq__->status;

                                                if ($preq__ !== 100) {
                                                    $allStatus__ = false;
                                                    break;
                                                }
                                            }
                                        }
                                    }

                                    if (empty($prq__Dept) || $prq__Dept === "null") {
                                        $sql__ = "SELECT id, user_id, department, tasks, status FROM branch_tasks WHERE user_id = :user_id AND branch = :branch AND status != 100";
                                        $checkPrq__ = $conn->prepare($sql__);
                                        $checkPrq__->bindParam(":user_id", $prq__Dept);
                                        $checkPrq__->bindParam(":branch", $branch);
                                    } else {
                                        try {
                                            $prq__DeptArray = explode(",", $prq__Dept);
                                            $placeholders__user_ids = implode(",", array_fill(0, count($prq__DeptArray), '?'));

                                            $prq__Array = explode(",", $prq__);
                                            $placeholders__task_id = implode(",", array_fill(0, count($prq__Array), '?'));

                                            $sql__ = "SELECT id, user_id, department, tasks, status FROM branch_tasks WHERE user_id IN ($placeholders__user_ids) AND task_id IN ($placeholders__task_id) AND branch = ? AND status != 100";
                                            $checkPrq__ = $conn->prepare($sql__);
                                            foreach ($prq__DeptArray as $index => $task_user_id) {
                                                $checkPrq__->bindValue($index + 1, $task_user_id, PDO::PARAM_INT);
                                            }
                                            foreach ($prq__Array as $index => $task_Id) {
                                                $checkPrq__->bindValue(count($prq__DeptArray) + $index + 1, $task_Id, PDO::PARAM_INT);
                                            }

                                            $checkPrq__->bindValue(count($prq__DeptArray) + count($prq__Array) + 1, $branch, PDO::PARAM_STR);
                                        } catch (PDOException $e) {
                                            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                        }
                                    }

                                    $checkPrq__->execute();

                                    $fetchPrq__ = $checkPrq__->fetchAll(PDO::FETCH_OBJ);

                                    if ($fetchPrq__) {
                                        echo '<h5 class="text-danger fw-bold">Prerequisite: </h5>';
                                        foreach ($fetchPrq__ as $prerequisite__) {

                                            $prq__id = $prerequisite__->id;
                                            $prq__user_id = $prerequisite__->user_id;
                                            $prq__dept_ = $prerequisite__->department;
                                            $prq__tasks = $prerequisite__->tasks;
                                            $prq__status = $prerequisite__->status;

                                            $target__ = 100 - $prq__status;

                                            $bg__ = 'bg-primary';

                                            echo '<div class="accordion" id="prq__accordion_' . $prq__user_id . '">
                                                    <div class="accordion-item mt-2 shadow-sm">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" aria-expanded="true" data-bs-target="#task__' . $prq__id . '" aria-controls="task_' . $prq__id . '">
                                                            ' . $prq__dept_ . ' - ' . $prq__tasks . '
                                                            </button>
                                                        </h2>
                                                        <div id="task_' . $prq__id . '" class="accordion-collapse collapse show" data-bs-parent="#prq__accordion_' . $prq__user_id . '">
                                                            <div class="accordion-body">
                                                                <div class="d-flex align-items-center rounded-1">
                                                                    <small class="mr-2 mb-0 fw-semibold">Progress:</small>
                                                                    <div class="progress mb-0 ms-2" role="progressbar" aria-label="Animated striped example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" id="progress-bar" style="flex-grow: 1;">
                                                                        <div class="progress-bar progress-bar-striped progress-bar-animated ' . $bg__ . '" style="width: ' . $prq__status . '%;">' . ($prq__status > 15 ? "Progress" : "")  . " " . $prq__status . '%</div>
                                                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: ' . $target__ . '%;"> ' . ($target__ > 10 ? "Remaining" : "") . " " . $target__ . '%</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>';
                                        }
                                    } else {
                                        // TASK WITHOUT PREREQUISITE
                                    ?>
                                        <div class="mt-3 d-flex flex-column flex-md-row align-items-center">
                                            <h5 class="fw-semibold">Mark this task as: </h5>
                                            <select name="status" id="status_<?php echo $branch__task_id ?>" class="form-select col ms-md-3">
                                                <option value="processing">Processing</option>
                                                <?php

                                                if ($updated__task_status == 100) {
                                                    echo '<option value="100" selected>Completed</option>';
                                                } else {
                                                    echo '<option value="100">Completed</option>';
                                                }

                                                ?>
                                            </select>
                                        </div>
                                        <div class="d-flex align-items-center gap-2" id="progressContainer_<?php echo $branch__task_id ?>">
                                            <label for="customRange_<?php echo $branch__task_id ?>" class="form-label">Rate the progress:</label>
                                            <input type="range" class="form-range col" value="<?php echo $updated__task_status ?>" id="customRange_<?php echo $branch__task_id ?>" min="0" max="100" name="progress" oninput="document.getElementById('progressPercentage_<?php echo $branch__task_id; ?>').textContent = this.value + '%'">
                                            <span id="progressPercentage_<?php echo $branch__task_id ?>" class="ms-2">0%</span>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                            <?php
                            if (!$fetchPrq__) {
                            ?>
                                <div class="modal-footer flex-nowrap p-0">
                                    <button type="submit" name="updateTask" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold" id="save_<?php echo $branch__task_id ?>">Save</button>
                                    <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0" data-bs-dismiss="modal" id="cancel_<?php echo $branch__task_id ?>">Cancel</button>
                                </div>
                            <?php
                            }
                            ?>
                        </form>
                        <script>
                            function setupModalEventListeners() {
                                document.querySelectorAll('input[id^="customRange_"]').forEach(function(rangeInput) {
                                    const taskId = rangeInput.id.replace("customRange_", "");
                                    const progressPercentage = document.getElementById('progressPercentage_' + taskId);
                                    const progressContainer = document.getElementById('progressContainer_' + taskId);
                                    const optionsContainer = document.getElementById('status_' + taskId);

                                    function setTrackColor(value) {
                                        let color;
                                        color = '#007bff';
                                        rangeInput.style.background = `linear-gradient(to right, ${color} ${value}%, #ddd ${value}%)`;
                                    }

                                    if (rangeInput) {
                                        const value = parseInt(rangeInput.value);
                                        progressPercentage.textContent = value + '%';
                                        setTrackColor(value);

                                        if (value === 100 && optionsContainer && optionsContainer.value === "100") {
                                            progressContainer.classList.add('d-none');
                                        }

                                        rangeInput.addEventListener('input', function() {
                                            const percentage = parseInt(this.value);
                                            progressPercentage.textContent = percentage + '%';
                                            setTrackColor(percentage);
                                            // console.log(percentage)
                                        });
                                    }

                                    if (optionsContainer) {
                                        optionsContainer.addEventListener("change", function() {
                                            if (this.value === "100") {
                                                progressContainer.classList.add("d-none");
                                            } else {
                                                progressContainer.classList.remove("d-none");
                                            }
                                        });

                                        // Initialize state
                                        if (optionsContainer.value === "100") {
                                            progressContainer.classList.add("d-none");
                                        } else {
                                            progressContainer.classList.remove("d-none");
                                        }
                                    }
                                });
                            }

                            document.addEventListener('DOMContentLoaded', setupModalEventListeners);
                        </script>
                    </div>
                </div>
            </div>

        <?php
        }
    }

    // NON UPDATED TASKS
    if ($fetchTaskLists) {
        foreach ($fetchTaskLists as $taskItem) {
            $taskId = $taskItem->id;
            $taskUser_id = $taskItem->user_id;
            $taskBranchCategory = $taskItem->branch_category;
            $taskSup = $taskItem->supervisor;
            $taskDept = $taskItem->department;
            $mainTask = $taskItem->tasks;
            $prqDept = $taskItem->prqDept;
            $prq = $taskItem->prq;
            $description = $taskItem->description;
            $created = $taskItem->created;
            $date_start = date('F j, Y', strtotime($created));
            $stat = $taskItem->status;

            if (is_array($prq)) {
                $prq = implode(",", $prq);
            } else {
                $prq = (string) $prq;
            }

            if (is_array($prqDept)) {
                $prqDept = implode(",", $prqDept);
            } else {
                $prqDept = (string) $prqDept;
            }
        ?>
            <div
                class="modal p-4 py-md-5 fade"
                tabindex="-1"
                role="dialog"
                id="task_<?php echo $taskId ?>">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <form method="post" id="updateTask_<?php echo $taskId ?>">
                            <input type="hidden" name="taskId" value="<?php echo $taskId ?>">
                            <input type="hidden" name="taskUserId" value="<?php echo $taskUser_id ?>">
                            <input type="hidden" name="branch" value="<?php echo $branch ?>">
                            <input type="hidden" name="branch_category" value="<?php echo $taskBranchCategory ?>">
                            <input type="hidden" name="branch_dept" value="<?php echo $taskDept ?>">
                            <div class="modal-body text-start mx-auto">
                                <div class="d-flex justify-content-between w-100">
                                    <h3 class="mb-0 fw-bold text-center w-100 text-secondary-emphasis" style="letter-spacing: -1px;">Update Task</h3>
                                </div>
                                <hr>
                                <div class="mt-3 p-2">
                                    <h3 class="fw-bold text-secondary-emphasis" style="letter-spacing: -1px">
                                        TASK:
                                        <?php echo $mainTask ?>
                                    </h3>
                                    <p class="text-secondary-emphasis mt-3"><span class="fw-bold">Remarks:</span> <?php echo (isset($description) && !empty($description) ? $description : 'No Remarks') ?></p>
                                    <?php

                                    try {

                                        $prqContainer = explode(",", $prq);

                                        $results = [];

                                        foreach ($prqContainer as $pq) {
                                            $checkPreq = $conn->prepare("SELECT status FROM tasks WHERE id = :id");
                                            $checkPreq->bindParam(":id", $pq);
                                            $checkPreq->execute();

                                            $fetchPreq = $checkPreq->fetchAll(PDO::FETCH_OBJ);

                                            $allStatus = true;

                                            if ($fetchPreq) {
                                                foreach ($fetchPreq as $preq) {
                                                    $preq = $preq->status;

                                                    if ($preq != 100) {
                                                        $allStatus = false;
                                                        break;
                                                    }
                                                }
                                            }
                                        }

                                        if (empty($prqDept)) {
                                            $sql = "SELECT id, user_id, department, tasks, status FROM tasks WHERE user_id = :user_id AND status != 100";
                                            $checkPrq = $conn->prepare($sql);
                                            $checkPrq->bindParam(":user_id", $prqDept);
                                            $checkPrq->execute();
                                        } elseif (!empty($prqDept)) {

                                            $prqDeptArray = explode(',', $prqDept);
                                            $prqArray = explode(',', $prq);

                                            $placeholdersUserIds = implode(',', array_fill(0, count($prqDeptArray), '?'));
                                            $placeholdersTaskIds = implode(',', array_fill(0, count($prqArray), '?'));

                                            $sqlBranch = "SELECT task_id AS id, user_id, department, tasks, status FROM branch_tasks 
                                            WHERE user_id IN ($placeholdersUserIds) AND task_id IN ($placeholdersTaskIds) AND status != 100 AND branch = ?";
                                            $checkPrq = $conn->prepare($sqlBranch);

                                            foreach ($prqDeptArray as $index => $user_Id) {
                                                $checkPrq->bindValue($index + 1, $user_Id, PDO::PARAM_INT);
                                            }

                                            foreach ($prqArray as $index => $task_id) {
                                                $checkPrq->bindValue(count($prqDeptArray) + $index + 1, $task_id, PDO::PARAM_INT);
                                            }

                                            $checkPrq->bindValue(count($prqDeptArray) + count($prqArray) + 1, $branch, PDO::PARAM_STR);

                                            $checkPrq->execute();
                                            $branchResults = $checkPrq->fetchAll(PDO::FETCH_OBJ);

                                            $sqlTasks = "SELECT id, user_id, department, tasks, status FROM tasks WHERE user_id IN ($placeholdersUserIds) AND id IN ($placeholdersTaskIds) AND status != 100
                                                AND NOT EXISTS (SELECT 1 FROM branch_tasks WHERE branch_tasks.task_id = tasks.id AND branch_tasks.user_id = tasks.user_id AND branch_tasks.branch = ?)";

                                            $checkTasks = $conn->prepare($sqlTasks);

                                            foreach ($prqDeptArray as $index => $user_Id) {
                                                $checkTasks->bindValue($index + 1, $user_Id, PDO::PARAM_INT);
                                            }

                                            foreach ($prqArray as $index => $task_id) {
                                                $checkTasks->bindValue(count($prqDeptArray) + $index + 1, $task_id, PDO::PARAM_INT);
                                            }

                                            $checkTasks->bindValue(count($prqDeptArray) + count($prqArray) + 1, $branch, PDO::PARAM_STR);

                                            $checkTasks->execute();
                                            $taskResults = $checkTasks->fetchAll(PDO::FETCH_OBJ);

                                            // ✅ FILTERING HERE — AFTER BOTH QUERIES, BEFORE MERGE
                                            $branchTaskIds = array_map(function ($item) {
                                                return $item->id;
                                            }, $branchResults);

                                            $filteredTaskResults = array_filter($taskResults, function ($task) use ($branchTaskIds) {
                                                return !in_array($task->id, $branchTaskIds);
                                            });

                                            // ✅ MERGE ONLY UNIQUE TASKS
                                            $results = array_merge($branchResults, $filteredTaskResults);
                                        }

                                        $checkPrq->execute();

                                        $fetchPrq = $checkPrq->fetchAll(PDO::FETCH_OBJ);

                                        // TASK WITH PREREQUISITE
                                        if ($results) {
                                            echo '<h5 class="text-danger fw-bold">Prerequisites:</h5>';
                                            foreach ($results as $prerequisite) {
                                                $prq_id = $prerequisite->id;
                                                $prq_userId = $prerequisite->user_id;
                                                $prq_dept = $prerequisite->department;
                                                $prq_tasks = $prerequisite->tasks;
                                                $prq_status = $prerequisite->status;

                                                $target = 100 - $prq_status;

                                                $bg = 'bg-primary';

                                                echo '<div class="accordion" id="prq_accordion_' . $prq_userId . '">
                                                        <div class="accordion-item mt-2 shadow-sm">
                                                            <h2 class="accordion-header">
                                                                <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" aria-expanded="true" data-bs-target="#task_' . $prq_id . '" aria-controls="task_' . $prq_id . '">
                                                                    ' . $prq_dept . ' - ' . $prq_tasks . '
                                                                </button>
                                                            </h2>
                                                            <div id="task_' . $prq_id . '" class="accordion-collapse collapse show" data-bs-parent="#prq_accordion_' . $prq_userId . '">
                                                                <div class="accordion-body">
                                                                    <div class="d-flex align-items-center rounded-1">
                                                                        <small class="mr-2 mb-0 fw-semibold">Progress:</small>
                                                                        <div class="progress mb-0 ms-2" role="progressbar" aria-label="Animated striped example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" id="progress-bar" style="flex-grow: 1;">
                                                                            <div class="progress-bar progress-bar-striped progress-bar-animated ' . $bg . '" style="width: ' . $prq_status . '%;">' . ($prq_status > 20 ? "Progress" : "") . " " . $prq_status . '%</div>
                                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: ' . $target . '%">' . ($target > 20 ? "Remaining" : "")  . " " . $target . '%</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                     </div>';
                                            }
                                        } else {
                                            // TASK W/OUT PREREQUISITE
                                    ?>
                                            <div class="mt-3 d-flex flex-column flex-md-row align-items-center">
                                                <h5 class="fw-semibold">Mark this task as:</h5>
                                                <select name="status" class="form-select col ms-md-3" id="status_<?php echo $taskId . '_' . $taskUser_id ?>">
                                                    <option value="processing">Processing</option>
                                                    <option value="100" <?php echo $stat == 100 ? 'selected' : 'completed' ?>>Completed</option>
                                                </select>
                                            </div>
                                            <div class="d-flex align-items-center gap-2" id="progressContainer_<?php echo $taskId . '_' . $taskUser_id ?>">
                                                <label for="customRange_<?php echo $taskId ?>" class="form-label">Rate the progress:</label>
                                                <input type="range"
                                                    class="form-range col progress-slider"
                                                    value="<?php echo $stat ?>"
                                                    min="0"
                                                    max="100"
                                                    name="progress"
                                                    data-task-id="<?php echo $taskId ?>">
                                                <span id="progressPercentage_<?php echo $taskId . '_' . $taskUser_id ?>" data-task-id="<?php echo $taskId ?>" class="ms-2 progress-percentage">0%</span>
                                            </div>
                                    <?php
                                        }
                                    } catch (PDOException $e) {
                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                        echo "Error: " . $e->getMessage();
                                    }

                                    ?>
                                </div>
                            </div>
                            <?php

                            if (!$results) {
                            ?>
                                <div class="modal-footer flex-nowrap p-0">
                                    <button type="submit" name="updateTask" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold" id="save_<?php echo $taskId ?>">Save</button>
                                    <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                                        data-bs-dismiss="modal" id="cancel_<?php echo $taskId . '_' . $taskUser_id ?>">Cancel</button>
                                </div>
                            <?php
                            }
                            ?>
                        </form>
                        <script>
                            document.addEventListener('input', function(e) {
                                if (e.target.classList.contains('progress-slider')) {
                                    const taskId = e.target.getAttribute('data-task-id').trim();
                                    const modal = e.target.closest('.modal');
                                    const percentageSpan = modal.querySelector(`.progress-percentage[data-task-id="${taskId}"]`);
                                    if (percentageSpan) {
                                        const value = parseInt(e.target.value);
                                        percentageSpan.textContent = value + '%';

                                        setTrackColor(e.target);
                                    }
                                }
                            });

                            function setTrackColor(slider) {
                                const value = parseInt(slider.value);
                                let color;
                                color = '#007bff';

                                slider.style.background = `linear-gradient(to right, ${color} ${value}%, #ddd ${value}%)`;
                            }

                            document.addEventListener('DOMContentLoaded', function() {
                                document.querySelectorAll('.progress-slider').forEach(slider => {
                                    setTrackColor(slider);
                                });

                                document.querySelectorAll('select[id^="status_"]').forEach(select => {
                                    select.addEventListener("change", function() {
                                        const taskId = this.id.split('_')[1];
                                        const userId = this.id.split('_')[2];
                                        const progressContainer = document.getElementById(`progressContainer_${taskId}_${userId}`);


                                        if (this.value === "100") {
                                            progressContainer.classList.add("d-none");
                                        } else {
                                            progressContainer.classList.remove("d-none");
                                        }
                                    });
                                });

                                document.querySelectorAll('.modal').forEach(modalElement => {
                                    modalElement.addEventListener('hide.bs.modal', function() {
                                        if (modalElement.contains(document.activeElement)) {
                                            document.activeElement.blur();
                                        }
                                    });
                                });
                            });
                        </script>
                    </div>
                </div>
            </div>
        <?php
        }
    }

    include("../layout/deptLegend.php");

    $rm_id = isset($_GET['rm_id']) ? htmlspecialchars($_GET['rm_id']) : '';
    $proposal_id = isset($_GET['form_id']) ? htmlspecialchars($_GET['form_id']) : '';

    $userProposal = $conn->prepare("SELECT * FROM form WHERE id = :id AND user_id = :user_id");
    $userProposal->bindParam(":id", $proposal_id);
    $userProposal->bindParam(":user_id", $rm_id);
    $userProposal->execute();

    $fetchUserProposal = $userProposal->fetchAll(PDO::FETCH_OBJ);

    if ($fetchUserProposal) {
        foreach ($fetchUserProposal as $form) {

            $userId = $form->user_id;
            $branch = $form->branch;
            $rm = $form->manager;
            $branch_status = $form->branch_status;
            $area = $form->area;
            $ownership = $form->ownership;
            $target_date = $form->target_date;
            $mnth = $form->mnth;
            $yr = $form->yr;
            $rm = $form->manager;
            $rm_contact = $form->rm_contact;
            $branch_manager = $form->branch_manager;
            $bm_contact = $form->bm_contact;
            $cnc_manager = $form->cnc_manager;
            $cnc_contact = $form->cncm_contact;
            $warehouseman = $form->whsman;
            $whsman_contact = $form->whsman_contact;
            $company = $form->company;
            $property = $form->property;
            $population = $form->population;
            $household = $form->household;
            $household = $form->household;
            $livelihood = $form->livelihood;
            $firms = $form->firms;
            $st = $form->street;
            $bldg = $form->building;
            $brgy = $form->brgy;
            $mncplty = $form->municipality;
            $prov = $form->province;
            $zip_code = $form->zip_code;
            $bank = $form->bank;
            $distance = $form->distance;
            $telcom = $form->telcom;
            $lot = $form->lot;
            $frontage = $form->frontage;

            $map = $form->mapView;
            $front = $form->frontView;
            $right = $form->rightView;
            $rear = $form->rearView;
            $left = $form->leftView;
            $landmark = $form->landmark;
            $remarks = $form->remarks;
            $refDate = $form->refDate;

            $dissect = explode(", ", $landmark);

            $mapView =  '../' . $map;
            $frontView =  '../' . $front;
            $rightView =  '../' . $right;
            $rearView =  '../' . $rear;
            $leftView =  '../' . $left;

            $defaultDate = $form->modified;
            $dateCreated = $form->created;

            $started = $form->started;

            $warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
            $warehouseLists->execute();
            $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);
        ?>
            <div class="d-flex flex-column flex-md-row align-items-start mx-auto min-vh-100">
                <div class="d-none d-md-block py-3 py-md-0 px-3 px-md-0 pt-md-5">
                    <a href="proposals.php" class="clearfix ms-1 ms-md-5">
                        <button class="btn bg-light rounded-5 px-3 fw-bold shadow-sm" style="padding: 12px;" data-bs-toggle="popover" title="Return">
                            <i class="bi bi-arrow-left text-dark"></i>
                        </button>
                    </a>
                </div>
                <div class="col-md-11 d-flex flex-column flex-md-row gap-3 justify-content-between align-items-start px-3 px-md-5 py-3 py-md-5">
                    <!-- START -->
                    <div class="bg-light d-block rounded-2 shadow-sm col overall-progress" style="min-height: 90vh; max-height: 90vh;">
                        <div class="p-3">
                            <div class="d-flex flex-row pb-2">
                                <a href="proposals.php" class="d-md-none">
                                    <button class="btn rounded-5 fw-bold shadow-sm" style="padding: 6px 10px;" data-bs-toggle="popover" title="Return">
                                        <i class="bi bi-arrow-left text-dark"></i>
                                    </button>
                                </a>
                                <h1 class="fw-bold ms-4 ms-md-0 p-0 text-secondary-emphasis">Proposal Info</h1>
                            </div>
                            <div>
                                <h4 class="text-start ms-2 ms-md-0 fw-bold">Target Date: <strong class="text-danger"><?php echo isset($refDate) ? date("F d, Y", strtotime($refDate)) : $mnth . ' ' . $target_date . ', ' . $yr ?></strong></p>
                            </div>
                            <div class="d-flex flex-column mt-3">
                                <div class="d-flex flex-column flex-md-row column-gap-3">
                                    <div class="col d-flex flex-column gap-2">
                                        <div>
                                            <div>Branch Name:</div>
                                            <div> <strong><?php echo $branch ?></strong></div>
                                        </div>
                                        <div>
                                            <div>Branch Type: </div>
                                            <div><strong>

                                                    <?php
                                                    try {

                                                        if ($branch_status == 'Transfer' || $branch_status == 'transfer') {
                                                            $queryStat = $conn->prepare("SELECT isWarehouse FROM branches WHERE branch = :branch");
                                                            $queryStat->bindParam(":branch", $branch);
                                                            $queryStat->execute();

                                                            $queryStatus = $queryStat->fetchColumn();

                                                            if ($queryStatus == 1) {
                                                                $branch_status = 'Transfer Warehouse';
                                                            } else {
                                                                $branch_status = 'Transfer Branch';
                                                            }
                                                        }

                                                        echo $branch_status;
                                                    } catch (PDOException $e) {
                                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                    }

                                                    ?></strong></div>
                                        </div>
                                        <div>
                                            <div>Regional Manager: </div>
                                            <div><strong><?php echo $rm ?></strong></div>
                                        </div>
                                        <div>
                                            <div>RM Contact: </div>
                                            <div><strong><?php echo $rm_contact ?></strong></div>
                                        </div>
                                        <?php

                                        if (isset($branch_manager) && !empty($branch_manager)) {
                                            echo '<div>
                                                <div>Branch Manager: </div>
                                                <div><strong>' . $branch_manager . '</strong></div>
                                                </div>';
                                        }

                                        if (isset($branch_manager) && !empty($branch_manager)) {
                                            echo '<div>
                                                <div>BM Contact: </div>
                                                <div><strong>' . $bm_contact . '</strong></div>
                                                </div>';
                                        }
                                        ?>
                                        <div>
                                            <?php

                                            if (isset($cnc_manager) && !empty($cnc_manager)) {
                                                echo '<div>CNC Manager:</div>
                                                <div><strong> ' . $cnc_manager . '</strong></div>';
                                            } else {
                                                echo '<div>Warehouseman:</div>
                                                <div><strong> ' . $warehouseman . '</strong></div>';
                                            }

                                            ?>
                                        </div>
                                        <div>
                                            <?php

                                            if (isset($cnc_contact) && !empty($cnc_contact)) {
                                                echo '<div>CNC Contact: </div>
                                                <div><strong>' . $cnc_contact . '</strong></div>';
                                            } else {
                                                echo '<div>Warehouseman Contact: </div>
                                                <div><strong>' . $whsman_contact . '</strong></div>';
                                            }

                                            ?>
                                        </div>
                                        <div>
                                            <div>Lot Area:</div>
                                            <div><strong><?php echo $lot ?> sqms.</strong></div>
                                        </div>
                                        <div>
                                            <div>Frontage:</div>
                                            <div><strong><?php echo $frontage ?> sqms.</strong></div>
                                        </div>
                                        <div>
                                            <div>Province:</div>
                                            <div><strong><?php echo $prov ?></strong></div>
                                        </div>
                                        <div>
                                            <div>Barangay:</div>
                                            <div><strong><?php echo $brgy ?></strong></div>
                                        </div>
                                        <div>
                                            <div>Municipality:</div>
                                            <div><strong><?php echo $mncplty ?></strong></div>
                                        </div>
                                        <div>
                                            <div>Street:</div>
                                            <div><strong><?php echo $st ?></strong></div>
                                        </div>
                                        <div>
                                            <div>Zip Code:</div>
                                            <div><strong><?php echo $zip_code ?></strong></div>
                                        </div>
                                    </div>
                                    <div class="col d-flex flex-column gap-2">
                                        <div>
                                            <div>Area/Region:</div>
                                            <div><strong><?php echo $area ?></strong></div>
                                        </div>
                                        <div>
                                            <div>Company:</div>
                                            <div><strong><?php echo $company ?></strong></div>
                                        </div>

                                        <?php

                                        if ($branch_status != "Warehouse" || ($branch_status == "Transfer" && !in_array($branch, $warehouses))) {
                                            echo '<div>
                                            <div class="d-flex justify-content-start gap-5">
                                                <div>
                                                    <div>Banks:</div>
                                                <div>';

                                            if (!empty($bank)) {
                                                $bank = explode(",", $bank);
                                                foreach ($bank as $bnk) {
                                                    echo '<strong>' . $bnk . '</strong><br>';
                                                }
                                            } else {
                                                echo '<strong>N/A</strong>';
                                            }
                                            echo '</div>
                                                </div>
                                                <div>
                                                    <div>Distance: </div>';

                                            if (!empty($distance)) {
                                                $distance = explode(",", $distance);
                                                foreach ($distance as $dist) {
                                                    echo '<strong>' . $dist . ' sqm.</strong><br>';
                                                }
                                            }

                                            echo '</div>
                                            </div>
                                        </div>';
                                        }
                                        ?>
                                        <div>
                                            <div>Telco:</div>
                                            <div>
                                                <?php

                                                if (!empty($telcom)) {
                                                    $telcom = explode(", ", $telcom);
                                                    foreach ($telcom as $tl) {
                                                        echo '<strong>' . $tl . '</strong>';
                                                    }
                                                } else {
                                                    echo '<strong>N/A</strong>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div>
                                            <div>Proprietorship:</div>
                                            <div><strong><?php echo $ownership ?></strong></div>
                                        </div>
                                        <?php

                                        if (isset($population) && !empty($population)) {
                                            echo '<div>
                                            <div>Population:</div>
                                            <div><strong>' . $population . '</strong></div>
                                                </div>
                                                <div>
                                                    <div>Households:</div>
                                                    <div><strong>' . $household . '</strong></div>
                                                </div>
                                                <div>
                                                    <div>Livelihood:</div>
                                                    <div><strong>' . $livelihood . '</strong></div>
                                                </div>';
                                        }

                                        ?>
                                        <div>
                                            <div>Bldg. Name:</div>
                                            <div><strong><?php echo $bldg ?></strong></div>
                                        </div>
                                        <div>
                                            <div>Remarks:</div>
                                            <div><strong><?php echo $remarks ?></strong></div>
                                        </div>
                                        <div>
                                            <div>Location Photos</div>
                                            <div>
                                                <div>Google Map: <a href="<?php echo $mapView; ?>" target="_blank"><?php echo basename($mapView); ?></a></div>
                                                <div>Front: <a href="<?php echo $frontView; ?>" target="_blank"><?php echo basename($frontView); ?></a></div>
                                                <div>Right: <a href="<?php echo $rightView; ?>" target="_blank"><?php echo basename($rightView); ?></a></div>
                                                <div>Rear: <a href="<?php echo $rearView; ?>" target="_blank"><?php echo basename($rearView); ?></a></div>
                                                <div>Left: <a href="<?php echo $leftView; ?>" target="_blank"><?php echo basename($leftView); ?></a></div>

                                                <?php
                                                for ($i = 0; $i < count($dissect); $i++) {
                                                    echo '<div>Landmark ' . ($i + 1) . ': <a href="../' . $dissect[$i] . '" target="_blank">' . basename($dissect[$i]) . '</a></div>';
                                                }
                                                ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END -->
                    <div class="bg-light d-block rounded-2 shadow-sm col overall-progress" style="height: auto; max-height: 100vh">
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h1 class="fw-bold text-secondary-emphasis">Tasks</h1>
                                <i class="bi bi-question-circle-fill fs-4" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#legend"></i>
                            </div>
                            <hr>
                            <div class="d-flex flex-column">
                                <div class="list-group gap-1">
                                    <?php
                                    try {

                                        $totalAdjustedDays = 0;

                                        $updatedTasksContainer = [];

                                        if ($branch_status == 'Transfer' || $branch_status == 'transfer') {
                                            $queryStat = $conn->prepare("SELECT isWarehouse FROM branches WHERE branch = :branch");
                                            $queryStat->bindParam(":branch", $branch);
                                            $queryStat->execute();

                                            $queryStatus = $queryStat->fetchColumn();

                                            if ($queryStatus == 1) {
                                                $branch_status = 'Transfer Warehouse';
                                            } else {
                                                $branch_status = 'Transfer Branch';
                                            }
                                        }

                                        $sql = "SELECT id, task_id, user_id, supervisor, tasks, duration, prqDept, prq, status, task_status, remarks, created, modified 
                                        FROM branch_tasks WHERE user_id = :user_id AND branch = :branch AND branch_category = :branch_category";

                                        $params = [
                                            ':user_id' => $user_id,
                                            ':branch' => $branch,
                                            ':branch_category' => $branch_status
                                        ];

                                        if (!empty($updatedTasksContainer)) {
                                            $inClause = [];
                                            foreach ($updatedTasksContainer as $index => $taskId) {
                                                $paramKey = ":exclude_id_$index";
                                                $inClause[] = $paramKey;
                                                $params[$paramKey] = $taskId;
                                            }
                                            $notInString = implode(',', $inClause);
                                            $sql .= " AND id NOT IN ($notInString)";
                                        }

                                        $updatedBranchTask = $conn->prepare($sql);

                                        foreach ($params as $key => $val) {
                                            $updatedBranchTask->bindValue($key, $val, PDO::PARAM_INT);
                                        }

                                        $updatedBranchTask->execute();
                                        $fetchUpdatedBranchTask = $updatedBranchTask->fetchAll(PDO::FETCH_OBJ);

                                        $counter = 1;

                                        if ($fetchUpdatedBranchTask) {
                                            foreach ($fetchUpdatedBranchTask as $branchTask) {

                                                $task__id = $branchTask->id;
                                                $task_id_ = $branchTask->task_id;
                                                $task__user_id = $branchTask->user_id;
                                                $task__supervisor = $branchTask->supervisor;
                                                $tasks = $branchTask->tasks;
                                                $task_duration = $branchTask->duration;
                                                $task__prqDept = $branchTask->prqDept;
                                                $task__prq = $branchTask->prq;
                                                $task__status = (int)$branchTask->status;
                                                $task__task_status = $branchTask->task_status;
                                                $remarks = $branchTask->remarks;
                                                $task__created = $branchTask->created;
                                                $task__modified = $branchTask->modified;

                                                $updatedTasksContainer[] = $task_id_;

                                                $target_task = 100 - $task__status;

                                                $timezone = new DateTimeZone('Asia/Manila');

                                                try {
                                                    $startingDate_ = '';
                                                    if (!empty($task__prqDept)) {
                                                        $prqArray__ = explode(",", $task__prq);
                                                        $prqDeptArray_ = explode(",", $task__prqDept);

                                                        $totalPrq_ = count($prqArray__);
                                                        $totalDept_  = count($prqDeptArray_);
                                                        $groupSize_ = ceil($totalPrq_ / $totalDept_);
                                                    }

                                                    if (!empty($task__prqDept) && !empty($task__prq)) {
                                                        // $taskIds = array_filter(array_map('trim', explode(',', $task__prq)), fn($v) => $v !== '' && $v !== 'null');
                                                        // $deptIds = array_filter(array_map('trim', explode(',', $task__prqDept)), fn($v) => $v !== '' && $v !== 'null');

                                                        // $taskIds = array_map('intval', $taskIds);
                                                        // $deptIds = array_map('intval', $deptIds);

                                                        // if (!empty($taskIds) && !empty($deptIds)) {
                                                        //     $task_placeholders = implode(',', array_fill(0, count($taskIds), '?'));
                                                        //     $user_placeholders = implode(',', array_fill(0, count($deptIds), '?'));

                                                        //     $query = "SELECT user_id, task_id, modified
                                                        //     FROM startingDates
                                                        //     WHERE user_id IN ($user_placeholders)
                                                        //     AND task_id IN ($task_placeholders)
                                                        //     AND branch = ?";

                                                        //     $stmt = $conn->prepare($query);

                                                        //     $params = array_merge($deptIds, $taskIds, [$branch]);
                                                        //     $stmt->execute($params);

                                                        //     $results = $stmt->fetchAll(PDO::FETCH_OBJ);

                                                        //     if ($results && count($results) > 0) {
                                                        //         $latest = array_reduce($results, function ($a, $b) {
                                                        //             if (!$a) return $b;
                                                        //             if (!$b) return $a;
                                                        //             return (strtotime($a->modified ?? '1970-01-01') > strtotime($b->modified ?? '1970-01-01')) ? $a : $b;
                                                        //         });
                                                        //     } else {
                                                        //         $latestModified = null;
                                                        //     }
                                                        // }

                                                        $allExists__ = true;
                                                        $maxDate__ = null;

                                                        foreach ($prqArray__ as $index_ => $prq__) {

                                                            $latest__ = null;

                                                            $deptIndex_ = floor($index_ / $groupSize_);
                                                            if ($deptIndex_ >= $totalDept_) {
                                                                $deptIndex_ = $totalDept_ - 1;
                                                            }
                                                            $deptUserId_ = trim($prqDeptArray_[$deptIndex_]);


                                                            $query_ = "SELECT MAX(modified) AS modified FROM branch_tasks WHERE user_id = ? AND task_id = ? AND branch = ? AND status = 100";
                                                            $stmt_ = $conn->prepare($query_);

                                                            $params_ = array_merge([$deptUserId_, $prq__, $branch]);
                                                            $stmt_->execute($params_);

                                                            $result_ = $stmt_->fetch(PDO::FETCH_OBJ);

                                                            if ($result_->modified === null) {
                                                                $allExists__ = false;
                                                                break;
                                                            }

                                                            $latest__ = $result_->modified;

                                                            if ($maxDate__ === null || strtotime($latest__) > strtotime($maxDate__)) {
                                                                $maxDate__ = $latest__;
                                                            }
                                                        }
                                                        if ($allExists__) {
                                                            $maxDate__ = null;
                                                        }
                                                    }
                                                } catch (PDOException $e) {
                                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                }

                                                // if (!empty($latest) && isset($latest->modified)) {
                                                //     $startingDate_ = date('F d, Y H:i:s', strtotime($latest->modified));
                                                // }

                                                if (!empty($maxDate__) && isset($maxDate__)) {
                                                    $startingDate_ = date('F d, Y H:i:s', strtotime($maxDate__));
                                                }

                                                $defaultDateObj = new DateTime($defaultDate, $timezone);
                                                $taskCreatedObj = new DateTime($task__created, $timezone);
                                                $taskModifiedObj = new DateTime($task__modified, $timezone);
                                                $startingDateObj = !empty($startingDate_) ? new DateTime($startingDate_, $timezone) : null;

                                                // if ($defaultDate == $dateCreated) {
                                                //     $createdDate__ = $taskCreatedObj;
                                                // } else {
                                                if ($startingDateObj) {
                                                    $createdDate__ = $startingDateObj;
                                                } else {
                                                    if ($task__prq !== null) {
                                                        if ($started === 1) {
                                                            $createdDate__ = $taskCreatedObj;
                                                        }
                                                    } else {
                                                        $createdDate__ = $taskCreatedObj;
                                                    }
                                                }
                                                // }

                                                if ($startingDateObj instanceof DateTime) {
                                                    $latestDate = max($defaultDateObj, $taskCreatedObj, $taskModifiedObj, $startingDateObj);
                                                } else {
                                                    $latestDate = max($defaultDateObj, $taskCreatedObj);
                                                }

                                                $createdDate__ = $latestDate;

                                                $latestTimestamp = '';
                                                if (!empty($task__prqDept)) {
                                                    $task_ids = explode(",", $task__prq);
                                                    $placeholders = implode(",", array_map(function ($i) {
                                                        return ":task_id" . $i;
                                                    }, range(1, count($task_ids))));
                                                    $query = "SELECT task_id, status, modified
                                                    FROM branch_tasks
                                                    WHERE task_id IN ($placeholders)
                                                    AND branch = :branch";
                                                    $refTime = $conn->prepare($query);
                                                    foreach ($task_ids as $index => $task_id) {
                                                        $refTime->bindValue(":task_id" . ($index + 1), $task_id, PDO::PARAM_INT);
                                                    }
                                                    $refTime->bindValue(":branch", $branch, PDO::PARAM_STR);
                                                    $refTime->execute();
                                                    $getRefTime = $refTime->fetchAll(PDO::FETCH_OBJ);
                                                    if ($getRefTime) {
                                                        $allStatusesAre100 = true;
                                                        $timestamps = [];

                                                        foreach ($getRefTime as $latest) {
                                                            if ((int)$latest->status !== 100) {
                                                                $allStatusesAre100 = false;
                                                                break;
                                                            }
                                                            $timestamps[] = strtotime($latest->modified);
                                                        }

                                                        if ($allStatusesAre100) {
                                                            $latestTimestamp = max($timestamps);

                                                            $dateTime = new DateTime();
                                                            $dateTime->setTimestamp($latestTimestamp);

                                                            $microseconds = sprintf('%03d', (int)($latestTimestamp * 1000) % 1000);

                                                            $latestTimestamp = $dateTime->format('Y-m-d H:i:s') . '.' . $microseconds;
                                                        }
                                                    }
                                                }

                                                $today__ = new DateTime('now', $timezone);

                                                if (!empty($latestTimestamp)) {
                                                    $timeAgoRef = max($createdDate__, $latestTimestamp, $taskModifiedObj);
                                                    // $timeAgoRef = max($createdDate__, $latestTimestamp);
                                                    $createdDate__ = DateTime::createFromFormat('Y-m-d H:i:s', substr($latestTimestamp, 0, 19));
                                                    // COMPARE THE LATEST TIMESTAMP AND THE LATEST MODIFIED
                                                    // $timeAgoRef = max($createdDate__, $latestTimestamp, $taskModifiedObj);
                                                } else {
                                                    $timeAgoRef = new DateTime($task__modified, $timezone);
                                                }

                                                $current__date = new DateTime('now', $timezone);
                                                $date_interval = $current__date->diff($timeAgoRef);

                                                if ($date_interval->d == 0) {
                                                    if ($date_interval->h >= 1) {
                                                        $timeAgo = $date_interval->h . ' hour' . ($date_interval->h > 1 ? 's' : '') . ' ago';
                                                    } elseif ($date_interval->i >= 1) {
                                                        $timeAgo = $date_interval->i . ' minute' . ($date_interval->i > 1 ? 's' : '') . ' ago';
                                                    } else {
                                                        $timeAgo = 'Just now';
                                                    }
                                                } elseif (
                                                    $date_interval->d >= 1 && $date_interval->d < 7
                                                ) {
                                                    $timeAgo = $date_interval->d . ' day' . ($date_interval->d > 1 ? 's' : '') . ' ago';
                                                } elseif (
                                                    $date_interval->d >= 7 && $date_interval->d < 30
                                                ) {
                                                    $weeks = floor($date_interval->d / 7);
                                                    $timeAgo = $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
                                                } elseif ($date_interval->m >= 1) {
                                                    $timeAgo = $date_interval->m . ' month' . ($date_interval->m > 1 ? 's' : '') . ' ago';
                                                } else {
                                                    $timeAgo = $date_interval->y . ' year' . ($date_interval->y > 1 ? 's' : '') . ' ago';
                                                }

                                                if ($task__status == 100) {
                                                    $updateTaskContentBackground = "bg-success-subtle";
                                                } else {
                                                    $updateTaskContentBackground = "bg-light";
                                                }

                                                $daysPassed__ = $createdDate__->diff($today__)->days;
                                                $expectedStatus__ = 0;

                                                $createdDate__ = clone $createdDate__;
                                                $diffTime__ = $today__->getTimestamp() - $createdDate__->getTimestamp();
                                                $totalDays__ = floor($diffTime__ / (60 * 60 * 24));
                                                $daysPassed__ = 0;

                                                for ($j = 0; $j <= $totalDays__; $j++) {
                                                    $checkDate__ = clone $createdDate__;
                                                    $checkDate__->modify("+$j days");

                                                    if ($checkDate__->format('N') != 7) {
                                                        $daysPassed__++;
                                                    }
                                                }

                                                $daysPassed__ = max(0, $daysPassed__ - 1);
                                                $expectedStatus__ = 0;

                                                if ($task_duration > 0) {
                                                    $expectedStatus__ = ($daysPassed__ / $task_duration) * 100;

                                                    if ($expectedStatus__ > 100) {
                                                        $expectedStatus__ = 100;
                                                    }
                                                    $expectedStatus__ = (int)$expectedStatus__;
                                                }

                                                $created__ = date('Y-m-d', strtotime($created));
                                                $currentDate__ = date("Y-m-d");

                                                $taskInfo = '';

                                                if ($task__prqDept && $task__status === 0) {
                                                    // $expectedStatus__ = 0;
                                                    $taskInfo = '<span class="text-warning">Waiting</span>';
                                                } elseif ($created__ == $currentDate__ && ($task__status == 0 && $task__status < 100)) {
                                                    $taskInfo = '<span class="text-primary">New</span>';
                                                } elseif ($task__status < $expectedStatus__ || (($expectedStatus__ !== 0 && $task__status < 100) && !$task__status)) {
                                                    $taskInfo = '<span class="text-danger">Delay</span>';
                                                } elseif ($task__status == 100) {
                                                    $taskInfo = '<span class="text-success">Done</span>';
                                                } elseif ($task__status == $expectedStatus__ && $expectedStatus__ != 0) {
                                                    $taskInfo = '<span class="text-primary">On track</span>';
                                                } else {
                                                    $taskInfo = '<span class="text-success">Advanced</span>';
                                                }

                                                $remaining__width = 100 - $task__status;
                                                if ($task__status < $expectedStatus__) {
                                                    $remaining__width = 100 - ($expectedStatus__ + $task__status);
                                                }
                                                if ($remaining__width <= 0) {
                                                    $remaining__width = 100 - $task__status;
                                                }
                                                $remaining__width = max(0, $remaining__width);

                                                $actual__progress = 0;
                                                $expected__bg = 0;
                                                $expected__Progress = 0;

                                                $progress__bar__color = 'bg-primary';
                                                $expected__bg = 'bg-danger';

                                                if ($task__status > $expectedStatus__) {
                                                    $actual__progress = $task__status;
                                                    $remaining__width = 100 - $actual__progress;
                                                } elseif ($task__status === 100) {
                                                    $expected__Progress = 0;
                                                } elseif ($task__status == $expectedStatus__) {
                                                    $actual__progress = $task__status;
                                                } elseif ($task__status < $expectedStatus__) {
                                                    $actual__progress = $task__status;
                                                    $expected__Progress = $expectedStatus__ - $actual__progress;

                                                    if ($expected__Progress > 0) {
                                                        $expectedStatus__ = $expectedStatus__ - $task__status;
                                                        $remaining__width = 100 - $expectedStatus__;
                                                    } else {
                                                        $remaining__width = 100 - $actual__progress;
                                                    }
                                                } else {
                                                    $actual__progress = $task__status;
                                                }

                                                if (!empty($task__prqDept)) {
                                                    $prqArray__ = explode(",", $task__prq);
                                                    $prqDeptArray_ = explode(",", $task__prqDept);

                                                    $totalPrq_ = count($prqArray__);
                                                    $totalDept_  = count($prqDeptArray_);
                                                    $groupSize_ = ceil($totalPrq_ / $totalDept_);

                                                    // $allComplete = true;
                                                    $allComplete_ = false;
                                                    $anyDelayed_ = false;

                                                    foreach ($prqArray__ as $index => $prq_) {

                                                        $deptIndex_ = floor($index / $groupSize_);
                                                        if ($deptIndex_ >= $totalDept_) {
                                                            $deptIndex_ = $totalDept_ - 1;
                                                        }
                                                        $deptUserId_ = trim($prqDeptArray_[$deptIndex_]);

                                                        $checkPrqStatus_ = $conn->prepare("SELECT id, task_id, status, modified FROM branch_tasks WHERE task_id = :task_id AND user_id = :user_id AND branch = :branch");
                                                        $checkPrqStatus_->bindParam(":task_id", $prq_);
                                                        $checkPrqStatus_->bindParam(":user_id", $deptUserId_);
                                                        $checkPrqStatus_->bindParam(":branch", $branch);
                                                        $checkPrqStatus_->execute();
                                                        $getExistingPrq_ = $checkPrqStatus_->fetch(PDO::FETCH_OBJ);

                                                        $newDaysPassed_ = 0;
                                                        // $expectedStatus__ = 0;
                                                        $prq_Status_ = 0;

                                                        if ($getExistingPrq_) {

                                                            $prq_Status_ = (int)$getExistingPrq_->status;
                                                            $prq_modified_ = new DateTime($getExistingPrq_->modified, $timezone);
                                                            if ($task__modified > $getExistingPrq_->modified) {
                                                                $prq_modified_ = new DateTime($task__modified, $timezone);
                                                            }

                                                            $newDaysPassed_ = $prq_modified_->diff($today__)->days;

                                                            if ($prq_Status_ !== 100) {
                                                                $expectedStatus__ = floor(min(($newDaysPassed_ / $task_duration) * 100, 100));
                                                                if ($prq_Status_ < $expectedStatus__) {
                                                                    $anyDelayed_ = true;
                                                                }
                                                                $allComplete_ = false;
                                                            } else if ($prq_Status_ === 100) {
                                                                $allComplete_ = true;
                                                            }
                                                        }
                                                    }

                                                    if ($task__status < $expectedStatus__) {
                                                        $anyDelayed_ = true;
                                                    }

                                                    if ($allComplete_) {
                                                        if ($anyDelayed_) {
                                                            // $remaining__width = 100 - ($actual__progress + $expectedStatus__);
                                                            $remaining__width = 100 - $expectedStatus__;
                                                            $taskInfo = '<span class="text-danger">Delay</span>';
                                                        } else if ($task__status === 100) {
                                                            $taskInfo = '<span class="text-success">Done</span>';
                                                        } else if ($task__status > $expectedStatus__ && $allComplete_) {
                                                            $remaining__width = $remaining__width - $task__status;
                                                            $taskInfo = '<span class="text-success">Advanced</span>';
                                                        } else if ($allComplete_ && $task__status === $expectedStatus__ && $expectedStatus__ !== 0) {
                                                            $taskInfo = '<span class="text-primary">On Track</span>';
                                                        } else if (!$anyDelayed_ && $allComplete_) {
                                                            $taskInfo = '<span class="text-primary">New</span>';
                                                        }
                                                    } else {
                                                        if ($anyDelayed_) {
                                                            $remaining__width = 9;
                                                            $taskInfo = '<span class="text-danger">Delay</span>';
                                                        } else {
                                                            $taskInfo = '<span class="text-warning">Waiting</span>';
                                                            $remaining__width = 100;
                                                        }
                                                    }
                                                }

                                                $percentage = 0;
                                                if ($expected__Progress > $task__status) {
                                                    $percentage = (($expected__Progress - $task__status) / 100);
                                                    if ($task__status === 100) {
                                                        $percentage = 0;
                                                    }
                                                }
                                                $adjustedDate = $task_duration * $percentage;
                                                $totalAdjustedDays += ceil($adjustedDate);
                                    ?>
                                                <a class="list-group-item list-group-item-action shadow-sm mt-1 <?php echo $updateTaskContentBackground ?>">
                                                    <div class="d-flex flex-column flex-md-row w-100 justify-content-between gap-md-5">
                                                        <h5 class="mb-1 text-primary icon-link icon-link-hover text-decoration-underline" data-bs-toggle="modal" data-bs-target="#task__<?php echo $task__id ?>" style="cursor:pointer; <?php echo strlen($tasks) > 50 ? 'font-size: 1.1rem' : '' ?>"><?php echo $counter . '. ' ?><?php echo $tasks ?><i class="bi bi-arrow-right-short mb-1"></i></h5>
                                                        <small class="mt-2 mt-md-0 text-md-start">Modified: <?php echo $timeAgo ?></small>
                                                    </div>
                                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start mt-2">
                                                        <p class="mt-2 mt-md-0 col-9"><span>Remarks: </span><?php echo $remarks ? $remarks : 'No Remarks.' ?></p>
                                                        <p class="col-auto"><small class="fw-semibold task-status"><span>Status: </span><?php echo $taskInfo ?></small></p>
                                                    </div>
                                                    <?php

                                                    if ($task__status == 100) {
                                                        if (!empty($task__prqDept)) {
                                                            if ($allComplete_) {
                                                                echo '<h4 class="text-success fw-bold text-uppercase">Completed</h4>';
                                                            } else {
                                                                echo '<h4 class="text-success fw-bold text-uppercase">Completed</h4>';
                                                            }
                                                        } else {
                                                            echo '<h4 class="text-success fw-bold text-uppercase">Completed</h4>';
                                                        }
                                                    } else {
                                                    ?>
                                                        <div class="progress mb-1" role="progressbar" aria-label="Animated striped example" aria-valuenow="<?php echo $task__status ?>" aria-valuemin="0" aria-valuemax="100">
                                                            <?php
                                                            if ($expectedStatus__ < $task__status) : ?>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $progress__bar__color ?>" style="width: <?php echo $actual__progress ?>%" aria-valuenow="<?php echo $actual__progress ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($actual__progress > 10 ? "Progress " : "") . $task__status ?>%</div>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: <?php echo $remaining__width ?>%" aria-valuenow="<?php echo $remaining__width ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($remaining__width > 10 ? "Remaining " : "") . $remaining__width ?>%</div>
                                                            <?php
                                                            elseif ($task__status < $expectedStatus__) :
                                                                $expectedStatus__ = $expectedStatus__ - $actual__progress;
                                                            ?>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $progress__bar__color ?>" style="width: <?php echo $actual__progress ?>%" aria-valuenow="<?php echo $actual__progress ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($actual__progress > 10 ? "Progress " : "") . $task__status ?>%</div>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $expected__bg ?>" style="width: <?php echo $expectedStatus__ ?>%" aria-valuenow="<?php echo $expectedStatus__ ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($expectedStatus__ > 10 ? "Required " : "") . $expectedStatus__ ?>%</div>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: <?php echo $remaining__width ?>%" aria-valuenow="<?php echo $remaining__width ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($remaining__width > 10 ? "Remaining " : "") . $remaining__width ?>%</div>
                                                            <?php else: ?>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $progress__bar__color ?>" style="width: <?php echo $actual__progress ?>%" aria-valuenow="<?php echo $actual__progress ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($actual__progress > 10 ? "Progress " : "") . $task__status ?>%</div>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: <?php echo $remaining__width ?>%" aria-valuenow="<?php echo $remaining__width ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($remaining__width > 10 ? "Remaining " : "") . $remaining__width ?>%</div>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php
                                                    }
                                                    ?>
                                                </a>
                                            <?php
                                                $counter++;
                                            }
                                        }

                                        // NON UPDATED TASK
                                        $placeholders = implode(',', array_fill(0, count($updatedTasksContainer), '?'));
                                        $sql = "SELECT id, user_id, supervisor, tasks, duration, prqDept, prq, status, description, created, modified FROM tasks";

                                        $params = [];

                                        if (!empty($updatedTasksContainer)) {
                                            $placeholders = [];
                                            foreach ($updatedTasksContainer as $index => $taskId) {
                                                $placeholders[] = ":id_$index";
                                                $params[":id_$index"] = $taskId;
                                            }
                                            $placeholdersString = implode(',', $placeholders);
                                            $sql .= " WHERE id NOT IN ($placeholdersString) AND user_id = :user_id AND branch_category = :branch_category";
                                            $params[':user_id'] = $user_id;
                                            $params[':branch_category'] = $branch_status;
                                        } else {
                                            $sql .= " WHERE user_id = :user_id AND branch_category = :branch_category";
                                            $params[':user_id'] = $user_id;
                                            $params[':branch_category'] = $branch_status;
                                        }

                                        $stmt = $conn->prepare($sql);

                                        foreach ($params as $param => $value) {
                                            $stmt->bindValue($param, $value, PDO::PARAM_INT);
                                        }

                                        $stmt->execute();
                                        $fetchTasks = $stmt->fetchAll(PDO::FETCH_OBJ);

                                        if ($fetchTasks) {
                                            foreach ($fetchTasks as $tasks) {

                                                $id = $tasks->id;
                                                $supervisor = $tasks->supervisor;
                                                $task = $tasks->tasks;
                                                $duration = $tasks->duration;
                                                $prerequisite_dept = $tasks->prqDept;
                                                $prq =  $tasks->prq ?? null;
                                                $status = (int)$tasks->status;
                                                $desc = $tasks->description;
                                                $created = $tasks->created;
                                                $modified = $tasks->modified;

                                                $nonUpdatedTasks[] = $id;

                                                $target = 100 - $status;
                                                $timezone = new DateTimeZone('Asia/Manila');

                                                $startingDate = '';
                                                if (!empty($prerequisite_dept)) {
                                                    $prqArray = explode(",", $prq);
                                                    $prqDeptArrays = explode(",", $prerequisite_dept);

                                                    $totalPrq = count($prqArray);
                                                    $totalDept = count($prqDeptArrays);
                                                    $groupSize = ceil($totalPrq / $totalDept);
                                                }

                                                if (!empty($prerequisite_dept) && !empty($prq)) {

                                                    try {

                                                        $allExists = true;
                                                        $maxDate = null;

                                                        foreach ($prqArray as $index => $prq__) {

                                                            $latest = null;

                                                            $deptIndex__ = floor($index / $groupSize);
                                                            if ($deptIndex__ >= $totalDept) {
                                                                $deptIndex__ = $totalDept - 1;
                                                            }
                                                            $deptUserId__ = trim($prqDeptArrays[$deptIndex__]);
                                                            $query = "SELECT  MAX(modified) AS modified
                                                            FROM branch_tasks
                                                            WHERE user_id = ?
                                                            AND task_id = ?
                                                            AND branch = ? AND status = 100";

                                                            $stmt = $conn->prepare($query);

                                                            $params = array_merge([$deptUserId__, $prq__, $branch]);
                                                            $stmt->execute($params);

                                                            $result = $stmt->fetch(PDO::FETCH_OBJ);

                                                            if ($result->modified === null) {
                                                                $allExists = false;
                                                                break;
                                                            }

                                                            $latest = $result->modified;

                                                            if ($maxDate === null || strtotime($latest) > strtotime($maxDate)) {
                                                                $maxDate = $latest;
                                                            }
                                                        }
                                                        if (!$allExists) {
                                                            $maxDate = null;
                                                        }
                                                    } catch (PDOException $e) {
                                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                    }
                                                }

                                                if (!empty($maxDate) && isset($maxDate)) {
                                                    $startingDate = date('F d, Y H:i:s', strtotime($maxDate));
                                                }

                                                if ($startingDate) {
                                                    $createdDate = new DateTime($startingDate, $timezone);
                                                } else {
                                                    if ($prq !== null) {
                                                        if ($started === 1) {
                                                            $createdDate = new DateTime($created, $timezone);
                                                        } else {
                                                            $createdDate = new DateTime($modified, $timezone);
                                                        }
                                                    } else {
                                                        $createdDate = new DateTime($created, $timezone);
                                                    }
                                                }

                                                $defaultFormattedDate = new DateTime($defaultDate, $timezone);

                                                if (($defaultFormattedDate > $createdDate)) {
                                                    $createdDate = new DateTime($defaultDate, $timezone);
                                                    if (!empty($prq)) {
                                                        if (!empty($startingDate)) {
                                                            $createdDate = new DateTime($startingDate, $timezone);
                                                        } else {
                                                            $createdDate = new DateTime($defaultDate, $timezone);
                                                        }
                                                    }
                                                }

                                                // ORIGINAL
                                                $modifiedDT = new DateTime($modified, $timezone);

                                                $maxTimestamp = ($createdDate > $modifiedDT) ? $createdDate : $modifiedDT;
                                                $createdDate = $maxTimestamp;
                                                $currentDate = new DateTime('now', $timezone);

                                                $interval = $currentDate->diff($createdDate);
                                                $seconds = $currentDate->getTimestamp() - $createdDate->getTimestamp();
                                                $days = floor($seconds / 86400);
                                                $hours = floor(($seconds % 86400) / 3600);
                                                $minutes = floor(($seconds % 3600) / 60);

                                                if ($interval->d == 0) {
                                                    if ($interval->h >= 1) {
                                                        $timeAgo = $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
                                                    } elseif ($interval->i >= 1) {
                                                        $timeAgo = $interval->i . ' minute' . ($interval->i > 1 ? 's' : '') . ' ago';
                                                    } else {
                                                        $timeAgo = 'Just now';
                                                    }
                                                } elseif ($seconds >= 86400 && $seconds < 604800) {
                                                    // If less than 48 hours → still "1 day ago"
                                                    if ($seconds < 172800) {
                                                        $timeAgo = '1 day ago';
                                                    } else {
                                                        $days = floor($seconds / 86400);
                                                        $timeAgo = $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
                                                    }
                                                } elseif ($interval->d >= 7 && $interval->d < 30) {
                                                    $weeks = floor($interval->d / 7);
                                                    $timeAgo = $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
                                                } elseif ($interval->m >= 1) {
                                                    $timeAgo = $interval->m . ' month' . ($interval->m > 1 ? 's' : '') . ' ago';
                                                } else {
                                                    $timeAgo = $interval->y . ' year' . ($interval->y > 1 ? 's' : '') . ' ago';
                                                }

                                                if ($status == 100) {
                                                    $taskContentBackground = "bg-success-subtle";
                                                } else {
                                                    $taskContentBackground = "bg-light";
                                                }

                                                $today = new DateTime('now', $timezone);
                                                $diffTime = $today->getTimestamp() - $createdDate->getTimestamp();
                                                $totalDays = floor($diffTime / (60 * 60 * 24));
                                                $daysPassed = 0;

                                                for ($i = 0; $i <= $totalDays; $i++) {
                                                    $checkDate = clone $createdDate;
                                                    $checkDate->modify("+$i day");

                                                    if ($checkDate->format('N') != 7) {
                                                        $daysPassed++;
                                                    }
                                                }

                                                // Same adjustment as JS: Math.max(0, daysPassed - 1)
                                                $daysPassed = max(0, $daysPassed - 1);
                                                // $daysPassed = max(0, $daysPassed);

                                                $expectedStatus = 0;

                                                if ($duration > 0) {
                                                    $expectedStatus = ($daysPassed / $duration) * 100;

                                                    if ($expectedStatus > 100) {
                                                        $expectedStatus = 100;
                                                    }

                                                    $expectedStatus = floor($expectedStatus);
                                                }

                                                $created_Date = date('Y-m-d', strtotime($modified));
                                                $currentDate = date('Y-m-d');
                                                $taskStatus = '';

                                                if ($prerequisite_dept && $status === 0) {
                                                    // $expectedStatus = 0;
                                                    $taskStatus = '<span class="text-warning">Waiting</span>';
                                                    // } elseif ($created_Date == $currentDate && ($status == 0 && $status < 100)) {
                                                } elseif ($expectedStatus == 0 && ($status == 0 && $status < 100)) {
                                                    $taskStatus = '<span class="text-primary">New</span>';
                                                } elseif ($status < $expectedStatus || ($expectedStatus !== 0 && $status < 100)) {
                                                    // } elseif ($status < $expectedStatus) {
                                                    $taskStatus = '<span class="text-danger">Delay</span>';
                                                } elseif ($status == 100) {
                                                    $taskStatus = '<span class="text-success">Done</span>';
                                                } else {
                                                    $taskStatus = '<span class="text-success">Advanced</span>';
                                                }

                                                $remainingWidth = 100 - $status;
                                                if ($status < $expectedStatus) {
                                                    $remainingWidth = 100 - ($expectedStatus + $status);
                                                }
                                                $remainingWidth = max(0, $remainingWidth);

                                                $actualProgress = 0;
                                                $expectedBg = 0;
                                                $expectedProgress = 0;

                                                if ($status > $expectedStatus) {
                                                    $actualProgress = $status - $expectedStatus;
                                                    $expectedBg = 'bg-success';
                                                    $progressBarColor = 'bg-primary';
                                                } elseif ($status == $expectedStatus) {
                                                    $actualProgress = $status;
                                                    $expectedBg = 'bg-primary';
                                                    $progressBarColor = 'bg-primary';
                                                } elseif ($status < $expectedStatus) {
                                                    $actualProgress = $status;
                                                    $expectedProgress = $expectedStatus - $status;
                                                    $expectedBg = 'bg-danger';
                                                    $progressBarColor = 'bg-warning';
                                                    $remainingWidth = 100 - ($status + $expectedProgress);
                                                } else {
                                                    $actualProgress = $status;
                                                    $expectedBg = 'bg-danger';
                                                    $progressBarColor = 'bg-warning';
                                                }

                                                if (!empty($prerequisite_dept)) {
                                                    $allComplete = true;
                                                    $anyDelayed = false;
                                                    $remainingWidth = 100;
                                                    $taskStatus = '<span class="text-primary">New</span>';

                                                    foreach ($prqArray as $index => $prq_) {
                                                        $deptIndex = floor($index / $groupSize);
                                                        if ($deptIndex >= $totalDept) {
                                                            $deptIndex = $totalDept - 1;
                                                        }
                                                        $deptUserId = trim($prqDeptArrays[$deptIndex]);

                                                        $checkExistingPrq = $conn->prepare("SELECT id, task_id, status, modified FROM branch_tasks WHERE task_id = :task_id AND user_id = :user_id AND branch = :branch");
                                                        $checkExistingPrq->bindParam(":task_id", $prq_);
                                                        $checkExistingPrq->bindParam(":user_id", $deptUserId);
                                                        $checkExistingPrq->bindParam(":branch", $branch);
                                                        $checkExistingPrq->execute();
                                                        $getExistingPrq = $checkExistingPrq->fetch(PDO::FETCH_OBJ);

                                                        $newDaysPassed = 0;
                                                        $expectedStatus = 0;
                                                        $prq_Status = 0;

                                                        if ($getExistingPrq) {

                                                            $prq_Status = (int)$getExistingPrq->status;
                                                            $prq_modified = new DateTime($getExistingPrq->modified, $timezone);
                                                            if ($modified > $getExistingPrq->modified) {
                                                                $prq_modified = new DateTime($modified, $timezone);
                                                            }
                                                            // $diffTime = $prq_modified->getTimestamp() - $today->getTimestamp();
                                                            $diffTime = $today->getTimestamp() - $prq_modified->getTimestamp();
                                                            // $totalDays = floor($diffTime / (1000 * 60 * 60 * 24));
                                                            $totalDays = floor($diffTime / (60 * 60 * 24));

                                                            $daysPassedExcludingSundays = 0;
                                                            for ($i = 0; $i <= $totalDays; $i++) {
                                                                $checkDate = clone $prq_modified;
                                                                $checkDate->modify("+$i day");

                                                                // Skip Sundays (N = 7 is Sunday in PHP)
                                                                if ($checkDate->format('N') != 7) {
                                                                    $daysPassedExcludingSundays++;
                                                                }
                                                            }

                                                            $daysPassedExcludingSundays = max(0, $daysPassedExcludingSundays - 1);

                                                            // $newDaysPassed = $prq_modified->diff($today)->days;
                                                            // $expectedStatus = floor(min(($newDaysPassed / $duration) * 100, 100));
                                                            $expectedStatus = floor(min(($daysPassedExcludingSundays / $duration) * 100, 100));


                                                            // $expectedStatus = 0;

                                                            if ($prq_Status !== 100) {
                                                                $allComplete = false;
                                                            }
                                                            //  else if ($prq_Status === 100) {
                                                            //     $allComplete = true;
                                                            // }

                                                            if ($prq_Status < $expectedStatus) {
                                                                $anyDelayed = true;
                                                            }
                                                        } else {
                                                            $checkPrqStatus = $conn->prepare("SELECT status FROM tasks WHERE id = :id AND user_id = :user_id AND branch_category = :branch_category");
                                                            $checkPrqStatus->bindParam(":id", $prq_);
                                                            $checkPrqStatus->bindParam(":user_id", $deptUserId);
                                                            $checkPrqStatus->bindParam(":branch_category", $branch_status);
                                                            $checkPrqStatus->execute();
                                                            $fetchPrqStatus = $checkPrqStatus->fetch(PDO::FETCH_OBJ);

                                                            if ($fetchPrqStatus) {
                                                                $prq_Status = (int)$fetchPrqStatus->status;
                                                                if ($prq_Status !== 100) {
                                                                    $allComplete = false;
                                                                    break;
                                                                }
                                                            }
                                                        }
                                                    }

                                                    if ($status < $expectedStatus) {
                                                        $anyDelayed = true;
                                                    }

                                                    if ($allComplete) {
                                                        if ($anyDelayed) {
                                                            $remainingWidth = 100 - $expectedStatus;
                                                            $taskStatus = '<span class="text-danger">Delay</span>';
                                                        } else if ($status === 100) {
                                                            $taskStatus = '<span class="text-success">Done</span>';
                                                        } else if (!$anyDelayed && $allComplete) {
                                                            $taskStatus = '<span class="text-primary">New</span>';
                                                        }
                                                    } else {
                                                        if ($anyDelayed) {
                                                            $taskStatus = '<span class="text-danger">Delay</span>';
                                                        } else {
                                                            $taskStatus = '<span class="text-warning">Waiting</span>';
                                                            $remainingWidth = 100;
                                                        }
                                                    }
                                                }

                                                $percentage = 0;
                                                if ($expectedStatus > $status) {
                                                    $percentage = (($expectedStatus - $status) / 100);
                                                }

                                                $adjustedDate = $duration * $percentage;
                                                $totalAdjustedDays += ceil($adjustedDate);

                                            ?>
                                                <a class="list-group-item list-group-item-action mt-1 <?php echo $taskContentBackground ?>">
                                                    <div class="d-flex flex-column flex-md-row w-100 justify-content-md-between gap-md-5">
                                                        <h5 class="mb-1 text-primary icon-link icon-link-hover text-decoration-underline" data-bs-toggle="modal" data-bs-target="#task_<?php echo $id ?>" style="cursor:pointer; <?php echo strlen($task) > 50 ? 'font-size: 1.1rem;' : '' ?>"><?php echo $counter . '. ' ?><?php echo $task ?> <i class="bi bi-arrow-right-short mb-1"></i></h5>
                                                        <small class="mt-2 mt-md-0 text-md-start">Modified: <?php echo $timeAgo ?></small>
                                                    </div>
                                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mt-2">
                                                        <p class="mt-2 mt-md-0 col-9"><span>Remarks: </span><?php echo $desc ? $desc : 'No Remarks.' ?></p>
                                                        <p class="col-auto"><small class="fw-semibold task-status" data-task-id="<?php echo $tasks->id; ?>"><span>Status:</span> <?php echo $taskStatus ?></small></p>
                                                    </div>
                                                    <?php

                                                    if ($status == 100) {
                                                        echo '<h4 class="text-success fw-bold text-uppercase">Completed</h4>';
                                                    } else {
                                                    ?>
                                                        <div class="progress mb-1" role="progressbar" aria-label="Animated striped example" aria-valuenow="<?php echo $status ?>" aria-valuemin="0" aria-valuemax="100">
                                                            <?php
                                                            if ($expectedStatus < $status) :

                                                            ?>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $expectedBg ?>" style="width: <?php echo $expectedStatus ?>%" aria-valuenow="<?php echo $expectedStatus ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($expectedStatus > 10 ? "Required " : "") . $expectedStatus ?>%</div>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $progressBarColor ?>" style="width: <?php echo $actualProgress ?>%" aria-valuenow="<?php echo $actualProgress ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($actualProgress > 10 ? "Progress " : "") . $status ?>%</div>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: <?php echo $remainingWidth ?>%" aria-valuenow="<?php echo $remainingWidth ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($remainingWidth > 10 ? "Remaining " : "") . $remainingWidth ?>%</div>
                                                            <?php
                                                            elseif ($status < $expectedStatus) :

                                                            ?>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $progressBarColor ?>" style="width: <?php echo $actualProgress ?>%" aria-valuenow="<?php echo $actualProgress ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($actualProgress > 10 ? "Progress " : "") . $status ?>%</div>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $expectedBg ?>" style="width: <?php echo $expectedProgress ?>%" aria-valuenow="<?php echo $expectedProgress ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($expectedStatus > 10 ? "Required " : "") . $expectedStatus ?>%</div>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: <?php echo $remainingWidth ?>%" aria-valuenow="<?php echo $remainingWidth ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($remainingWidth > 10 ? "Remaining " : "") . $remainingWidth ?>%</div>
                                                            <?php else: ?>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $progressBarColor ?>" style="width: <?php echo $actualProgress ?>%" aria-valuenow="<?php echo $actualProgress ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($actualProgress > 10 ? "Progress " : "") . $status ?>%</div>
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: <?php echo $remainingWidth ?>%" aria-valuenow="<?php echo $remainingWidth ?>" aria-valuemin="0" aria-valuemax="100"><?php echo ($remainingWidth > 10 ? "Remaining " : "") . $remainingWidth ?>%</div>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php
                                                    }
                                                    ?>
                                                </a>
                                    <?php
                                                $counter++;
                                            }
                                        }

                                        if (empty($fetchUpdatedBranchTask) && empty($fetchTasks)) {

                                            echo '<a class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#task1" style="cursor:pointer">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <h2 class="mb-1 text-secondary">No task for this proposal.</h2>
                                                </div>
                                            </a>';
                                        }
                                    } catch (PDOException $e) {
                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                    }

                                    if ($totalAdjustedDays < 1) {
                                        $totalAdjustedDays = 0;
                                    }

                                    $totalAdjustedDays = ceil($totalAdjustedDays);

                                    $ref = $conn->prepare("SELECT target_date, mnth, yr, refDate 
                                    FROM form WHERE branch = :branch AND branch_status = :branch_status AND started = 1");
                                    $ref->bindParam(":branch", $branch);
                                    $ref->bindParam(":branch_status", $branch_status);
                                    $ref->execute();

                                    $branchRef = $ref->fetchAll(PDO::FETCH_OBJ);

                                    if ($branchRef) {
                                        foreach ($branchRef as $row) {

                                            $oldRefDate = $row->refDate ?? 'NULL';

                                            $targetString = "{$row->target_date} {$row->mnth} {$row->yr}";
                                            $targetDate = strtotime($targetString);

                                            $newRefDate = date('Y-m-d H:i:s', strtotime("+$totalAdjustedDays days", $targetDate));

                                            $oldDate = $oldRefDate !== 'NULL'
                                                ? date('Y-m-d', strtotime($oldRefDate))
                                                : 'NULL';
                                            // $oldDate = date('Y-m-d', strtotime($oldRefDate));
                                            $newDate = date('Y-m-d', strtotime($newRefDate));

                                            if ($oldDate !== $newDate) {
                                                $update = $conn->prepare("UPDATE form 
                                                SET adjustedTarget = :adjusted, refDate = :refDate
                                                WHERE branch = :branch AND branch_status = :branch_status AND started = 1");
                                                $update->bindParam(":adjusted", $totalAdjustedDays);
                                                $update->bindParam(":branch", $branch);
                                                $update->bindParam(":branch_status", $branch_status);
                                                $update->bindParam(":refDate", $newRefDate);
                                                $update->execute();
                                            }
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <?php
        }
    }
    ?>
    <!-- BOOTSTRAP SCRIPT -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- JQUERY -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- ALERT -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <!-- CHECK CONNECTION -->
    <script src="js/checkInternetConnection.js"></script>
    <script src="js/updateTask.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="js/customLogoutDept.js"></script>
</body>

</html>