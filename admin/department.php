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
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="settings.php">
                            <i class="ms-3 bi bi-gear-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Settings</span>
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
                <div class="ms-2 mt-3 mt-md-0">
                    <small style="font-weight: 400; font-size: .7rem; color: darkgrey">BPHUB Version 1.0</small>
                </div>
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
                                                                $taskPrq = (string) $taskPrq;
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
                                                                        $placeholders[] = ":id$index";  // Use :id0, :id1, etc., as placeholders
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
                                                                <form id="updateTaskForm_branch_' . $branch_name . '_' . $branch_of_id . '" method="post" class="d-flex align-items-center w-100 updateTaskForm">
                                                                    • <input type="text" value="' . $branch_tasks . '" name="taskInput" class="text-start text-dark me-auto ms-1 me-1 p-1 w-100 task fw-semibold" required id="branch_' . $branch_name . '_task_' . $branch_of_id . '" disabled style="background: transparent; border: none; outline: none">
                                                                    <div class="d-flex justify-content-between align-items-center gap-1" id="taskContainer_' . $branch_of_id . '_branch_' . $branch_name . '">
                                                                        <button type="button" class="btn btn-sm btn-primary rename" id="taskButton_' . $branch_of_id . '_branch_' . $branch_name . '" onclick="renameTask(' . $branch_of_id . ', \'' . addslashes($branch_name) . '\')"><i class="bi bi-pencil-square" data-bs-toggle="tooltip" title="Rename Task"></i></button>
                                                                        <button type="button" class="btn btn-sm btn-danger remove-task" data-id="' . $branch_of_id . '"><i class="bi bi-trash" data-bs-toggle="tooltip" title="Remove Task"></i></button>
                                                                        <div class="dropdown">
                                                                            <button type="button" class="btn btn-sm btn-secondary move-task" data-bs-toggle="dropdown" aria-expanded="false">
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

                                                                echo '<li>
                                                                                                        <a class="dropdown-item move" href="#" data-id="' . $branch_id . '" data-transfer-to="' . $dpt_user_id . '" data-department="' . $dpt . '" data-supervisor="' . $dpt_supervisor . '">' . $dpt . '</a>
                                                                                                        </li>';
                                                            }
                                                        } else {
                                                            echo '<li><a class="dropdown-item" href="#" disabled>No available department</a></li>';
                                                        }

                                                        echo '</ul>
                                                        
                                                        </div>   
                                                                    </div>
                                                                </form>
                                                            </li>
                                                            <small class="text-secondary">Description: ' . $task_description . '</small>
                                                        </ul>';

                                                        try {
                                                            if (!empty($task_prqDept)) {
                                                                $deptTask = explode(",", $task_prqDept);

                                                                $task_id_container = [];
                                                                if (is_array($deptTask)) {
                                                                    // Generate named placeholders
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
                                            <li class="list-group-item"><h5 class="fw-semibold text-secondary">No prerequisite for tasks.</h5></li>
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
    <script src="dist/chart.umd.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <!-- RENAME TASK -->
    <script src="js/renameTask.js"></script>
    <!-- MOVE TASK -->
    <script src="js/move_task.js"></script>
    <!-- UPDATE ADMIN PASSWORD -->
    <script src="js/adminUpdatePassword.js"></script>

    <!-- CUSTOM SCRIPTS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
                                            text: "Prerequisite has been removed.",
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