<?php

include("super_config.php");

$updateAdminPassKey = bin2hex(random_bytes(128));
$updateAdminPassToken = hash_hmac('sha256', 'For update admin password', $updateAdminPassKey);

$viewerKey = bin2hex(random_bytes(128));
$viewerToken = hash_hmac('sha256', "For new viewer", $viewerKey);

if (!isset($_GET['user_id'])) {
    header("location: config.php?logout=true");
} else {

    $supervisorId = $_GET['user_id'];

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

    <link rel="icon" href="icons/logo.jpg" />

    <!-- CSS -->
    <link rel="stylesheet" href="css/sidebar_style.css" />

    <!-- INPUT SHADOW CSS -->
    <link rel="stylesheet" href="css/shadow.css" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />

    <!-- Alerts -->
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />

    <!-- BOOTSTRAP ICONS -->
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

        @media (min-width: 1200px) {
            .overall-progress {
                height: 250px;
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
        }
    </style>

    <title><?php echo $person_region . ' - ' . $person_name ?></title>
</head>

<body>
    <?php
    include("super_profile.php");
    ?>
    <!-- CREATE VIEWER -->
    <div class="modal fade p-4 py-md-5"
        tabindex="-1"
        role="dialog"
        id="addViewer">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow">
                <form action="" method="post" id="addViewerForm">
                    <div class="modal-body p-4 text-center">
                        <h5 class="mb-0 fw-semibold">Create Viewer</h5>
                    </div>
                    <div class="px-5 mx-auto mb-3">
                        <input type="hidden" name="viewerKey" value="<?php echo $viewerKey ?>">
                        <input type="hidden" name="viewerToken" value="<?php echo $viewerToken ?>">
                        <input type="text" name="viewer" id="viewer" placeholder="Enter name" class="form-control" maxlength="20" required>
                    </div>
                    <div class="modal-footer flex-nowrap p-0">
                        <button
                            type="submit"
                            name="addViewerBtn"
                            id="addViewerBtn"
                            class="btn btn-lg btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end">
                            <strong>Add</strong>
                        </button>
                        <button
                            type="button"
                            class="btn btn-lg btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <nav class="sidebar close h-auto">
        <header>
            <div class="image-text toggle" style="cursor: pointer">
                <span class="image">
                    <i class="ms-4 bi bi-speedometer fs-3 text-primary-emphasis"></i>
                </span>
                <div class="text logo-text ms-4 text-primary-emphasis">
                    <span class="name">RM DASHBOARD</span>
                    <span class="profession"><?php echo $username ?></span>
                </div>
            </div>
        </header>
        <div class="menu-bar">
            <div class="menu">
                <hr>
                <ul class="menu-links">
                    <li class="nav-link rounded-3">
                        <a href="super_proposals.php">
                            <i class="ms-3 bi bi-folder-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Proposals</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="super_analytics.php">
                            <i class="ms-3 bi bi-bar-chart-line-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Analytics</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="super_users.php">
                            <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Users</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="setting.php">
                            <i class="ms-3 bi bi-gear-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Settings</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#addViewer">
                            <i class="ms-3 bi bi-person-fill-add fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Viewer</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="super_department.php">
                            <i class="ms-3 bi bi-share-fill fs-4 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Departments</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#update">
                            <i class="ms-3 bi bi-person-fill-gear fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Account</span>
                        </a>
                    </li>
                </ul>
            </div>
            <hr>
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
                        <a href="super_config.php?logout=true" class="text-decoration-none"><strong>Logout</strong></a>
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
    <section class="home slate h-auto min-vh-100">
        <main class="container-fluid p-0 p-md-3 p-lg-4 pt-3">
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="ms-3 mt-3 mt-md-0 ms-md-0">
                <a href="#" class="text-decoration-none btn-link fw-semibold" onclick="history.back()">SETTINGS </a> • <a href="#" class="text-decoration-none fw-semibold"><?php echo $person_name ?></a>
            </div>
            <div class="d-flex flex-column mt-3 px-3 px-md-0 gap-3">
                <!-- LEFT COLUMN -->
                <div class="col-lg-12 d-flex flex-column flex-md-row gap-3 align-items-start">
                    <div class="card shadow-sm col-12 col-lg-4">
                        <div class="card-body pt-3">
                            <div class="d-flex flex-column text-center mt-3">
                                <a href="<?php echo $pp ?>" target="_blank" class="mx-auto" data-bs-toggle="tooltip" title="View Profile"><img src="<?php echo $pp ?>" alt="<?php echo $person_name ?>" class="object-fit-cover d-block mx-auto p-1 border border-primary border-3" style="border-radius: 100%; height: 100px; min-height: 100px; max-height: 100px; width: 100px"></a>
                                <h2 class="d-block offcanvas-title fw-bold text-secondary-emphasis mt-1"><?php echo $person_name; ?></h2>
                                <p>DEPARTMENT: <span class="fw-bold"><?php echo $person_region ?></span></p>
                            </div>
                        </div>
                    </div>
                    <div class="card shadow-sm col-12 col-lg-8 overall-progress">
                        <div class="card-body pt-3">
                            <h2 class="fw-bold">Overall Progress</h2>
                            <div class="d-flex flex-column gap-2 accordion accordion-flush" id="overall">
                                <?php

                                try {
                                    $overallProgress = $conn->prepare("SELECT branch, MIN(id) AS id, COUNT(*)
                                AS total_tasks, SUM(status) AS total_status, AVG(status) 
                                AS avg_status FROM tasks WHERE user_id = :user_id 
                                AND department = :department GROUP BY branch ORDER BY id");
                                    $overallProgress->bindParam(":user_id", $person_id);
                                    $overallProgress->bindParam(":department", $person_region);
                                    $overallProgress->execute();

                                    $fetchProgress = $overallProgress->fetchAll(PDO::FETCH_OBJ);

                                    if ($fetchProgress) {
                                        foreach ($fetchProgress as $progress) {
                                            $proposal_id = $progress->id;
                                            $proposal = $progress->branch;
                                            $total_tasks = $progress->total_tasks;
                                            $total_status = $progress->total_status;
                                            $avg_tasks = $progress->avg_status;

                                            $target = 100 - $avg_tasks;

                                            if (isset($avg_tasks)) {
                                                if ($avg_tasks <= 33) {
                                                    $subContentBackground = "bg-light";
                                                    $bg = 'bg-danger';
                                                } else if ($avg_tasks <= 66) {
                                                    $subContentBackground = "bg-light";
                                                    $bg = 'bg-warning';
                                                } else {
                                                    if ($avg_tasks == 100) {
                                                        $subContentBackground = "bg-success-subtle";
                                                        $bg = 'bg-success';
                                                    } else {
                                                        $subContentBackground = "bg-light";
                                                        $bg = 'bg-primary';
                                                    }
                                                }
                                            }

                                            echo '<div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#branchItem_' . $proposal_id . '" aria-expanded="false" aria-controls="branchItem_' . $proposal_id . '">
                                                    <span class="fw-bold">' . $proposal . '</span>
                                                </button>
                                            </h2>
                                            <div id="branchItem_' . $proposal_id . '" class="accordion-collapse collapse" data-bs-parent="#overall">
                                                <div class="d-flex align-items-center p-2 my-2 rounded-1 shadow-sm ' . $subContentBackground . '">
                                                     <small class="mr-2 mb-0">Progress:</small>
                                                     <div class="progress mb-0 ms-2" role="progressbar" aria-label="Animated striped example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" id="progress-bar" style="flex-grow: 1;">
                                                         <div class="progress-bar progress-bar-striped progress-bar-animated ' . $bg . '" style="width: ' . $avg_tasks . '%;">' . ($avg_tasks == 100 ? 'Complete ' . $avg_tasks : $avg_tasks) . '%</div>
                                                         <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: ' . $target . '%"> Remaining ' . $target . '%</div>
                                                     </div>
                                                 </div>
                                            </div>
                                        </div>';
                                        }
                                    } else {
                                        echo '<div class="p-2 bg-light rounded-1 shadow-sm">
                                    <h5 class="fw-semibold text-secondary">No tasks for Branches.</h5>
                                    </div>';
                                    }
                                } catch (PDOException $e) {
                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                }
                                ?>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- RIGHT COLUMN -->
                <div class="col-lg-12">
                    <div class="card shadow-sm mb-5">
                        <div class="card-body pt-3">
                            <ul class="nav nav-underline align-items-center">
                                <li class="nav-item"><button data-bs-toggle="tab" data-bs-target="#overall-task" class="nav-link active">Overall Task</button></li>
                                <li class="nav-item"><button data-bs-toggle="tab" data-bs-target="#add-task" class="nav-link">Add Task</button></li>
                                <li class="nav-item"><button data-bs-toggle="tab" data-bs-target="#update-task" class="nav-link">Update Task</button></li>
                            </ul>
                            <div class="tab-content pt-3">
                                <!-- OVERALL TASK TAB -->
                                <div class="tab-pane fade show active overall-task" id="overall-task">
                                    <div>
                                        <h2 class="fw-semibold">Tasks</h2>
                                        <div class="accordion accordion-flush" id="accordionBranches">
                                            <?php

                                            $totalBranch = $conn->prepare("SELECT branch, MIN(id) AS id, MIN(department) AS department, MIN(created) AS created FROM tasks WHERE user_id = :user_id AND department = :department GROUP BY branch ORDER BY id");
                                            $totalBranch->bindParam(":user_id", $person_id);
                                            $totalBranch->bindParam(":department", $person_region);
                                            $totalBranch->execute();

                                            $fetchTotalBranch = $totalBranch->fetchAll(PDO::FETCH_OBJ);

                                            if ($fetchTotalBranch) {
                                                foreach ($fetchTotalBranch as $branchItem) {
                                                    $branch_id = $branchItem->id;
                                                    $branchName = $branchItem->branch;
                                                    $branchDept = $branchItem->department;
                                                    $branch_date = $branchItem->created;

                                                    $created = date('M. j, Y', strtotime($branch_date));

                                                    try {
                                                        // FETCH BRANCH INFO
                                                        $branchInfo = $conn->prepare("SELECT target_date, mnth, yr, regional_manager FROM form WHERE branch = :branch");
                                                        $branchInfo->bindParam(":branch", $branchName);
                                                        $branchInfo->execute();
                                                    } catch (PDOException $e) {
                                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                    }
                                                    $proposalInfo = $branchInfo->fetchAll(PDO::FETCH_OBJ);

                                                    if (count($proposalInfo) > 0) {
                                                        foreach ($proposalInfo as $info) {
                                                            $date = $info->target_date;
                                                            $mnth = $info->mnth;
                                                            $yr = $info->yr;
                                                            $rm = $info->regional_manager;

                                                            $branchOpening = $mnth . ' ' . $date . ', ' . $yr;
                                                        }
                                                    }

                                                    // FIRST ACCORDION
                                                    echo '<div class="accordion-item">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button collapsed d-flex justify-content-between align-items-center w-100" type="button" data-bs-toggle="collapse" data-bs-target="#branch_' . $branch_id . '" aria-expanded="false" aria-controls="branch_' . $branch_id . '">
                                                                <span class="fw-semibold text-primary-emphasis">' . $branchName . '</span>
                                                            </button>
                                                        </h2>

                                                        <div id="branch_' . $branch_id . '" class="accordion-collapse collapse" data-bs-parent="#accordionBranches">
                                                            <div class="accordion-body px-0 d-flex flex-column gap-2">';

                                                    $totalBranches = $conn->prepare("SELECT id, tasks, prqDept, prq, status, description, modified FROM tasks
                                                            WHERE user_id = :user_id AND department = :department AND branch = :branch AND removed = 0 ORDER BY id");
                                                    $totalBranches->bindParam(":user_id", $person_id);
                                                    $totalBranches->bindParam(":department", $person_region);
                                                    $totalBranches->bindParam(":branch", $branchName);
                                                    $totalBranches->execute();

                                                    $fetchTotal = $totalBranches->fetchAll(PDO::FETCH_OBJ);

                                                    if ($fetchTotal) {
                                                        foreach ($fetchTotal as $branchTasks) {
                                                            $branchId = $branchTasks->id;
                                                            $tasks = $branchTasks->tasks;
                                                            $taskPrqDept = $branchTasks->prqDept;
                                                            $taskPrq = $branchTasks->prq;
                                                            $taskStatus = $branchTasks->status;
                                                            $taskDescription = $branchTasks->description;
                                                            $branchModified = $branchTasks->modified;

                                                            if (is_string($taskPrq)) {
                                                                $taskPrq = explode(",", $taskPrq);
                                                            } else {
                                                                $taskPrq = (array) $taskPrq;
                                                            }

                                                            if (is_string($taskPrqDept)) {
                                                                $taskPrqDept = explode(",", $taskPrqDept);
                                                            } elseif (!is_array($taskPrqDept)) {
                                                                $taskPrqDept = (array) $taskPrqDept;
                                                            }

                                                            $branchModified = date("M. j, Y", strtotime($branchModified));

                                                            $remaining = 100 - $taskStatus;

                                                            if (isset($taskStatus)) {
                                                                if ($taskStatus <= 33) {
                                                                    $contentBackground = "bg-light";
                                                                    $bg = 'bg-danger';
                                                                } else if ($taskStatus <= 66) {
                                                                    $contentBackground = "bg-light";
                                                                    $bg = 'bg-warning';
                                                                } else {
                                                                    if ($taskStatus == 100) {
                                                                        $contentBackground = "bg-success-subtle";
                                                                        $bg = "bg-success";
                                                                    } else {
                                                                        $contentBackground = "bg-light";
                                                                        $bg = 'bg-primary';
                                                                    }
                                                                }
                                                            }

                                                            $NA = empty($taskPrqDept) || $taskPrqDept == "" ? '<span class="fw-semibold text-dark">N/A</span>' : '';

                                                            echo '<div class="rounded-1 p-2 shadow ' . $contentBackground . '">
                                                                <div class="d-flex justify-content-between align-items-start">
                                                                    <a class="text-decoration-none"><h6 class="fw-semibold" style="cursor: pointer">' . $tasks . '</h6></a>
                                                                    <small class="fw-lighter text-end text-secondary">Modified: ' . $branchModified . '</small>
                                                                </div>
                                                                <div class="">
                                                                        <div class="">
                                                                            <small><span class="fw-bold">Note: </span>' . $taskDescription . '</small>
                                                                        </div>
                                                                        <div class="d-flex col my-2">
                                                                            <small class="mr-2 mb-0">Status:</small>
                                                                            <div class="progress mb-0 ms-2" role="progressbar" aria-label="Animated striped example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" id="progress-bar" style="flex-grow: 1;">
                                                                                <div class="progress-bar progress-bar-striped progress-bar-animated ' . $bg . '" style="width: ' . $taskStatus . '%;">' . ($taskStatus == 100 ? 'Complete ' . $taskStatus : $taskStatus) . '%</div>
                                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: ' . $remaining . '%"> Remaining ' . $remaining . '%</div>
                                                                            </div>
                                                                        </div>
                                                                    <div class="mt-2">';
                                                            try {
                                                                $taskPrqDept = array_filter($taskPrqDept, function ($taskId) {
                                                                    return !empty($taskId);
                                                                });

                                                                if (is_array($taskPrqDept) && !empty($taskPrqDept)) {

                                                                    $placeholders = [];
                                                                    foreach ($taskPrq as $index => $taskId) {
                                                                        $placeholders[] = ":id$index";
                                                                    }
                                                                    $placeholdersString = implode(',', $placeholders);

                                                                    $sql = "SELECT department, tasks, status FROM tasks WHERE id IN ($placeholdersString) AND branch = :branch";

                                                                    // echo "SQL Query: " . $sql . "<br>";

                                                                    $selectPrq = $conn->prepare($sql);

                                                                    foreach ($taskPrq as $index => $taskId) {
                                                                        // echo "Binding :id$index with value: $taskId<br>";  // Debug each binding
                                                                        $selectPrq->bindValue(":id$index", $taskId, PDO::PARAM_INT);
                                                                    }

                                                                    $selectPrq->bindParam(":branch", $branchName, PDO::PARAM_STR);

                                                                    try {
                                                                        $selectPrq->execute();
                                                                    } catch (PDOException $e) {
                                                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                                    }

                                                                    $fetchPrq = $selectPrq->fetchAll(PDO::FETCH_OBJ);

                                                                    if ($fetchPrq) {
                                                                        echo '<strong class="fw-bold text-danger">Prerequisite: ' . $NA . '</strong><small class="float-end fw-lighter text-secondary">Date Assigned: ' . $created . '</small><ul class="list-group list-group-flush list-group-numbered">';
                                                                        foreach ($fetchPrq as $prq) {
                                                                            $prqDept = $prq->department;
                                                                            $prqTask = $prq->tasks;
                                                                            $prqStatus = $prq->status;

                                                                            $background = $prqStatus == 100 ? "bg-success-subtle" : "bg-light";
                                                                            $textBackground = $prqStatus == 100 ? "text-bg-success" : "text-bg-primary";

                                                                            echo '<li class="list-group-item d-flex justify-content-between align-items-start ' . $background . '"><div class="ms-2 me-auto"><div class="fw-bold"><small>' . $prqDept . ' - ' . $prqTask . '</small></div></div><span class="badge ' . $textBackground . ' rounded-pill">' . $prqStatus . '%</span></li>';
                                                                        }
                                                                        echo '</ul>';
                                                                    } else {
                                                                        echo "No prerequisites found.<br>";
                                                                    }
                                                                }
                                                            } catch (PDOException $e) {
                                                                errorHandler(
                                                                    E_WARNING,
                                                                    $e->getMessage(),
                                                                    $e->getFile(),
                                                                    $e->getLine()
                                                                );
                                                            }

                                                            echo '</div>
                                                                </div>
                                                            </div>';
                                                        }
                                                    } else {
                                                        echo '<div class="p-2 bg-light rounded-1 shadow-sm">
                                                        <h5 class="fw-semibold text-secondary">No task for this branch.</h5>
                                                        </div>';
                                                    }
                                                    echo '</div>
                                                        </div>
                                                    </div>';
                                                }
                                            } else {
                                                echo '<div class="bg-light shadow-sm p-2 rounded-1">
                                                    <h5 class="fw-semibold text-secondary">No tasks has been added.</h5>
                                                </div>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <!-- ADD TASK TAB -->
                                <div class="tab-pane fade add-task" id="add-task">
                                    <?php

                                    try {
                                        // ADD DEPT TASK
                                        $dept = $conn->prepare("SELECT departments FROM dept WHERE departments = :departments AND removed = 0");
                                        $dept->bindParam(":departments", $person_region);
                                        $dept->execute();

                                        $fetchDept = $dept->fetchAll(PDO::FETCH_COLUMN);

                                        if (count($fetchDept) > 0) {

                                            $deptContainer = implode(',', array_fill(0, count($fetchDept), '?'));

                                            $supervisors = $conn->prepare("SELECT user_id, rm, region FROM [user] WHERE region IN ($deptContainer)");
                                            $supervisors->execute($fetchDept);

                                            $supervisorList = $supervisors->fetchAll(PDO::FETCH_OBJ);

                                            if ($supervisorList) {
                                                foreach ($supervisorList as $sup) {
                                                    $supId = $sup->user_id;
                                                    $supervisor = $sup->rm;
                                                    $department = $sup->region;
                                    ?>
                                                    <form method="post" id="deptTask" data-dept="<?php echo $department ?>">
                                                        <input type="hidden" name="sup_id" value="<?php echo $supId ?>">
                                                        <input type="hidden" name="department" value="<?php echo $department ?>">
                                                        <div class="mt-3 d-flex gap-3 align-items-center">
                                                            <div class="col-md-3"><label for="branch" class="fw-bold">Select Branch:</div>
                                                            <select name="branch" id="branch" class="form-select col" required>
                                                                <?php

                                                                try {
                                                                    $proposals = $conn->prepare("SELECT branch FROM form WHERE status = 'Approved' AND target_date != ''");
                                                                    $proposals->execute();

                                                                    $fetchProposals = $proposals->fetchAll(PDO::FETCH_OBJ);
                                                                    if (count($fetchProposals) > 0) {
                                                                        foreach ($fetchProposals as $proposal) {
                                                                            $branch = $proposal->branch;
                                                                            echo '<option value="' . $branch . '">' . $branch . '</option>';
                                                                        }
                                                                    } else {
                                                                        echo '<option value="">No approved branch</option>';
                                                                    }
                                                                } catch (PDOException $e) {
                                                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                                }

                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="mt-3 d-flex gap-3 align-items-center">
                                                            <div class="col-md-3">
                                                                <label for="supervisor" class="fw-bold">Supervisor:</label>
                                                            </div>
                                                            <input type="text" name="supervisor" class="form-control col" value="<?php echo $supervisor ?>" readonly>
                                                        </div>
                                                        <div class="d-flex justify-content-between mt-3 align-items-center">
                                                            <div id="taskContainer" class="new w-100">
                                                                <div class="d-flex justify-content-between align-items-end">
                                                                    <label for="task" class="fw-bold" id="createTaskLabel">Create Task <span class="text-danger">*</span></label>
                                                                    <?php

                                                                    try {
                                                                        $prqLists = $conn->prepare("SELECT COUNT(tasks) FROM tasks");
                                                                        $prqLists->execute();

                                                                        $fetchPrq = $prqLists->fetchColumn();

                                                                        if ($fetchPrq > 0) {
                                                                            echo '<button class="btn btn-primary btn-sm" id="addPrerequisite" disabled><i class="bi bi-plus"></i> Add Prerequisite</button>';
                                                                        }
                                                                    } catch (PDOException $e) {
                                                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                                    }

                                                                    ?>
                                                                </div>
                                                                <input type="text" class="form-control mt-2 w-100" name="task[]" id="task" placeholder="Add task" maxlength="100" minlength="10" required>
                                                                <input type="text" class="form-control mt-3 w-100" name="description[]" id="description" placeholder="Enter description" maxlength="100" minlength="10" required>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-success w-100 mt-3" id="taskSubmitBtn" disabled>Add Tasks</button>
                                                    </form>
                                    <?php
                                                }
                                            }
                                        }
                                    } catch (PDOException $e) {
                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                    }

                                    ?>
                                </div>
                                <!-- UPDATE TASK -->
                                <div class="container tab-pane fade update-task" id="update-task">

                                    <?php

                                    $branches = $conn->prepare("SELECT DISTINCT branch FROM tasks WHERE user_id = :user_id AND removed = 0 ORDER BY branch");
                                    $branches->bindParam(":user_id", $person_id);
                                    $branches->execute();

                                    $fetchBranch = $branches->fetchAll(PDO::FETCH_OBJ);

                                    try {
                                        if ($fetchBranch) {
                                            foreach ($fetchBranch as $main) {
                                                $mainBranch = $main->branch;

                                                echo '<ul class="list-group list-group-flush">
                                                    <li class="list-group-item">
                                                    <div class="d-flex justify-content-between align-items-baseline">
                                                        <h3 class="fw-bold text-secondary-emphasis">' . $mainBranch . '</h3>
                                                    </div>
                                                </li>';

                                                $branchTasks = $conn->prepare("SELECT id, user_id, department, tasks, prqDept, prq, branch, description
                                                    FROM (SELECT DISTINCT id, user_id, department, tasks, prqDept, prq, branch, description FROM tasks 
                                                    WHERE user_id = :user_id AND branch = :branch AND removed = 0) AS subquery ORDER BY branch");
                                                $branchTasks->bindParam(":user_id", $person_id);
                                                $branchTasks->bindParam(":branch", $mainBranch);
                                                $branchTasks->execute();

                                                $fetchBranches = $branchTasks->fetchAll(PDO::FETCH_OBJ);

                                                if ($fetchBranches) {
                                                    echo '<h5 class="fw-semibold text-secondary-emphasis mt-3">Tasks: </h5>';
                                                    foreach ($fetchBranches as $branchItem) {
                                                        $branch_of_id = $branchItem->id;
                                                        $branch_user_id = $branchItem->user_id;
                                                        $branch_name = $branchItem->branch;
                                                        $task_department = $branchItem->department;
                                                        $branch_tasks = $branchItem->tasks;
                                                        $task_description = $branchItem->description;
                                                        $task_prqDept = $branchItem->prqDept;
                                                        $task_prq = $branchItem->prq;

                                                        echo '<ul class="list-group list-group-flush mb-1">
                                                            <li class="list-group-item fw-semibold bg-primary-subtle d-flex justify-content-between align-items-center mb-1">
                                                                <form id="updateTaskForm_branch_' . $branch_name . '_' . $branch_of_id . '" method="post" class="d-flex align-items-start w-100 updateTaskForm">
                                                                    <div class="d-flex flex-column w-100">
                                                                        <div class="d-flex align-items-center">
                                                                            <span>• </span>
                                                                            <input type="text" value="' . $branch_tasks . '" name="taskInput" class="text-start text-dark me-auto ms-1 me-1 p-1 w-100 task fw-semibold" required id="branch_' . $branch_name . '_task_' . $branch_of_id . '" disabled style="background: transparent; border: none; outline: none">
                                                                        </div>
                                                                        <div class="text-secondary d-flex align-items-baseline">
                                                                            <div class="ms-3 fw-normal">Description:</div>
                                                                            <input type="text" value="' . $task_description . '" name="descInput" class="me-1 p-1 text-secondary w-100 desc" id="branch_' . $branch_name . '_desc_' . $branch_of_id . '" disabled required style="background: transparent; border: none; outline: none">
                                                                        </div>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between align-items-center gap-1" id="taskContainer_' . $branch_of_id . '_branch_' . $branch_name . '">
                                                                        <button type="button" class="btn btn-sm btn-primary rename" id="taskButton_' . $branch_of_id . '_branch_' . $branch_name . '" onclick="renameTask(' . $branch_of_id . ', \'' . addslashes($branch_name) . '\')"><i class="bi bi-pencil-square" data-bs-toggle="tooltip" title="Rename Task"></i></button>
                                                                        <button type="button" class="btn btn-sm btn-danger remove-task" id="removeTaskButton_' . $branch_of_id . '_branch_' . $branch_name . '" data-id="' . $branch_of_id . '"><i class="bi bi-trash" data-bs-toggle="tooltip" title="Remove Task"></i></button>
                                                                        <div class="dropdown">
                                                                            <button type="button" class="btn btn-sm btn-secondary move-task" id="moveButton_' . $branch_of_id . '_branch_' . $branch_name . '" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                <i class="bi bi-arrows-move" data-bs-toggle="tooltip" title="Move task"></i>
                                                                            </button>
                                                                            <ul class="dropdown-menu">';

                                                        $departments = $conn->prepare("SELECT DISTINCT user_id, supervisor, department FROM tasks WHERE department != :department ORDER BY department");
                                                        $departments->bindParam(":department", $task_department);
                                                        $departments->execute();

                                                        $fetchDepartments = $departments->fetchAll(PDO::FETCH_OBJ);

                                                        if ($fetchDepartments) {
                                                            echo '<li><small class="dropdown-header fw-semibold">Move task to</small></li>';
                                                            foreach ($fetchDepartments as $depart) {
                                                                $dpt_user_id = $depart->user_id;
                                                                $dpt_supervisor = $depart->supervisor;
                                                                $dpt = $depart->department;

                                                                echo '<li><a class="dropdown-item move" href="#" data-id="' . $branch_id . '" data-transfer-to="' . $dpt_user_id . '" data-department="' . $dpt . '" data-supervisor="' . $dpt_supervisor . '">' . $dpt . '</a></li>';
                                                            }
                                                        } else {
                                                            echo '<li><a class="dropdown-item" href="#" disabled>No available department</a></li>';
                                                        }

                                                        echo '</ul></div></div>
                                                        
                                                                </form>
                                                            </li>
                                                        </ul>';

                                                        try {
                                                            if (!empty($task_prqDept)) {
                                                                $deptTask = explode(",", $task_prqDept);

                                                                $task_id_container = [];
                                                                if (is_array($deptTask)) {
                                                                    $placeholders = implode(',', array_map(function ($key) {
                                                                        return ':user_id_' . $key;
                                                                    }, array_keys($deptTask)));

                                                                    $branch_task_id = explode(",", $task_prq ?? "");

                                                                    foreach ($branch_task_id as $task_id) {
                                                                        $task_id_container[] = $task_id;
                                                                    }
                                                                    echo '<div class="ms-5 my-1">';
                                                                    echo '<h6 class="fw-semibold text-danger-emphasis">Prerequisites:</h6>';
                                                                    echo '<ul class="list-group list-group-flush list-group-numbered">';
                                                                    foreach ($task_id_container as $id) {

                                                                        $task = $conn->prepare("SELECT id, user_id, tasks FROM tasks WHERE id = :id");
                                                                        $task->bindParam(":id", $id);
                                                                        $task->execute();

                                                                        $fetchTask = $task->fetchAll(PDO::FETCH_OBJ);

                                                                        if ($fetchTask) {
                                                                            foreach ($fetchTask as $taskItem) {
                                                                                echo '<li class="list-group-item d-flex align-items-center">
                                                                                    <div class="d-flex justify-content-between align-items-start gap-1 w-100"> 
                                                                                        <div class="w-100 me-2">
                                                                                            <div class="ms-1 fw-semibold text-secondary-emphasis p-1 rounded-1">' . $taskItem->tasks . '</div>
                                                                                        </div>
                                                                                        <div class="d-flex gap-1"">
                                                                                            <button type="button" class="btn btn-sm btn-danger remove" data-id="' . $taskItem->id . '" data-user="' . $branch_user_id . '" data-task="' . $branch_of_id . '"><i class="bi bi-trash" data-bs-toggle="tooltip" title="Remove Prerequisite"></i></button>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>';
                                                                            }
                                                                        }
                                                                    }
                                                                    echo '</div>';
                                                                    echo '</ul>';
                                                                }
                                                            }
                                                        } catch (PDOException $e) {
                                                            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                        }
                                                    }
                                                } else {
                                                    echo '<li class="list-group-item">
                                                    <h5 class="fw-semibold text-secondary">No tasks has been added.</h5>
                                                    </li>';
                                                }
                                                echo '</ul>';
                                            }
                                        } else {
                                            echo '<ul class="list-group list-group-flush">
                                            <li class="list-group-item"><h5 class="fw-semibold text-secondary">No task assigned yet.</h5></li>
                                        </ul>';
                                        }
                                    } catch (PDOException $e) {
                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </section>

    <!-- JQUERY -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- BOOTSTRAP -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- ALERTS -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <script src="js/sidebar.js"></script>
    <script src="js/time.js"></script>
    <!-- UPDATE ADMIN PASSWORD -->
    <script src="js/superUpdate.js"></script>
    <!-- ADD VIEWER FORM -->
    <script src="js/addViewerForm.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <!-- RENAME TASK -->
    <script src="js/renameTask.js"></script>
    <!-- MOVE TASK -->
    <script src="js/move_task.js"></script>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="js/checkInternetConnection.js"></script>

    <!-- CUSTOM SCRIPTS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            let addPrqEnabled = false;

            function toggleTaskButtons() {
                const taskInput = document.getElementById('task');
                const addPrqButton = document.getElementById('addPrerequisite');
                const saveButton = document.getElementById('taskSubmitBtn');
                const descInput = document.getElementById('description');

                const prerequisiteCheckboxes = document.querySelectorAll('input[name="prerequisite[]"]');

                let hasUncheckedCheckbox = Array.from(prerequisiteCheckboxes).some(checkbox => !checkbox.checked);

                // if (taskInput.value.trim() !== "" && descInput.value.trim() !== "" && !hasUncheckedCheckbox) {
                if (taskInput.value.trim() !== "" && descInput.value.trim() !== "") {
                    if (addPrqButton && !addPrqEnabled) {
                        addPrqButton.disabled = false;
                        addPrqEnabled = true
                    }
                    saveButton.disabled = false;
                } else {
                    if (addPrqButton) {
                        addPrqButton.disabled = true;
                    }
                    saveButton.disabled = true;
                }
                if (prerequisiteCheckboxes) {
                    if (hasUncheckedCheckbox) {
                        saveButton.disabled = true
                    }
                }

            }

            function setupTaskInputHandling() {
                const taskInput = document.getElementById('task');
                const addPrqButton = document.getElementById('addPrerequisite');
                const descInput = document.getElementById('description');

                // Add event listeners to task and description inputs
                if (taskInput) {
                    taskInput.addEventListener("input", toggleTaskButtons);
                }
                if (descInput) {
                    descInput.addEventListener("input", toggleTaskButtons);
                }
            }

            function setupAddPrerequisiteHandling() {
                const addPrqButton = document.getElementById('addPrerequisite');
                const taskContainer = document.getElementById('taskContainer');
                const taskSubmitButton = document.getElementById('taskSubmitBtn'); // Get the submit button
                let deptContainer = []; // Store department data
                let addButtonClicked = false; // Track if the add button was clicked
                let prqTitle, taskListsContainer, taskItemContainer, removeButton, trashIcon;

                const branch = document.getElementById("branch");
                branchValue = branch.value;

                if (addPrqButton) {
                    addPrqButton.addEventListener("click", function(event) {
                        event.preventDefault();

                        addPrqButton.disabled = true;
                        addButtonClicked = true;

                        taskSubmitButton.disabled = true;

                        // Create the title and task list container
                        prqTitle = document.createElement("label");
                        prqTitle.classList.add("fw-semibold", "mt-2");
                        prqTitle.innerHTML = "Prerequisite <span class='text-danger'>*</span>";

                        taskListsContainer = document.createElement("div");
                        taskListsContainer.classList.add("d-flex", "flex-column", "gap-1", "mt-2");

                        taskItemContainer = document.createElement("div");

                        taskListsContainer.appendChild(taskItemContainer);
                        taskContainer.appendChild(prqTitle);
                        taskContainer.appendChild(taskListsContainer);

                        trashIcon = document.createElement("i");
                        trashIcon.classList.add("bi", "bi-trash3");

                        // Add a Remove button to remove the content
                        removeButton = document.createElement("button");
                        removeButton.classList.add("btn", "btn-danger", "mt-2", "btn-sm", "float-end"); // Button with margin on top
                        // Add Bootstrap tooltip
                        removeButton.setAttribute("data-bs-toggle", "tooltip");
                        removeButton.setAttribute("title", "Remove Prerequisite");
                        removeButton.appendChild(trashIcon);

                        // Add event listener to remove button
                        removeButton.addEventListener("click", function(event) {
                            event.preventDefault();
                            removeAddedContent();
                        });

                        // Place the Remove button above the checkbox section
                        taskContainer.insertBefore(removeButton, taskListsContainer);

                        // Fetch departments from the API
                        fetch('api/fetchDept.php?department=<?php echo $person_region ?>&branch=' + encodeURIComponent(branchValue))
                            .then(res => res.text()).then(text => {
                                console.log("Raw response:", text);
                                return JSON.parse(text);
                            })
                            .then(data => {
                                if (data.error) {
                                    throw new Error(data.error);
                                }

                                deptContainer = data.options; // Store the departments in deptContainer

                                // Clear previous departments if any
                                taskItemContainer.innerHTML = '';

                                // If no departments are available, show a message
                                if (deptContainer.length === 0) {
                                    const noDeptLabel = document.createElement("span");
                                    noDeptLabel.textContent = 'No Available Department';
                                    taskItemContainer.appendChild(noDeptLabel);
                                } else {
                                    deptContainer.forEach(deptData => {
                                        // Create a checkbox for each department
                                        const deptCheckboxWrapper = document.createElement("div");
                                        deptCheckboxWrapper.classList.add("form-check", "ps-3", "ms-3"); // Add padding for indentation

                                        const deptCheckbox = document.createElement("input");
                                        deptCheckbox.type = "checkbox";
                                        deptCheckbox.name = "prerequisiteDept[]"
                                        deptCheckbox.classList.add("form-check-input");
                                        deptCheckbox.id = `dept-${deptData.user_id}`;
                                        deptCheckbox.value = deptData.user_id;

                                        const deptLabel = document.createElement("label");
                                        deptLabel.classList.add("form-check-label");
                                        deptLabel.setAttribute("for", `dept-${deptData.user_id}`);
                                        deptLabel.textContent = deptData.region;

                                        deptCheckboxWrapper.appendChild(deptCheckbox);
                                        deptCheckboxWrapper.appendChild(deptLabel);
                                        taskItemContainer.appendChild(deptCheckboxWrapper);

                                        // ORIGINAL
                                        deptCheckbox.addEventListener('change', function() {
                                            const taskWrapper = deptCheckboxWrapper.querySelector(".tasks-wrapper");
                                            const deptTasksCheckboxes = taskWrapper ? taskWrapper.querySelectorAll('input[type="checkbox"]') : [];

                                            if (deptCheckbox.checked) {
                                                // Automatically check the first task checkbox if there are any tasks
                                                if (deptTasksCheckboxes.length > 0) {
                                                    deptTasksCheckboxes[0].checked = true;
                                                }
                                            } else {
                                                // Uncheck all task checkboxes when department is unchecked
                                                deptTasksCheckboxes.forEach(taskCheckbox => {
                                                    taskCheckbox.checked = false;
                                                });
                                                taskSubmitButton.disabled = true
                                            }

                                            // Fetch and display tasks for this department
                                            if (deptCheckbox.checked) {
                                                fetchTasksForDepartment(deptData.user_id, deptData.region, deptCheckboxWrapper);
                                            } else {
                                                // Clear tasks if department checkbox is unchecked
                                                if (taskWrapper) {
                                                    taskWrapper.innerHTML = ''; // Clear tasks
                                                }
                                            }
                                            toggleSubmitButton();
                                        });

                                    });
                                }
                            })
                            .catch(error => {
                                console.error("Error fetching departments: ", error);
                                addPrqButton.disabled = false;
                            });
                    });
                }

                // Function to fetch tasks for the selected department
                function fetchTasksForDepartment(userId, department, deptWrapper) {
                    fetch(`api/fetchTasks.php?user_id=${userId}&department=${department}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error("Failed to fetch tasks for this department");
                            }
                            return response.json();
                        })
                        .then(taskData => {
                            if (taskData.error) {
                                throw new Error(taskData.error);
                            }

                            const tasks = taskData.tasks;
                            let tasksWrapper = deptWrapper.querySelector(".tasks-wrapper");

                            // Create tasks wrapper if not exists
                            if (!tasksWrapper) {
                                tasksWrapper = document.createElement("div");
                                tasksWrapper.classList.add("tasks-wrapper", "mt-2", "ps-4"); // Add padding for indentation
                                deptWrapper.appendChild(tasksWrapper);
                            }

                            tasksWrapper.innerHTML = ''; // Clear previous tasks if any

                            if (tasks.length === 0) {
                                const noTasksLabel = document.createElement("span");
                                noTasksLabel.textContent = "No tasks available for this department.";
                                tasksWrapper.appendChild(noTasksLabel);
                            } else {
                                tasks.forEach((deptTasks, index) => {
                                    const taskItemCheckbox = document.createElement("input");
                                    taskItemCheckbox.type = "checkbox";
                                    taskItemCheckbox.classList.add("form-check-input");
                                    taskItemCheckbox.id = deptTasks.id;
                                    taskItemCheckbox.value = deptTasks.id;
                                    taskItemCheckbox.name = "prerequisite[]";

                                    const taskItemLabel = document.createElement("label");
                                    taskItemLabel.textContent = deptTasks.tasks;
                                    taskItemLabel.classList.add("ms-1");
                                    taskItemLabel.setAttribute("for", `${deptTasks.id}`);

                                    const inlineWrapper = document.createElement("div");
                                    inlineWrapper.classList.add("d-flex", "align-items-baseline");
                                    inlineWrapper.appendChild(taskItemCheckbox);
                                    inlineWrapper.appendChild(taskItemLabel);

                                    tasksWrapper.appendChild(inlineWrapper);

                                    // Add event listener to track task checkbox state
                                    taskItemCheckbox.addEventListener('change', function() {
                                        toggleSubmitButton();
                                    });

                                    // Automatically check the first checkbox if it's the first task
                                    if (index === 0) {
                                        taskItemCheckbox.checked = true;
                                        taskSubmitButton.disabled = false
                                    }
                                    taskItemCheckbox.addEventListener("change", function() {
                                        if (taskItemCheckbox.checked) {
                                            toggleSubmitButton();
                                        } else {
                                            toggleSubmitButton();
                                        }
                                    })
                                });
                            }
                            // toggleSubmitButton();
                        })
                        .catch(error => {
                            console.error("Error fetching tasks: ", error);
                        });
                }

                function toggleSubmitButton() {
                    // Select all department checkboxes (parent checkboxes)
                    const deptCheckboxes = document.querySelectorAll('.form-check input[type="checkbox"]');
                    const branch = document.getElementById("branch");
                    const taskSubmitButton = document.getElementById("taskSubmitBtn")

                    let isSubmitEnabled = true; // Assume submit is enabled unless proven otherwise

                    // Iterate over each parent checkbox
                    Array.from(deptCheckboxes).forEach(deptCheckbox => {
                        // Only check checked parent checkboxes
                        if (deptCheckbox.checked) {
                            // Find the nested task checkboxes for this department
                            const taskWrapper = deptCheckbox.closest('.form-check').querySelector('.tasks-wrapper');

                            if (taskWrapper) {
                                const taskCheckboxes = taskWrapper.querySelectorAll('input[type="checkbox"]');

                                // Check if there are no checked nested checkboxes
                                const isAnyTaskChecked = Array.from(taskCheckboxes).some(taskCheckbox => taskCheckbox.checked);

                                if (!isAnyTaskChecked) {
                                    // If a parent is checked but has no checked nested checkbox, disable submit
                                    isSubmitEnabled = false;
                                }
                                // if (taskSubmitButton) {
                                taskSubmitButton.disabled = !isSubmitEnabled
                                // }
                            }
                        }
                    });
                    branch.addEventListener("change", function() {
                        if (branch.value.trim() !== "") {
                            taskSubmitButton.disabled = isSubmitEnabled;
                        } else {
                            taskSubmitButton.disabled = !isSubmitEnabled;
                        }
                    })
                }

                // Function to remove added content and reset button states
                function removeAddedContent() {
                    // Remove the created content (checkboxes and task lists)
                    if (prqTitle) prqTitle.remove();
                    if (taskListsContainer) taskListsContainer.remove();

                    // Remove the "Remove Prerequisite" button
                    if (removeButton) removeButton.remove();

                    const task = document.getElementById("task");
                    const desc = document.getElementById("description");

                    if (task.value.trim() == "" || desc.value.trim() == "") {
                        addPrqButton.disabled = true;
                        addButtonClicked = true;
                        taskSubmitButton.disabled = true;
                    } else {
                        addPrqButton.disabled = false;
                        addButtonClicked = false;
                        taskSubmitButton.disabled = false;
                    }
                }
                toggleSubmitButton();
            }

            setupTaskInputHandling();
            setupAddPrerequisiteHandling();

            function removePrq() {
                const removePrqButton = document.getElementById("removePrq_");
                if (removePrqButton) {
                    removePrqButton.addEventListener("click", function() {
                        const prqContainer = document.querySelector("div[id^='removePrqContainer_']");

                        if (prqContainer) {
                            prqContainer.classList.add("d-none");
                        } else {
                            console.error("No button with id starting with 'removeDept_' was found.");
                        }
                    })
                }
            }
            removePrq();

            // ADD TASK
            $("#deptTask").submit(function(e) {
                e.preventDefault();

                const addTask = $(this).serialize();
                const submitBtn = document.getElementById("taskSubmitBtn");

                if (submitBtn) {
                    submitBtn.disabled = true
                }

                $.ajax({
                    type: "POST",
                    url: "function/addDeptTasks.php",
                    data: addTask,
                    success: function(response) {
                        switch (response) {
                            case "added":
                                Swal.fire({
                                    icon: "success",
                                    iconColor: "#28a745",
                                    title: "Tasks Added Successfully",
                                    text: "Task has been set up",
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                    customClass: {
                                        popup: 'small-alert',
                                        title: 'small-title',
                                        content: 'small-content'
                                    }
                                }).then(() => {
                                    location.reload();
                                })
                                break;
                            case "exists":
                                Swal.fire({
                                    icon: "error",
                                    title: "Tasks already exists",
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                    customClass: {
                                        popup: 'small-alert',
                                        title: 'small-title',
                                        content: 'small-content'
                                    }
                                }).then(() => {
                                    location.reload();
                                })
                                break;
                            default:
                                Swal.fire({
                                    icon: "error",
                                    title: "Something went wrong.",
                                    text: "Please try again.",
                                    confirmButtonText: "Try again",
                                    confirmButtonColor: "#d33",
                                }).then(() => {
                                    location.reload();
                                })
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: "error",
                            title: "Request Failed",
                            text: "There was an error processing your request. Please try again later.",
                            confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            location.reload();
                        });
                    }
                })
            })

            const showChkbox = document.getElementById("show");

            showChkbox.addEventListener("click", show);

            function show() {
                var pass = document.getElementsByClassName("pass-field");
                for (i = 0; i < pass.length; i++) {
                    if (pass[i].type === "password") {
                        pass[i].type = "text";
                    } else {
                        pass[i].type = "password";
                    }
                }
            }

            // Get the form, all input fields, and the submit button
            const form = document.getElementById("updateSuperAccount");
            const inputs = form.querySelectorAll("input");
            const saveBtn = document.getElementById("save");

            // Function to check if all input fields are filled
            function checkForm() {
                let allFilled = true;

                // Loop through all input fields
                inputs.forEach(input => {
                    // Check if the input field is empty
                    if (input.value.trim() === "") {
                        allFilled = false;
                    }
                });

                // Enable/Disable the submit button based on allFilled
                saveBtn.disabled = !allFilled;
            }

            // Add event listener to all input fields to call checkForm on 'input' event
            inputs.forEach(input => {
                input.addEventListener('input', checkForm);
            });

            // Initial check to disable the submit button if inputs are empty
            checkForm();

            // FORMATTING VIEWERS INPUT
            document.getElementById('viewer').addEventListener('input', function(e) {
                // Convert the input to uppercase
                e.target.value = e.target.value.toUpperCase();

                // Allow only uppercase letters and spaces, replace any other character
                e.target.value = e.target.value.replace(/[^A-Z\s]/g, '');
            });

            // REMOVE PREREQUISITE
            $('.remove').click(function(e) {
                e.preventDefault();

                var task_id = $(this).attr('data-id');
                var user_id = $(this).attr('data-user');
                var task = $(this).attr('data-task');

                Swal.fire({
                    title: 'Remove this prerequisite?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, remove it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "GET",
                            url: "function/removePrq.php",
                            data: {
                                id: task_id,
                                user_id: user_id,
                                task: task
                            },
                            success: function(response) {
                                switch (response) {
                                    case "removed":
                                        Swal.fire({
                                            icon: "success",
                                            iconColor: "#28a745",
                                            title: "Removed Successfully!",
                                            text: "Prerequisite has been removed",
                                            timer: 2000,
                                            timerProgressBar: true,
                                            showConfirmButton: false,
                                            customClass: {
                                                popup: 'small-alert',
                                                title: 'small-title',
                                                content: 'small-content'
                                            }
                                        }).then(() => {
                                            location.reload();
                                        })
                                        break;
                                    case "error":
                                        Swal.fire({
                                            icon: "error",
                                            title: "Error Removing Prerequisite",
                                            text: "Please try again.",
                                            confirmButtonText: "Try again",
                                            confirmButtonColor: "#d33",
                                        }).then(() => {
                                            location.reload();
                                        })
                                        break;
                                    default:
                                        Swal.fire({
                                            icon: "error",
                                            title: response,
                                            text: response,
                                            confirmButtonText: "Try again",
                                            confirmButtonColor: "#d33",
                                        }).then(() => {
                                            location.reload();
                                        })
                                }
                            },
                            error: function(xhr, status, error) {
                                Swal.fire({
                                    icon: "error",
                                    title: "Request Failed",
                                    text: "There was an error processing your request. Please try again later.",
                                    confirmButtonText: "Try again",
                                    confirmButtonColor: "#d33",
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        })
                    }
                })
            })

            // REMOVE TASK
            $('.remove-task').click(function(e) {
                e.preventDefault();

                var task_id = $(this).attr('data-id');

                Swal.fire({
                    title: 'Remove this task?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, remove it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "GET",
                            url: "function/removeTask.php",
                            data: {
                                id: task_id
                            },
                            success: function(res) {
                                switch (res) {
                                    case "removed":
                                        Swal.fire({
                                            icon: "success",
                                            iconColor: "#28a745",
                                            title: "Removed Successfully!",
                                            text: "Task has been removed",
                                            timer: 2000,
                                            timerProgressBar: true,
                                            showConfirmButton: false,
                                            customClass: {
                                                popup: 'small-alert',
                                                title: 'small-title',
                                                content: 'small-content'
                                            }
                                        }).then(() => {
                                            location.reload();
                                        })
                                        break;
                                    case "error":
                                        Swal.fire({
                                            icon: "error",
                                            title: "Error Removing Task",
                                            text: "Please try again",
                                            confirmButtonText: "Try again",
                                            confirmButtonColor: "#d33",
                                        }).then(() => {
                                            location.reload();
                                        })
                                        break;
                                    default:
                                        Swal.fire({
                                            icon: "error",
                                            title: res,
                                            text: res,
                                            confirmButtonText: "Try again",
                                            confirmButtonColor: "#d33",
                                        }).then(() => {
                                            location.reload();
                                        })

                                }
                            },
                            error: function(xhr, status, error) {
                                Swal.fire({
                                    icon: "error",
                                    title: "Request Failed",
                                    text: "There was an error processing your request. Please try again later.",
                                    confirmButtonText: "Try again",
                                    confirmButtonColor: "#d33",
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        })
                    }
                })
            })
        })
    </script>
</body>

</html>