<?php

include("config.php");

$updateAdminPassKey = bin2hex(random_bytes(128));
$updateAdminPassToken = hash_hmac('sha256', 'For update admin password', $updateAdminPassKey);

$viewerKey = bin2hex(random_bytes(128));
$viewerToken = hash_hmac('sha256', "For new viewer", $viewerKey);

if (!isset($_GET['user_id'])) {
    header("location: config.php?logout=true");
} else {

    $supervisorId = $_GET['user_id'];

    $passedBranch = '';
    $prqId = '';

    if (isset($_GET['branch'])) {
        $passedBranch = $_GET['branch'];

        if (isset($_GET['prqId'])) {
            $prqId = $_GET['prqId'];
        }
    }

    $supervisor = $conn->prepare("SELECT user_id, rm, region, profile, profile FROM [user] WHERE user_id = :user_id");
    $supervisor->bindParam(":user_id", $supervisorId);
    $supervisor->execute();

    $fetchSupervisor = $supervisor->fetchAll(PDO::FETCH_OBJ);

    if ($fetchSupervisor) {
        foreach ($fetchSupervisor as $person) {
            $person_id = $person->user_id;
            $person_name = $person->rm;
            $person_region = $person->region;
            $person_profile = $person->profile;

            if ($person_profile == "" || empty($person_profile)) {
                $pp = "../icons/dummy-profile.jpg";
            } else {
                $pp = "../departments/users/" . $person_id . ' - ' . $person_name . '/profile/' . $person_profile;
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $person_region . ' - ' . $person_name ?></title>
    <link rel="icon" href="icons/logo.jpg" />
    <link rel="stylesheet" href="css/sidebar_style.css" />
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

        .updateTaskForm .form-control {
            border: 0px solid transparent;
            outline: 0.3px solid grey;
            box-shadow: 5px 5px transparent;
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

        .selected-task {
            border-color: #6c757d !important;
            background-color: #e0e1e2 !important;
            box-shadow: none;
        }

        div[id^="taskItem_"] {
            width: 300px;
            height: 200px;
            background-color: lightblue;
            line-height: 200px;
            text-align: center;
            user-select: none;
            border: 1px solid #333;
            margin: 50px;
        }

        /* RIGHT CLICK CONTEXT MENU */
        div[id^="menu_"] {
            display: none;
            position: fixed;
            background-color: #fff;
            border: 1px solid #ccc;
            z-index: 1000;
            padding: 0;
            box-sizing: border-box;
            font-size: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        ul[id^="menu_"] li {
            padding: 4px 8px;
            margin: 0;
            cursor: pointer;
            white-space: nowrap;
        }

        ul[id^="menu_"] li:hover {
            background-color: #eee;
        }
    </style>
</head>

<body class="overall-progress">
    <?php
    include("../layout/legend.php");

    try {
        $updateTask  = $conn->prepare("SELECT id, user_id, tasks, branch_category, description, prq, prqDept, status FROM tasks WHERE removed = 0");
        $updateTask->execute();

        $getTaskModal = $updateTask->fetchAll(PDO::FETCH_OBJ);

        if ($getTaskModal) {
            foreach ($getTaskModal as $taskModal) {
                $task_id = $taskModal->id;
                $userId = $taskModal->user_id;
                $task = $taskModal->tasks;
                $branch_category = $taskModal->branch_category;
                $prqDept = $taskModal->prqDept;
                $prq =  $taskModal->prq;
                $description = $taskModal->description;
                $task_status = $taskModal->status;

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
                <div class="modal p-4 py-md-5 fade" id="task_<?php echo $task_id ?>" role="dialog" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <form method="post" id="updateTask_<?php echo $task_id ?>">
                                <input type="hidden" name="taskId" value="<?php echo $task_id ?>">
                                <input type="hidden" name="taskUserId" value="<?php echo $userId ?>">
                                <input type="hidden" name="branch" class="modal-branch" value="">
                                <input type="hidden" name="branch_status" value="<?php echo $branch_category ?>">
                                <input type="hidden" name="dept" value="<?php echo $person_region ?>">
                                <div class="modal-body text-start mx-auto">
                                    <div class="d-flex justify-align-content-between w-100">
                                        <h5 class="mb-0 fw-bold text-center w-100">Update Task</h5>
                                    </div>
                                    <hr>
                                    <div class="mt-3 p-2">
                                        <h3 class="fw-bold">TASK: <?php echo $task ?></h3>
                                        <p class="text-secondary-emphasis"><span class="fw-bold">Remarks: <?php echo $description ? $description : 'No remarks' ?></span></p>
                                        <div class="mt-3 d-flex flex-column flex-md-row">
                                            <h5 class="fw-semibold">Mark this task as:</h5>
                                            <select name="status" class="form-select col ms-md-3" id="status_<?php echo $task_id . '_' . $userId ?>">
                                                <option value="processing">Processing</option>
                                                <option value="100" <?php echo $task_status == 100 ? 'selected' : '' ?>>Completed</option>
                                            </select>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mt-3" id="progressContainer_<?php echo $task_id . '_' . $userId ?>">
                                            <label for="customRange_<?php echo $task_id ?>" class="form-label">Rate the progress:</label>
                                            <input
                                                type="range"
                                                class="form-range col progress-slider"
                                                value="<?php echo $task_status ?>"
                                                min="0"
                                                max="100"
                                                name="progress"
                                                data-task-id="<?php echo $task_id ?>">
                                            <span id="progressPercentage_<?php echo $task_id . '_' . $userId ?>" class="ms-2 progress-percentage" data-task-id="<?php echo $task_id ?>"><?php echo $task_status ?>%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer flex-nowrap p-0">
                                    <button type="submit" name="updateTask" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold">Save</button>
                                    <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                            <script>
                                document.addEventListener('input', function(e) {
                                    if (e.target.classList.contains('progress-slider')) {
                                        const taskId = e.target.getAttribute('data-task-id').trim();
                                        const modal = e.target.closest('.modal');
                                        const percentageSpan = modal ? modal.querySelector(`.progress-percentage[data-task-id="${taskId}"]`) : null;
                                        if (percentageSpan) {
                                            const value = parseInt(e.target.value);
                                            percentageSpan.textContent = value + '%';

                                            // Update color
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
                                                if (progressContainer) {
                                                    progressContainer.classList.add("d-none");
                                                }
                                            } else {
                                                if (progressContainer) {
                                                    progressContainer.classList.remove("d-none");
                                                }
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

        // UPDATED TASKS
        $taskContainer = $conn->prepare("SELECT id, task_id, user_id, branch, branch_category, supervisor, tasks, prqDept, prq, status, remarks, created FROM branch_tasks WHERE removed = 0 ORDER BY id");
        $taskContainer->execute();

        $fetchTaskLists = $taskContainer->fetchAll(PDO::FETCH_OBJ);

        if ($fetchTaskLists) {
            foreach ($fetchTaskLists as $taskItem) {
                $taskId = $taskItem->id;
                $task__id = $taskItem->task_id;
                $taskUser_id = $taskItem->user_id;
                $taskSup = $taskItem->supervisor;
                $branchName = $taskItem->branch;
                $branch__category = $taskItem->branch_category;
                $mainTask = $taskItem->tasks;
                $prqDept = $taskItem->prqDept;
                $prq = $taskItem->prq;
                $description = $taskItem->remarks;
                $created = $taskItem->created;
                $date_start = date('F j, Y', strtotime($created));
                $stat = $taskItem->status;

                $target = 100 - $stat;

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
                    aria-hidden="true"
                    id="task_edit_<?php echo $taskId ?>">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content rounded-3 shadow">
                            <form method="post" id="updateTask__<?php echo $taskId ?>">
                                <input type="hidden" name="taskId" value="<?php echo $task__id ?>">
                                <input type="hidden" name="taskUserId" value="<?php echo $taskUser_id ?>">
                                <input type="hidden" name="updated__branch" class="modal-branch" value="">
                                <input type="hidden" name="branch__status" value="<?php echo $branch__category ?>">
                                <input type="hidden" name="dept" value="<?php echo $person_region ?>">
                                <div class="modal-body text-start mx-auto">
                                    <div class="d-flex justify-content-between w-100">
                                        <h5 class="mb-0 fw-bold text-center w-100">Update Task</h5>
                                    </div>
                                    <hr>
                                    <div class="mt-3 p-2">
                                        <h3 class="fw-bold" style="letter-spacing: -1px">
                                            TASK: <?php echo $mainTask ?>
                                        </h3>
                                        <p class="text-secondary-emphasis"><span class="fw-bold">Note:</span> <?php echo (isset($description) && !empty($description) ? $description : 'No Remarks') ?></p>
                                        <div class="mt-3 d-flex flex-column flex-md-row">
                                            <h5 class="fw-semibold">Mark this task as:</h5>
                                            <select name="status" class="form-select col ms-md-3" id="status__<?php echo $taskId . '_' .  $taskUser_id ?>">
                                                <option value="processing">Processing</option>
                                                <option value="100" <?php echo $stat == 100 ? 'selected' : '' ?>>Completed</option>
                                            </select>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mt-3 <?php echo $stat == 100 ? 'd-none' : '' ?>" id="progressContainer__<?php echo $taskId . '_' .  $taskUser_id ?>">
                                            <label for="customRange_<?php echo $taskId ?>" class="form-label">Rate the progress:</label>
                                            <input
                                                type="range"
                                                class="form-range col progress-slider"
                                                value="<?php echo $stat ?>"
                                                min="0"
                                                max="100"
                                                name="progress"
                                                data-task-id="<?php echo $taskId ?>">
                                            <span id="progressPercentage__<?php echo $taskId .  '_' .  $taskUser_id ?>" class="ms-2 progress-percentage" data-task-id="<?php echo $taskId ?>" data-branch-name="<?php echo htmlspecialchars($branchName, ENT_QUOTES, 'UTF-8') ?>"><?php echo $stat ?>%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer flex-nowrap p-0">
                                    <button type="submit" name="updateTask" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold">Save</button>
                                    <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                                        data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                            <!-- ORIGINAL -->
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {

                                    const task__id = <?php echo json_encode($taskId); ?>;
                                    const user__id = <?php echo json_encode($taskUser_id); ?>;
                                    const updatedProgressPercentage = document.getElementById(`progressPercentage__${task__id}_${user__id}`);
                                    const updatedProgressContainer = document.getElementById(`progressContainer__${task__id}_${user__id}`)
                                    const updatedOptionsContainer = document.getElementById(`status__${task__id}_${user__id}`)

                                    function setTrackColor(slider) {
                                        const value = parseInt(slider.value);
                                        let color;

                                        color = '#007bff';

                                        slider.style.background = `linear-gradient(to right, ${color} ${value}%, #ddd ${value}%)`;
                                    }

                                    document.querySelectorAll('.progress-slider').forEach(slider => {
                                        setTrackColor(slider);
                                    });

                                    document.querySelectorAll('select[id^="status__"]').forEach(select => {
                                        // const id = select.id;
                                        select.addEventListener("change", function() {
                                            const taskId = this.id.split('_')[1];
                                            const userId = this.id.split('_')[2];

                                            if (this.value === "100") {
                                                updatedProgressContainer.classList.add("d-none");
                                            } else {
                                                updatedProgressContainer.classList.remove("d-none");
                                            }
                                        });
                                    });

                                    document.addEventListener('input', function(e) {
                                        if (e.target.classList.contains('progress-slider')) {
                                            const taskId = e.target.getAttribute('data-task-id');
                                            const percentageSpan = document.querySelector(`.progress-percentage[data-task-id="${taskId}"][data-branch-name]`);
                                            if (percentageSpan) {
                                                const value = parseInt(e.target.value);
                                                percentageSpan.textContent = value + '%';
                                                setTrackColor(e.target);
                                            }
                                        }
                                    });

                                    if (updatedOptionsContainer) {
                                        updatedOptionsContainer.addEventListener("change", function() {
                                            if (updatedOptionsContainer.value === "100") {
                                                updatedProgressContainer.classList.add("d-none")
                                            } else {
                                                updatedProgressContainer.classList.remove("d-none");
                                            }
                                        })
                                    }
                                });
                            </script>
                        </div>
                    </div>
                </div>
    <?php
            }
        }
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }
    ?>
    <nav class="sidebar close">
        <header>
            <div class="image-text toggle" style="cursor: pointer">
                <span class="image">
                    <i class="ms-4 bi bi-speedometer fs-3 text-primary-emphasis"></i>
                </span>
                <div class="text logo-text ms-4 text-primary-emphasis">
                    <span class="name">RM DASHBOARD</span>
                    <span class="profession" style="font-size: <?php echo strlen($username) > 18 ? '13px' : '16px'; ?>"><?php echo $username ?></span>
                </div>
            </div>
        </header>
        <div class="menu-bar">
            <div class="menu">
                <hr>
                <ul class="menu-links">
                    <li class="nav-link rounded-3">
                        <a href="userProposals.php">
                            <i class="ms-3 bi bi-folder-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Proposals</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="analytics.php">
                            <i class="ms-3 bi bi-bar-chart-line-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Analytics</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="users.php">
                            <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Users</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="settings.php">
                            <i class="ms-3 bi bi-gear-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Settings</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#profile">
                            <i class="ms-3 bi bi-person-fill-gear fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Account</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="departments.php" type="button">
                            <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Departments</span>
                        </a>
                    </li>
                    <!-- <li class="nav-link rounded-3">
                        <a href="overall_tasks.php" type="button">
                            <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Overall Tasks</span>
                        </a>
                    </li> -->
                    <hr>
                </ul>
            </div>
            <div class="bottom-content gap-5 d-flex flex-column gap-5 gap-md-3">
                <li class="nav-link rounded-3">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#logout">
                        <i class="ms-3 bi bi-door-closed-fill fs-3 text-primary-emphasis"></i>
                        <span class="text text-primary ms-2">Logout</span>
                    </a>
                </li>
                <li>
                    <div class="text-start ms-2 text-primary-emphasis py-3 mt-3">
                        <small id="date"></small>
                        <br>
                        <small id="time"></small>
                    </div>
                </li>
                <?php include("../version.php") ?>
            </div>
        </div>
    </nav>
    <!-- LOGOUT -->
    <div
        class="modal p-4 py-md-5 fade"
        tabindex="-1"
        role="dialog"
        id="logout">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-0 fw-semibold">Log out your account?</h5>
                </div>
                <div class="modal-footer flex-nowrap p-0">
                    <button
                        type="button"
                        class="btn btn-lg btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end">
                        <a href="config.php?logout=true" class="text-decoration-none"><strong>Logout</strong></a>
                    </button>
                    <button
                        type="button"
                        class="btn btn-lg btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div
        class="modal p-4 py-md -5 fade"
        tabindex="-1"
        role="dialog"
        id="profile">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow-lg">
                <div class="modal-body p-4">
                    <div class="d-flex justify-content-between">
                        <h5 class="mb-2 fw-semibold"><?php echo $username ?></h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <h6 class="fw-semibold">ID: <?php echo $user_id ?></h6>
                    <h6 class="fw-semibold mb-2">REGION: <?php echo $userRegion ?></h6>
                    <h6 class="fw-semibold">ROLE: <span class="badge bg-success">Administrator</span></h6>
                </div>
                <div class="modal-footer flex-nowrap p-0">
                    <button
                        type="button"
                        class="btn btn-lg btn-link fs-6 text-decoration-none py-3 m-0 rounded-0 d-block mx-auto">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#updateAdminPass" class="text-decoration-none"><strong>Update Password</strong></a>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- UPDATE ADMIN PASSWORD -->
    <div
        class="modal p-4 py-md-5 fade" data-bs-keyboard="false" id="updateAdminPass"
        tabindex="-1"
        role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4">
                    <h5 class="mb-0 text-center fw-bold mb-3 text-secondary-emphasis">Update Password</h5>
                    <hr>
                    <form id="updateAdminPassword" method="post" class="mt-3">
                        <input type="hidden" name="newAdminPassKey" value="<?php echo $updateAdminPassKey ?>" required>
                        <input type="hidden" name="newAdminPassToken" value="<?php echo $updateAdminPassToken ?>" required>
                        <input type="hidden" name="admin_id" value="<?php echo $user_id ?>" required>
                        <div class="form-floating">
                            <input type="password" name="oldAdminPassword" id="oldAdminPassword" class="form-control admin-update" placeholder="Old Password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." required autocomplete="off">
                            <label for="oldAdminPassword" class="form-label">Old Password</label>
                        </div>
                        <div class="form-floating my-3">
                            <input type="password" name="newAdminPassword" id="newAdminPassword" class="form-control admin-update" placeholder="New Password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." required autocomplete="off">
                            <label for="newAdminPassword" class="form-label">New Password</label>
                        </div>
                        <div class="form-floating">
                            <input type="password" name="confirmAdminPassword" id="confirmAdminPassword" class="form-control admin-update" placeholder="Confirm New Password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." required autocomplete="off">
                            <label for="confirmAdminPassword" class="form-label">Confirm Password</label>
                        </div>
                        <div class="mt-3">
                            <input type="checkbox" class="form-check-input" id="showAdminPassword"> <label for="showAdminPassword"> Show Password</label>
                        </div>
                        <div class="flex-nowrap p-0">
                            <button
                                type="submit"
                                class="btn d-block mx-auto btn-link fs-6 text-decoration-none m-0 mt-3 rounded-0" id="saveNewPassBtn">
                                <strong>Change Password</strong>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <section class="home slate h-auto">
        <main class="container-fluid p-0 p-md-3 p-lg-4 pt-3">
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px; cursor: pointer">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="ms-3 mt-3 mt-md-0 ms-md-0">
                <a href="departments.php" class="text-decoration-none btn-link fw-semibold">DEPARTMENTS </a> • <a href="#" class="text-decoration-none fw-semibold"><?php echo $person_name ?></a>
            </div>
            <div class="d-flex flex-column flex-lg-row mt-3 px-3 px-md-0 gap-3">
                <!-- LEFT COLUMN -->
                <div class="col-12 col-lg-3 d-flex flex-column gap-3 align-items-start">
                    <div class="card shadow-sm col-12">
                        <div class="card-body pt-3">
                            <div class="d-flex flex-column text-center mt-3">
                                <a href="<?php echo $pp ?>" target="_blank" class="mx-auto" data-bs-toggle="tooltip" title="View Profile"><img src="<?php echo $pp ?>" alt="<?php echo $person_name ?>" class="object-fit-cover d-block mx-auto p-1 border border-primary border-3" style="border-radius: 100%; height: 100px; min-height: 100px; max-height: 100px; width: 100px"></a>
                                <h2 class="d-block offcanvas-title fw-bold text-secondary-emphasis mt-1"><?php echo $person_name; ?></h2>
                                <p>DEPARTMENT: <span class="fw-bold"><?php echo $person_region ?></span></p>
                            </div>
                        </div>
                    </div>
                    <div class="card shadow-sm col-12">
                        <div class="card-body pt-3">
                            <div class="card-title px-2">
                                <h2 class="fw-bold">Overall Progress</h2>
                            </div>
                            <hr>
                            <div class="list-group list-group-flush overflow-y-scroll overall-progress" style="max-height: 70vh">
                                <?php

                                try {

                                    $deptCounter = $conn->prepare("SELECT COUNT(DISTINCT department) AS departments, COUNT(tasks) AS tasks FROM tasks WHERE department = :department AND  removed = 0");
                                    $deptCounter->bindParam(":department", $person_region);
                                    $deptCounter->execute();
                                    $getDeptCount = $deptCounter->fetch(PDO::FETCH_OBJ);

                                    $departments = $getDeptCount->departments;
                                    $totalTasks = $getDeptCount->tasks;

                                    // $branches = $conn->prepare("SELECT branch FROM form WHERE target_date != '' AND status = 'Approved' ORDER BY id");
                                    // $branches->execute();
                                    // $getBranches = $branches->fetchAll(PDO::FETCH_OBJ);
                                    $sql = "SELECT branch, branch_status FROM form WHERE target_date != '' AND status = 'Approved'";
                                    $params = [];

                                    if (!empty($areaResponsibility)) {
                                        $areas = array_map('trim', explode(',', $areaResponsibility));

                                        $placeholders = [];
                                        foreach ($areas as $index => $area) {
                                            $placeholders[] = ":area$index";
                                            $params[":area$index"] = $area;
                                        }
                                        $sql .= " AND area IN (" . implode(',', $placeholders) . ")";
                                    }

                                    $branches = $conn->prepare($sql);
                                    $branches->execute($params);
                                    $getBranches = $branches->fetchAll(PDO::FETCH_OBJ);

                                    if ($getBranches) {
                                        foreach ($getBranches as $main) {
                                            $branch = $main->branch;
                                            $branch_status = $main->branch_status;

                                            if ($branch_status == 'Transfer' || $branch_status == 'transfer') {
                                                // $queryStat = $conn->prepare("SELECT isWarehouse FROM branches WHERE branch = :branch");
                                                // $queryStat->bindParam(":branch", $branch);
                                                // $queryStat->execute();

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

                                            $branchProgress = $conn->prepare("SELECT task_id, status FROM branch_tasks WHERE branch = :branch AND department = :department");
                                            $branchProgress->bindParam(":branch", $branch);
                                            $branchProgress->bindParam(":department", $person_region);
                                            $branchProgress->execute();

                                            $tasksProgress = $conn->prepare("SELECT id, status FROM tasks WHERE department = :department AND branch_category = :branch_category");
                                            $tasksProgress->bindParam(":department", $person_region);
                                            $tasksProgress->bindParam(":branch_category", $branch_status);
                                            $tasksProgress->execute();

                                            $branchTasks = $branchProgress->fetchAll(PDO::FETCH_OBJ);
                                            $tasks = $tasksProgress->fetchAll(PDO::FETCH_OBJ);

                                            $allStatuses = [];
                                            $totalStatus = 0;

                                            foreach ($branchTasks as $task) {
                                                $allStatuses[$task->task_id] = $task->status;
                                                $totalStatus += $task->status;
                                            }

                                            foreach ($tasks as $task) {
                                                if (!isset($allStatuses[$task->id])) {
                                                    $allStatuses[$task->id] = $task->status;
                                                    $totalStatus += $task->status;
                                                }
                                            }

                                            $totalTasks = count($allStatuses);

                                            if ($totalTasks > 0) {
                                                $averageStatus = round($totalStatus / $totalTasks, 2);
                                            } else {
                                                $averageStatus = 0;
                                            }

                                            echo '<a href="#" class="list-group-item list-group-item-action fs-4 fw-bold"  onclick=\'updateContent(' . json_encode($branch) . ', ' . json_encode($branch_status) . ')\'>' . $branch . ' - <span>' . $averageStatus . ' %</span></a>';
                                        }
                                    } else {
                                        echo '<a href="#" class="list-group-item list-group-item-action fs-3 text-secondary fw-bold">No Branch has been approved.</span></a>';
                                    }
                                } catch (PDOException $e) {
                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                }
                                ?>
                                <p class="d-none">Selected Branch: <span id="branchNameDisplay">None</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- MIDDLE COLUMN -->
                <div class="col col-lg-5">
                    <div class="card shadow-sm">
                        <div class="card-body pt-3">
                            <!-- OVERALL TASK TAB -->
                            <div>
                                <div class="d-flex justify-content-between align-items-baseline">
                                    <h3 class="fw-semibold">Tasks</h3>
                                    <i class="bi bi-question-circle-fill fs-4" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#legend" title="Legend"></i>
                                </div>
                                <div class="list-group list-group-flush overflow-y-auto overall-progress" style="max-height: 70vh">
                                    <div class="list-group-item mb-3 shadow-sm p-3 p-md-4 bg-light">
                                        <div class="d-flex justify-content-between align-items-baseline">
                                            <h3 class="fw-bold text-secondary" id="branch">No Branch selected</h3>
                                        </div>
                                        <hr>
                                        <div id="content-container" class="list-group list-group-flush" style="max-height: auto">
                                            <?php

                                            $branchLists = $conn->prepare("SELECT branch, started FROM form WHERE status = 'Approved' AND target_date IS NOT NULL OR target_date != '' ORDER BY id");
                                            $branchLists->execute();

                                            $getBranchLists = $branchLists->fetchAll(PDO::FETCH_OBJ);

                                            $started = null;

                                            if (!empty($getBranchLists)) {
                                                $started = $getBranchLists[0]->started;
                                            }

                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- RIGHT COLUMN -->
                <div class="col">
                    <div class="card shadow-sm mb-5">
                        <div class="card-body">
                            <h3 class="fw-semibold">Prerequisites</h3>
                            <div class="list-group list-group-flush overall-progress" style="max-height: 70vh">
                                <div class="list-group-item shadow-sm p-3 bg-light">
                                    <h5 class="fw-bold p-3 shadow-sm text-secondary" id="prq">No Task Selected</h5>
                                    <div id="prq-container"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const passedBranch = urlParams.get('branch') || <?php echo json_encode($passedBranch); ?>;
            const passedPrqId = urlParams.get('prqId') || <?php echo json_encode($prqId); ?>;
            if (passedBranch && passedBranch.trim() !== '') {
                const taskLinks = document.querySelectorAll('.show-prq');
                for (const link of taskLinks) {
                    const taskData = JSON.parse(link.dataset.task);
                    if (taskData.id == passedPrqId) {
                        const branch = link.dataset.branch;
                        const department = JSON.parse(link.dataset.department);

                        const parentTaskDiv = link.closest('.d-flex.justify-content-between.align-items-end');
                        if (parentTaskDiv) {
                            document.querySelectorAll('.selected-task').forEach(el => el.classList.remove('selected-task'));
                            parentTaskDiv.classList.add('selected-task');
                        }

                        const statuses = showPrerequisitesForTask(taskData, department, branch, branch_status);
                        const allComplete = statuses.every(status => status === 100);
                        break;
                    }
                }
            }
        });

        async function showPrerequisitesForTask(task, department, branch, branch_status) {
            const prqContainer = document.getElementById("prq-container");
            const prqName = document.getElementById("prq");

            if (!prqContainer || !prqName) return [];

            const prqDept = task.prqDept;
            let prqIds = [];

            if (Array.isArray(task.prq)) {
                prqIds = task.prq;
            } else if (typeof task.prq === 'string') {
                prqIds = task.prq.split(',').map(id => id.trim()).filter(id => id);
            } else if (typeof task.prq === 'number') {
                prqIds = [task.prq];
            }

            prqContainer.innerHTML = '';
            prqName.textContent = '';
            prqName.classList.remove("p-3", "shadow-sm")

            const statuses = [];

            if (prqDept && prqDept !== 'null' && prqIds.length > 0) {
                for (const prqId of prqIds) {
                    try {
                        const url = `api/prq.php?user_id=${encodeURIComponent(prqDept)}&id=${encodeURIComponent(prqId)}&branch=${encodeURIComponent(branch)}&department=${encodeURIComponent(department)}`;
                        const response = await fetch(url);
                        if (!response.ok) throw new Error('Invalid response');
                        const text = await response.text();
                        if (!text) throw new Error("Empty response from server");

                        const items = JSON.parse(text);
                        if (Array.isArray(items)) {
                            items.forEach(item => {
                                const prqStatus = Number(item.status) || 0;
                                statuses.push(prqStatus);

                                const prqBackgroundClass = 'bg-light';
                                const prqProgressText = prqStatus === 100 ? 'COMPLETED' : 'PROCESSING';
                                const prqTextClass = prqStatus === 100 ? 'text-success-emphasis' : 'text-primary-emphasis';

                                const modified = new Date(item.modified).toLocaleString("en-US", {
                                    dateStyle: "medium",
                                    timeStyle: "short"
                                });

                                const prqHTML = `
                                    <div class="list-group list-group-flush mt-1 col-lg-12">
                                        <div class="list-group-item shadow-sm p-2 rounded-1 ${prqBackgroundClass}">
                                            <div class="d-flex justify-content-between align-items-start gap-1">
                                                <a href="department.php?user_id=${item.user_id}&branch=${branch}&prqId=${prqId}" class="text-decoration-none icon-link icon-link-hover d-inline-flex align-items-baseline">
                                                    <h6 class="fw-bold">${item.department}</h6>
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                            <div class="fw-semibold">Task: ${item.tasks}</div>
                                            <div class="mt-1 d-flex flex-column justify-content-between">
                                                <h6 class="fw-bold ${prqTextClass}">${prqProgressText} ${prqStatus}%</h6>
                                                <small class="text-secondary">Modified: ${modified}</small>
                                            </div>
                                        </div>
                                    </div>`;
                                prqContainer.insertAdjacentHTML('beforeend', prqHTML);
                            });
                        }
                    } catch (error) {
                        console.error('Fetch error (prerequisite task):', error);
                    }
                }
            } else {
                prqContainer.innerHTML = `<div class="list-group list-group-flush pb-2 col-lg-12">
                    <div class="list-group shadow-sm rounded-1 bg-light">
                        <h5 class="fw-bold text-danger-emphasis p-2">No Prerequisite for this task</h5>
                    </div>
                </div>`;
            }

            return statuses;
        }

        async function showPrerequisites(task, branch, branch_status) {
            const preqDept = task.prqDept;
            let prq_ids = [];
            let allDone = true;
            let newModified = '';
            // let parentStatus = 0;
            let parentStatus = 100;

            if (Array.isArray(task.prq)) {
                prq_ids = task.prq;
            } else if (typeof task.prq === "string") {
                prq_ids = task.prq.split(',').map(id => id.trim()).filter(id => id);
            } else if (typeof task.prq === 'number') {
                prq_ids = [task.prq];
            }

            const task_statuses = [];

            if (preqDept && preqDept !== 'null' && prq_ids.length > 0) {
                for (const prq_id of prq_ids) {
                    try {
                        const path = `api/prq.php?user_id=${encodeURIComponent(preqDept)}&id=${encodeURIComponent(prq_id)}&branch=${encodeURIComponent(branch)}`;
                        const res = await fetch(path);
                        if (!res.ok) throw new Error('Invalid response');
                        const text = await res.text();
                        if (!text) throw new Error("Empty response from the server");

                        const lists = JSON.parse(text);
                        if (Array.isArray(lists)) {
                            lists.forEach(list => {
                                const itemTaskStatus = list.task_status || '';
                                // parentStatus = list.status || 0
                                task_statuses.push(itemTaskStatus);

                                const status = Number(list.status) || 0
                                if (status < parentStatus) parentStatus = status

                                if (itemTaskStatus !== 'Done') {
                                    allDone = false;
                                }

                                newModified = list.modified;
                            })
                        }
                    } catch (error) {
                        console.error('Fetch error: ', error)
                    }
                }
            }
            return {
                task_statuses,
                allDone,
                newModified,
                parentStatus
            };
        }

        function updateContent(branch, branch_status) {
            const fallbackBranches = <?php echo json_encode($getBranchLists); ?>;
            const branchName = document.getElementById("branch");
            branchName.textContent = branch;

            const prqName = document.getElementById("prq");
            if (prqName) {
                prqName.textContent = 'No Task Selected';
                prqName.classList.add("p-3", "shadow-sm")
            }

            fetch('api/tasks.php?branch=' + encodeURIComponent(branch) +
                    '&branch_status=' + encodeURIComponent(branch_status) +
                    '&department=' + encodeURIComponent(<?php echo json_encode($person_region) ?>) +
                    '&supervisor=' + encodeURIComponent(<?php echo json_encode($person_name) ?>))
                .then(response => {
                    if (!response.ok) {
                        throw new Error("HTTP error: " + response.status);
                    }
                    return response.text();
                })
                .then(text => {
                    if (!text) {
                        throw new Error("Empty response from server");
                    }
                    return JSON.parse(text);
                })
                .then(async data => {
                    const container = document.getElementById("content-container");
                    container.classList.add("mt-3");
                    if (!container) return;

                    container.innerHTML = '';

                    let dateData;

                    function getDefaultDateSync(branch, branch_status) {
                        const xhr = new XMLHttpRequest();
                        xhr.open('GET', '../api/defaultDate.php?branch=' + encodeURIComponent(branch) + '&branch_status=' + encodeURIComponent(branch_status), false);
                        xhr.send();

                        if (xhr.status === 200 && xhr.responseText) {
                            try {
                                const parsed = JSON.parse(xhr.responseText);
                                return parsed.data.modified;
                            } catch (e) {
                                console.error('Invalid JSON:', e);
                            }
                        } else {
                            console.error('HTTP error:', xhr.status);
                        }
                        return null;
                    }

                    if (Array.isArray(data)) {
                        if (data.error) {
                            container.innerHTML = `<div class="alert alert-danger mt-3"><h4 class="fw-bold">Error: ${data.error}</h4></div>`;
                            return;
                        }
                        if (data.length === 0) {
                            container.innerHTML = `<div class="mt-3"><h4 class="fw-bold">No tasks found for <?php echo json_encode($person_region) ?> on ${branch}</h4></div>`;
                            return;
                        }

                        async function fetchStartingDate(task, branch, prqIds, prqDeptIds) {
                            try {
                                if (!prqIds || prqIds.length === 0) {
                                    console.error("No valid prqIds provided for task:", task);
                                    throw new Error("No valid task IDs provided");
                                }

                                const prqIdsString = [...prqIds, task.task_id].join(',');
                                const prqDeptIdsString = [...prqDeptIds, task.user_id].join(',');

                                const res = await fetch(`../api/fetchStartingDate.php?user_id=${prqDeptIdsString}&task_id=${prqIdsString}&branch=${branch}`);
                                const data = await res.json();
                                if (data.status === "found" && Array.isArray(data.data) && data.data.length > 0) {
                                    const latest = data.data.reduce((a, b) => new Date(a.modified) > new Date(b.modified) ? a : b);
                                    return latest.modified;
                                }
                            } catch (err) {
                                console.error("Fetch error:", err);
                            }
                            return null;
                        }

                        async function renderTasks(data, branch) {

                            let totalAdjustedDays = 0;
                            let branchName_ = ""

                            for (const [index, task] of data.entries()) {
                                const branchName = task.branch ?? fallbackBranches[index]?.branch ?? 'Unknown';
                                const status = Number(task.status) || 0;
                                const prqDept = task.prqDept
                                let prq = task.prq;
                                let remaining = 100 - status;
                                const showRemaining = status < 100;

                                const modalType = task.branch ? 'edit' : 'view';
                                const modalTarget = modalType === 'edit' ? `#task_edit_${task.id}` : `#task_${task.id}`;

                                const backgroundClass = 'bg-light';
                                const borderClass = 'bg-light';
                                let progressBackground = 'bg-primary'
                                let bgOpacity = ''

                                let task_status = ''
                                if (task.task_status === 'New') {
                                    task_status = 'In Progress';
                                } else {
                                    task_status = "Waiting"
                                }

                                let taskStatus = task_status ?? 'Waiting';
                                let statusColor = '';

                                let prqIds = [];
                                let prqDeptIds = [];

                                if (Array.isArray(prq)) {
                                    prqIds = prq.map(id => Number(id));
                                } else if (typeof prq === 'object' && prq !== null) {
                                    prqIds = Object.values(prq)
                                        .map(id => Number(id))
                                        .filter(id => !isNaN(id));
                                } else if (typeof prq === 'string') {
                                    prqIds = prq
                                        .split(',')
                                        .map(id => Number(id.trim()))
                                        .filter(id => !isNaN(id));
                                } else if (typeof prq === 'number') {
                                    prqIds = [prq];
                                }

                                if (Array.isArray(prqDept)) {
                                    prqDeptIds = prqDept.map(id => Number(id));
                                } else if (typeof prqDept === 'object' && prqDept !== null) {
                                    prqDeptIds = Object.values(prqDept)
                                        .map(id => Number(id))
                                        .filter(id => !isNaN(id));
                                } else if (typeof prqDept === 'string') {
                                    prqDeptIds = prqDept
                                        .split(',')
                                        .map(id => Number(id.trim()))
                                        .filter(id => !isNaN(id));
                                } else if (typeof prqDept === 'number') {
                                    prqDeptIds = [prqDept];
                                }

                                let prerequisiteStatuses = [];

                                const allPrerequisitesComplete = prerequisiteStatuses.every(s => s === 100);
                                let disabledAttr = (allPrerequisitesComplete && modalType !== 'view') ? '' : 'disabled title="Complete all prerequisites to enable update"';

                                let modifiedDate = '';
                                if (prqIds.length > 0) {
                                    modifiedDate = await fetchStartingDate(task, branch, prqIds, prqDeptIds);
                                }
                                let modified = '';
                                if (modifiedDate) {
                                    if (status == 100) {
                                        modified = new Date(task.modified).toLocaleString("en-US", {
                                            dateStyle: "medium",
                                            timeStyle: "short"
                                        });
                                    } else {
                                        let prqDate = new Date(modifiedDate);
                                        let taskDate = new Date(task.modified);

                                        let maxDate = new Date(Math.max(prqDate.getTime(), taskDate.getTime()))

                                        modified = maxDate.toLocaleString("en-US", {
                                            dateStyle: "medium",
                                            timeStyle: "short"
                                        })
                                    }
                                } else {
                                    const taskCreatedDate = new Date(task.created);
                                    const taskModifiedDate = new Date(task.modified);

                                    if (branch_status === "Transfer Branch" || branch_status === "Transfer Warehouse") {
                                        branch_status = 'Transfer';
                                    }

                                    const formApproved = await fetch(`../api/getDate.php?branch=${branch}&branch_status=${branch_status}`);
                                    const approved = await formApproved.json();

                                    const approvedModifiedDate = new Date(approved.modified);

                                    const latestDate = new Date(Math.max(taskCreatedDate, taskModifiedDate, approvedModifiedDate));
                                    modified = latestDate.toLocaleString("en-US", {
                                        dateStyle: "medium",
                                        timeStyle: "short"
                                    });
                                }

                                const timezone = 'Asia/Manila';

                                let started = <?php echo json_encode($started); ?>;

                                let createdDate = '';
                                if (prqIds.length >= 0) {
                                    if (modifiedDate) {
                                        createdDate = new Date(modifiedDate);
                                    }
                                } else {
                                    if (prqIds != null) {
                                        if (started === 1) {
                                            createdDate = new Date(task.created);
                                        } else {
                                            createdDate = new Date(task.modified);
                                        }
                                    } else {
                                        createdDate = new Date(task.created)
                                    }
                                }

                                let formattedDateData;

                                const dateData = getDefaultDateSync(branch, branch_status);
                                formattedDateData = new Date(dateData.replace(' ', 'T'));

                                const createdFromTask = new Date(task.created)

                                if (formattedDateData > createdDate) {
                                    createdDate = formattedDateData;
                                }


                                // console.log('Before:', new Date(createdDate));
                                createdDate = new Date(Math.max(createdDate, formattedDateData, createdFromTask));
                                // console.log('After:', new Date(createdDate));

                                const today = new Date();

                                const diffTime = today.getTime() - createdDate.getTime();

                                // NEWLY ADDED
                                const totalDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                                let daysPassed = 0;

                                for (let i = 0; i <= totalDays; i++) {
                                    const checkDate = new Date(createdDate)
                                    checkDate.setDate(createdDate.getDate() + i);

                                    if (checkDate.getDay() !== 0) {
                                        daysPassed++;
                                    }
                                }

                                daysPassed = Math.max(0, daysPassed - 1);

                                let expectedStatus = 0;

                                if (task.duration > 0) {
                                    expectedStatus = (daysPassed / task.duration) * 100;
                                    if (expectedStatus > 100) {
                                        expectedStatus = 100;
                                    }
                                    expectedStatus = Math.floor(expectedStatus);
                                }

                                let globalData
                                let newModified;
                                let newUpdate;
                                let latestTimestamp;

                                function fetchData(data = "no data") {
                                    globalData = data
                                }

                                if (prqDept != 'null' && prqIds.length > 0 && (modifiedDate == null) && globalData !== 100) {
                                    expectedStatus = 0;
                                }

                                let allPrerequisiteCompleted = true;

                                if (prqDept != 'null' && prqIds.length > 0) {
                                    const prqContainer = document.getElementById("prq-container");
                                    if (!prqContainer) return;
                                    prqContainer.innerHTML = '';

                                    const result = await showPrerequisites(task, branch, branch_status);

                                    taskStatus = '';
                                    if (result.allDone === true) {
                                        taskStatus = 'Done'
                                    } else if (result.allDone === false) {
                                        taskStatus = 'In Progress';
                                        statusColor = 'text-primary'
                                        progressBackground = 'bg-primary'
                                    } else {
                                        newStatus = 'Waiting';
                                        progressBackground = 'bg-primary'
                                        statusColor = 'text-warning'
                                    }

                                    fetchData(result.parentStatus)

                                    newModified = new Date(result.newModified)
                                    newUpdate = new Date(task.modified)

                                    for (let i = 0; i < prqIds.length; i++) {
                                        if (globalData !== 100) {
                                            allPrerequisiteCompleted = false;

                                            newUpdate = new Date(createdFromTask)
                                            newModified = new Date(formattedDateData)

                                            latestTimestamp = new Date(Math.max(newUpdate.getTime(), newModified.getTime()));

                                            // modified = createdFromTask.toLocaleString("en-US", {
                                            //     dateStyle: "medium",
                                            //     timeStyle: "short"
                                            // })

                                            modified = latestTimestamp.toLocaleString("en-US", {
                                                dateStyle: "medium",
                                                timeStyle: "short"
                                            })
                                            console.log(`MODIFIED: ${modified}`)
                                            break;
                                        } else {

                                            newUpdate = new Date(newUpdate)
                                            newModified = new Date(newModified)

                                            latestTimestamp = new Date(Math.max(newUpdate.getTime(), newModified.getTime()));

                                            modified = latestTimestamp.toLocaleString("en-US", {
                                                dateStyle: "medium",
                                                timeStyle: "short"
                                            })
                                        }
                                    }
                                    // console.log(`MODIFIED: ${modified}`)

                                    // if (result.allDone === true) {
                                    const modifiedElement = document.getElementById(`task-modified-${task.id}`)
                                    if (modifiedElement) {

                                        const date1 = new Date(task.modified);
                                        const date2 = new Date(result.newModified);

                                        const latest = new Date(Math.max(date1, date2));

                                        modifiedElement.textContent = 'Modified: ' + modified;
                                    }
                                    // }

                                    const statusElement = document.getElementById(`task-status-${task.id}`);
                                    if (statusElement) {
                                        statusElement.textContent = taskStatus;
                                        statusElement.classList.remove('text-success', 'text-danger', 'text-warning');
                                        if (taskStatus === 'Done' || taskStatus === 'Advanced') {
                                            statusElement.classList.add('text-success');
                                        } else if (taskStatus === 'Delay') {
                                            statusElement.classList.add('text-danger');
                                        } else if (taskStatus === 'Waiting') {
                                            statusElement.classList.add('text-warning');
                                        } else {
                                            statusElement.classList.add('text-primary');
                                        }
                                    }
                                }

                                const options = {
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    second: '2-digit',
                                    timeZone: 'Asia/Manila'
                                };

                                const created = new Date(task.created).toISOString().split('T')[0];
                                const currentDate = new Date().toISOString().split('T')[0];

                                let expectedBg = '';
                                let defaultProgressClass = 'progress-bar progress-bar-striped progress-bar-animated'

                                // if (globalData < 100 && status !== 0 && status < 100 && expectedStatus === 0 && prqDept !== 'null') {
                                //     statusColor = 'text-warning';
                                //     taskStatus = 'Waiting';
                                // } else if (status > expectedStatus && status !== 100) {
                                //     if (allPrerequisiteCompleted) {
                                //         taskStatus = 'Advanced'
                                //         statusColor = 'text-success text-opacity-75';
                                //         progressBackground = 'bg-success'
                                //         bgOpacity = '--bs-bg-opacity: .75'
                                //     } else {
                                if (prqIds.length > 0) {
                                    if (status > expectedStatus && status !== 100 && allPrerequisiteCompleted) {
                                        taskStatus = "Advanced"
                                        statusColor = "text-success text-opacity-75"
                                        progressBackground = 'bg-success'
                                        bgOpacity = '--bs-bg-opacity: .75'
                                    } else if (status === 100) {
                                        statusColor = 'text-success'
                                        progressBackground = 'bg-success'
                                        taskStatus = 'Done';
                                    } else if (status === (expectedStatus > 0 && expectedStatus)) {
                                        statusColor = 'text-primary'
                                        taskStatus = 'On Track'
                                    } else if (status < expectedStatus) {
                                        let expectedProgress = expectedStatus - status;
                                        expectedBg = 'bg-danger';
                                        if (globalData != 100) {
                                            statusColor = 'text-warning';
                                            taskStatus = 'Waiting'
                                            expectedStatus = 0;
                                        } else {
                                            statusColor = 'text-danger';
                                            taskStatus = 'Delay'
                                        }
                                        bgOpacity = '--bs-bg-opacity: .75'
                                    } else {
                                        if (globalData == 100 && status > expectedStatus) {
                                            taskStatus = "Advanced"
                                            statusColor = "text-success text-opacity-75"
                                            progressBackground = 'bg-success'
                                            bgOpacity = '--bs-bg-opacity: .75'
                                        } else if (globalData === 100) {
                                            taskStatus = 'In Progress';
                                            statusColor = 'text-primary'
                                        } else if (globalData == 100 && status === (expectedStatus > 0 && expectedStatus)) {
                                            statusColor = 'text-primary';
                                            taskStatus = 'On Track'
                                        } else if (globalData === 100 && status < expectedStatus) {
                                            statusColor = 'text-danger'
                                            taskStatus = 'Delay'
                                            expectedBg = 'bg-danger'
                                        } else {
                                            taskStatus = "Waiting"
                                            statusColor = "text-warning"
                                        }
                                    }
                                    // }
                                    // } 
                                    // else if (status === 100) {
                                    //     statusColor = 'text-success';
                                    //     progressBackground = 'bg-success'
                                    //     taskStatus = 'Done'
                                    // } else if (status === expectedStatus && expectedStatus > 0) {
                                    //     statusColor = 'text-primary';
                                    //     taskStatus = 'On Track'
                                    // } else if (status < expectedStatus) {
                                    //     let expectedProgress = expectedStatus - status;
                                    //     expectedBg = 'bg-danger';
                                    //     if (globalData && globalData != 100) {
                                    //         statusColor = 'text-warning';
                                    //         taskStatus = 'Waiting'
                                    //         expectedStatus = 0;
                                    //     } else {
                                    //         statusColor = 'text-danger';
                                    //         taskStatus = 'Delay'
                                    //     }
                                    //     bgOpacity = '--bs-bg-opacity: .75'
                                    // } else {
                                    //     if (prqIds != 'null' && prqIds.length > 0 && globalData != 100) {
                                    //         statusColor = 'text-warning';
                                    //         taskStatus = 'Waiting'
                                    //     } else {
                                    //         statusColor = 'text-primary';
                                    //         taskStatus = 'In Progress'
                                    //     }
                                    // }
                                } else {
                                    if (globalData != 100 && status != 0 && expectedStatus === 0 && prqIds.length > 0) {
                                        statusColor = 'text-warning';
                                        taskStatus = 'Waiting';
                                    } else if (status > expectedStatus && status !== 100) {
                                        if (allPrerequisiteCompleted) {
                                            taskStatus = 'Advanced'
                                            statusColor = 'text-success text-opacity-75';
                                            progressBackground = 'bg-success'
                                            bgOpacity = '--bs-bg-opacity: .75'
                                        } else {
                                            if (status > expectedStatus && status !== 100 && allPrerequisiteCompleted) {
                                                taskStatus = "Advanced"
                                                statusColor = "text-success text-opacity-75"
                                                progressBackground = 'bg-success'
                                                bgOpacity = '--bs-bg-opacity: .75'
                                            } else if (status === 100) {
                                                statusColor = 'text-success'
                                                progressBackground = 'bg-success'
                                                taskStatus = 'Done';
                                            } else if (status === (expectedStatus > 0 && expectedStatus)) {
                                                statusColor = 'text-primary'
                                                taskStatus = 'On Track'
                                            } else if (status < expectedStatus) {
                                                let expectedProgress = expectedStatus - status;

                                                if (globalData && globalData != 100) {
                                                    statusColor = 'text-warning';
                                                    taskStatus = 'Waiting'
                                                    expectedStatus = 0;
                                                } else {
                                                    statusColor = 'text-danger';
                                                    taskStatus = 'Delay'
                                                    expectedBg = 'bg-danger';
                                                }
                                            } else {
                                                if (globalData == 100 && status > expectedStatus) {
                                                    taskStatus = 'Advanced'
                                                    statusColor = 'text-success text-opacity-75'
                                                    progressBackground = 'bg-success'
                                                    bgOpacity = '--bs-bg-opacity: .75'
                                                } else if (globalData == 100 && status === (expectedStatus > 0 && expectedStatus)) {
                                                    statusColor = 'text-primary';
                                                    taskStatus = 'On Track'
                                                } else if (globalData === 100 && status < expectedStatus) {
                                                    statusColor = 'text-danger'
                                                    taskStatus = 'Delay'
                                                    expectedBg = 'bg-danger'
                                                } else {
                                                    taskStatus = 'Waiting'
                                                    statusColor = 'text-warning'
                                                }
                                            }
                                        }
                                    } else if (status === 100) {
                                        if (globalData === undefined && globalData === 100) {
                                            statusColor = 'text-success';
                                            taskStatus = 'Done'
                                            progressBackground = 'bg-success'
                                        } else {
                                            if (status === 100 && allPrerequisiteCompleted) {
                                                statusColor = 'text-success';
                                                taskStatus = 'Done';
                                                progressBackground = 'bg-success'
                                            } else {
                                                statusColor = 'text-warning'
                                                taskStatus = 'Waiting'
                                            }
                                        }
                                    } else if (status === (expectedStatus > 0 && expectedStatus)) {
                                        statusColor = 'text-primary'
                                        taskStatus = 'On Track';
                                    } else if (status < expectedStatus) {
                                        let expectedProgress = expectedStatus - status
                                        if (globalData && globalData != 100) {
                                            expectedStatus = 0
                                            statusColor = 'text-warning';
                                            taskStatus = 'Waiting';
                                        } else {
                                            statusColor = 'text-danger';
                                            taskStatus = 'Delay'
                                            expectedBg = 'bg-danger'
                                        }
                                    } else {
                                        if (prqIds.length > 0 && globalData != 100) {
                                            statusColor = 'text-warning'
                                            taskStatus = 'Waiting'
                                        } else {
                                            statusColor = 'text-primary'
                                            taskStatus = 'In Progress'
                                        }
                                    }
                                }

                                // console.log(`TASK ID: ${task.id}`)
                                // console.log(`EXPECTED STATUS: ${expectedStatus}`)

                                const cursor = 'cursor: pointer';
                                const toggle = 'data-bs-toggle="tooltip"';

                                let taskHTML = `
                                        <div class="d-flex justify-content-between align-items-end gap-3 border-start border-5 rounded-1 mt-3 p-3 ${borderClass} ${backgroundClass}">
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="col-12">
                                                        <div class="d-flex justify-content-between align-items-baseline gap-1">
                                                            <a href="#" 
                                                                class="text-decoration-none show-prq" 
                                                                data-task='${JSON.stringify(task).replace(/'/g, "&apos;")}'
                                                                data-branch='${branch}' 
                                                                data-department='<?php echo htmlspecialchars(json_encode($person_region), ENT_QUOTES, 'UTF-8'); ?>'>
                                                                <h5 class="fw-bold" id="taskItem_${task.id}">• ${task.tasks}</h5>
                                                            </a>
                                                            <button class="btn btn-primary btn-sm w-auto update-task-btn"
                                                                type="button" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="${modalTarget}"
                                                                data-task-id="${task.id}" 
                                                                data-branch="${branch}"
                                                                data-modal-type="${modalType}"><i class="bi bi-pen d-block d-md-none"></i><span class="d-none d-md-block">Update</span>
                                                            </button>
                                                        </div>
                                                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end">
                                                            <div class="d-flex flex-column">
                                                                <div>Remarks: ${task.description  ? task.description : 'No remarks'}</div>
                                                                <small class="text-secondary">Duration: ${task.duration} Day(s)</small>
                                                            </div>
                                                            <small id="task-modified-${task.id}" class="text-secondary">Modified: ${modified}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center mt-2">
                                                <div class="progress col-10" role="progressbar" aria-valuenow="${task.status ?? 0}" aria-valuemin="0" aria-valuemax="100" style="position: relative">`;

                                if (expectedStatus < status) {
                                    taskHTML += `<div class="${defaultProgressClass} ${progressBackground}" ${toggle} title="Progress: ${status}"  style="width: ${task.status ?? 0}%; ${cursor}; ${bgOpacity}">${status == 100 ? 'Completed' : status < 20 ? '' : 'Progress'} ${task.status ?? 0}%</div>
                                                    ${showRemaining ? `<div class=" ${defaultProgressClass} bg-secondary position-absolute end-0 top-50 translate-middle-y pe-2 fw-bold text-white" ${toggle} title="Remaining: ${remaining}" style="width: ${remaining}%; cursor: pointer">${remaining < 20 ? '' : 'Remaining'} ${remaining}%</div>` : ''}`;
                                } else if (status < expectedStatus) {
                                    expectedStatus = expectedStatus - status;
                                    remaining = 100 - (expectedStatus + status)
                                    taskHTML += `<div class="${defaultProgressClass} ${progressBackground}" ${toggle} title="Progress: ${status}" style="width: ${task.status ?? 0}%; ${cursor}; ${bgOpacity}">${status == 100 ? 'Completed' : status < 20 ? '' : 'Progress'} ${task.status ?? 0}%</div>
                                                    <div class="${defaultProgressClass} ${expectedBg}"  ${toggle} title="Required: ${expectedStatus}" style="width: ${expectedStatus}%; cursor: pointer" id="expected-task-${task.id}" aria-valuenow="${expectedStatus}" aria-valuemin="0" aria-valuemax="100">${expectedStatus > 20 ? 'Required' : ''} ${expectedStatus}%</div>
                                                    ${showRemaining && remaining > 0 ? `<div class="${defaultProgressClass} bg-secondary position-absolute end-0 top-50 translate-middle-y pe-2 fw-bold text-white" ${toggle} title="Remaining: ${remaining}" style="width: ${remaining}%; cursor: pointer">
                                                    ${remaining < 20 ? '' : 'Remaining'} ${remaining}%</div>` : ''}`;
                                } else {
                                    taskHTML += `<div class="${defaultProgressClass} ${progressBackground}" ${toggle} title="Progress: ${status}" style="width: ${task.status ?? 0}%; ${cursor}; ${bgOpacity}">${status == 100 ? 'Completed' : status < 20 ? '' : 'Progress'} ${task.status ?? 0}%</div>
                                                    ${showRemaining ? `<div class="${defaultProgressClass} bg-secondary position-absolute end-0 top-50 translate-middle-y pe-2 fw-bold text-white" ${toggle} title="Remaining: ${remaining}" style="width: ${remaining}%;cursor: pointer">
                                                    ${remaining < 20 ? '' : 'Remaining'} ${remaining}%</div>` : ''}`;
                                }

                                taskHTML += `</div><span id="task-status-${task.id}" class="${statusColor} fw-bold me-auto ms-3">${taskStatus}</span>
                                                        </div>
                                                    </div>
                                                </div>`;

                                let percentage = 0
                                if (expectedStatus > status) {
                                    percentage = ((expectedStatus - status) / 100)
                                    if (task.status === 100) {
                                        percentage = 0;
                                    }
                                }
                                let adjustedDate = task.duration * percentage
                                totalAdjustedDays += Math.ceil(adjustedDate)
                                branchName_ = branch;
                                console.log(``)

                                container.insertAdjacentHTML('beforeend', taskHTML);
                                const taskContainer = container.lastElementChild;

                                // ORIGINAL
                                const link = taskContainer.querySelector('.show-prq');
                                if (link) {
                                    const taskData = JSON.parse(link.dataset.task);
                                    const branch = link.dataset.branch;
                                    const department = JSON.parse(link.dataset.department);

                                    let updateButton = taskContainer.querySelector(`button.update-task-btn[data-task-id="${task.id}"]`);

                                    const initialStatuses = await showPrerequisitesForTask(taskData, department, branch, branch_status) || [];
                                    const initialPrerequisitesComplete = initialStatuses.every(status => status === 100);

                                    updateButton.disabled = !initialPrerequisitesComplete;

                                    const prqContainer = document.getElementById("prq-container");
                                    const prqName = document.getElementById("prq");
                                    prqContainer.innerHTML = '';
                                    prqName.textContent = 'No Task Selected';
                                    prqName.classList.add('p-3', 'shadow-sm')

                                    link.addEventListener('click', async (e) => {
                                        e.preventDefault();

                                        document.querySelectorAll('.selected-task').forEach(el => {
                                            el.classList.remove('selected-task');
                                        });

                                        const parentTaskDiv = link.closest('.d-flex.justify-content-between.align-items-end');
                                        if (parentTaskDiv) {
                                            parentTaskDiv.classList.add('selected-task');
                                        }

                                        const statusesOnClick = await showPrerequisitesForTask(taskData, department, branch, branch_status) || [];
                                        const allPrerequisitesCompleteOnClick = statusesOnClick.every(status => status === 100);

                                        updateButton.disabled = !allPrerequisitesCompleteOnClick;

                                        updateButton.title = !allPrerequisitesCompleteOnClick ?
                                            "Complete all prerequisites to enable update" :
                                            "All prerequisites complete! You can now update the task.";
                                    });
                                }

                                let optionLink = document.getElementById(`taskItem_${task.id}`);
                                let optionContainer = document.createElement("div")
                                optionContainer.setAttribute("id", `menu_${task.id}`);

                                let optionLists = document.createElement("ul");
                                optionLists.classList.add("list-unstyled", "list-group");

                                let optionItem = document.createElement("li");
                                optionItem.setAttribute("id", `taskLink_${task.id}`);
                                optionItem.classList.add("nav-item", "list-group-item", "bg-primary-subtle")

                                const taskId = task.task_id ? task.task_id : task.id;

                                if (prq !== null) {
                                    console.log(``)

                                    optionItem.textContent = "View link network";
                                    optionItem.addEventListener("click", () => {
                                        window.location.href = `taskLink.php?branch=${branch}&prqDept=${prqDept}&prq=${prq}&currentDept=${task.department}&currentTaskId=${taskId}`;
                                    })
                                } else {
                                    console.log(``)

                                    optionItem.textContent = "No prerequisite"
                                    optionItem.classList.add("text-danger")
                                    optionItem.style.cursor = "default"
                                    optionItem.addEventListener('click', (e) => {
                                        e.preventDefault();
                                    })
                                }

                                optionItem.classList.add("text-primary")
                                optionLists.appendChild(optionItem)
                                optionContainer.appendChild(optionLists)
                                optionLink.appendChild(optionContainer)

                                document.addEventListener('click', () => {
                                    optionContainer.style.display = "none";
                                })

                                optionLink.addEventListener('contextmenu', (e) => {
                                    e.preventDefault();

                                    const contextMenus = document.querySelectorAll('[id^="menu_"]');
                                    contextMenus.forEach(menu => {
                                        menu.style.display = "none"

                                        const offsetX = 10;
                                        const offsetY = 10;

                                        const xPos = e.clientX + offsetX;
                                        const yPos = e.clientY + offsetY;

                                        const menuWidth = optionContainer.offsetWidth;
                                        const menuHeight = optionContainer.offsetHeight;

                                        const adjustedX = (xPos + menuWidth > window.innerWidth) ? window.innerWidth - menuWidth - 10 : xPos;
                                        const adjustedY = (yPos + menuHeight > window.innerHeight) ? window.innerHeight - menuHeight - 10 : yPos;

                                        optionContainer.style.left = `${adjustedX}px`;
                                        optionContainer.style.top = `${adjustedY}px`;

                                        optionContainer.style.position = 'fixed';

                                        optionContainer.style.display = 'block';
                                    })

                                    optionContainer.addEventListener('click', (e) => {
                                        e.stopPropagation();
                                    })

                                    window.addEventListener('scroll', () => {
                                        if (optionContainer.style.display === 'block') {
                                            const xPos = parseInt(optionContainer.style.left, 10) + window.scrollX;
                                            const yPos = parseInt(optionContainer.style.top, 10) + window.scrollY;

                                            optionContainer.style.left = `${xPos}px`;
                                            optionContainer.style.top = `${yPos}px`;
                                        }
                                    });
                                })
                            }

                            const url = `../api/adjustedDate.php?adjustedDate=${encodeURIComponent(Math.ceil(totalAdjustedDays))}&branch=${encodeURIComponent(branch)}`;
                            // console.log(`TOTAL ADJUSTED DAYS: ${totalAdjustedDays}`)
                            fetch(url)
                                .then(response => {
                                    if (!response.ok) throw new Error("HTTP error: " + response.status);
                                    return response.text();
                                })
                                .then(text => {
                                    if (!text) throw new Error("Empty response from server");
                                    return JSON.parse(text);
                                })
                                .then(data => {
                                    // console.log('API response:', data);
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                });
                        }
                        renderTasks(data, branch)
                    } else {
                        console.error("Expected an array, but got:", data);
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                });
            // });
        }
    </script>
    <!-- JQUERY -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- BOOTSTRAP -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- ALERTS -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <script src="js/sidebar.js"></script>
    <script src="js/time.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <!-- UPDATE ADMIN PASSWORD -->
    <script src="js/adminUpdatePassword.js"></script>
    <!-- UPDATE TASK -->
    <script src="js/updateTask.js"></script>
    <script src="js/updatedTask.js"></script>
    <!-- CUSTOM SCRIPTS -->
    <script src="js/triggerUpdateTaskModal.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="../script/customLogout.js"></script>
    <!-- SCRIPTS FOR MODAL -->
    <script>
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.update-task-btn');
            if (!btn) return;

            const taskId = btn.getAttribute('data-task-id');
            const modalType = btn.getAttribute('data-modal-type') || 'view';
            const branch = btn.getAttribute('data-branch');

            let modalId = modalType === 'edit' ? `task_edit_${taskId}` : `task_${taskId}`;
            let modalElement = document.getElementById(modalId);

            // Fallback if not found
            if (!modalElement) {
                modalId = modalType === 'edit' ? `task_${taskId}` : `task_edit_${taskId}`;
                modalElement = document.getElementById(modalId);
            }

            if (!modalElement) {
                console.error(`Modal element with id '${modalId}' not found for taskId: ${taskId}`);
                return;
            }

            const inputBranch = modalElement.querySelector('input.modal-branch');
            if (inputBranch) {
                inputBranch.value = branch || '';
            }

            const bsModal = bootstrap.Modal.getOrCreateInstance(modalElement);
            bsModal.show();
        });
    </script>
</body>

</html>