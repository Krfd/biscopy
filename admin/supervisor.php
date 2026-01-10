<?php

include("super_config.php");

$viewerKey = bin2hex(random_bytes(128));
$viewerToken = hash_hmac('sha256', "For new viewer", $viewerKey);

if (!isset($_GET['user_id'])) {
    header("location: super_config.php?logout=true");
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
    </style>

    <title><?php echo $person_region . ' - ' . $person_name ?></title>
</head>

<?php

$totalBranch = $conn->prepare("SELECT MIN(id) AS id, MIN(department) AS department, MIN(created) AS created FROM tasks WHERE user_id = :user_id AND department = :department GROUP BY department ORDER BY id");
$totalBranch->bindParam(":user_id", $person_id);
$totalBranch->bindParam(":department", $person_region);
$totalBranch->execute();

$fetchTotalBranch = $totalBranch->fetchAll(PDO::FETCH_OBJ);

?>

<body class="overall-progress">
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
                <form method="post" id="addViewerForm">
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
    <!-- NEW SUPER ADMIN -->
    <div class="modal fade p-4 py-md-5"
        tabindex="-1"
        role="dialog"
        id="addSuperAdmin">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow">
                <form action="" method="post" id="addSuperAdminForm">
                    <div class="modal-body p-4 text-center">
                        <h5 class="mb-0 fw-semibold">Create Admin</h5>
                    </div>
                    <div class="px-5 mx-auto mb-3">
                        <input type="text" name="admin" id="admin" placeholder="Enter name" class="form-control" maxlength="20" required>
                    </div>
                    <div class="modal-footer flex-nowrap p-0">
                        <button
                            type="submit"
                            name="addAdminBtn"
                            id="addAdminBtn"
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

    <?php

    $tasksLists = $conn->prepare("SELECT id, user_id, tasks, branch_category, prq, description, duration FROM tasks ORDER BY id DESC");
    $tasksLists->execute();

    $getTasks = $tasksLists->fetchAll(PDO::FETCH_OBJ);

    if ($getTasks) {
        foreach ($getTasks as $item) {

            $tId = $item->id;
            $tTaskUserId = $item->user_id;
            $tTask = $item->tasks;
            $tBranchStatus = $item->branch_category;
            $tPrq = $item->prq;
            $tDescription = $item->description;
            $tDuration = $item->duration;
    ?>
            <!-- UPDATE TASK -->
            <div class="modal fade p-4 py-md-5"
                tabindex="-1"
                role="dialog"
                id="task_<?php echo $tId; ?>_<?php echo $tTaskUserId ?>">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <form id="updateTask_<?php echo $tId ?>">
                            <div class="modal-body p-4">
                                <h5 class="mb-0 fw-semibold text-center">Update Task</h5>
                                <div class="mt-3">
                                    <div>
                                        <input type="hidden" name="taskId" value="<?php echo $tId ?>">
                                        <div>
                                            <h5 class="fw-semibold">TASK: </h5>
                                            <input type="text" class="form-control" name="taskUpdate" value="<?php echo $tTask ?>" required>
                                        </div>
                                        <div class="d-flex mt-3 gap-3 col-12">
                                            <div class="col-md-8">
                                                <h6 class="fw-semibold">Remarks:</h6>
                                                <input type="text" class="form-control" name="remarksUpdate" value="<?php echo $tDescription ?>" placeholder="Enter remarks here...">
                                            </div>
                                            <div class="col-md-4">
                                                <h6 class="fw-semibold">Category: </h6>
                                                <input type="text" class="form-control" name="branchCategory" value="<?php echo $tBranchStatus ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <h6 class="fw-semibold">Prerequisites: </h6>
                                            <div class="accordion" id="prerequisites">
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#prqList_<?php echo $tId ?>" aria-expanded="true" aria-controls="collapseOne">
                                                            Task: <?php echo $tTask ?>
                                                        </button>
                                                    </h2>
                                                    <!-- <div id="prqList_<?php echo $tId ?>" class="accordion-collapse collapse" data-bs-parent="prerequisites">
                                                        <div class="accordion-body">
                                                            <strong>Hello world</strong>
                                                        </div>
                                                    </div> -->

                                                </div>
                                            </div>
                                            <?php

                                            if (!empty($prq)) {
                                                $prqArray = explode(" ,", $prq);

                                                // echo 'PRQ: ' . $prqArray . "<br>";
                                                foreach ($prqArray as $prqItem) {
                                                    echo 'PRQ ITEM: ' . $prqItem . "<br>";
                                                }
                                            } else {
                                                echo 'No prerequisites for this task';
                                            }

                                            // PREREQUISITES

                                            ?>
                                        </div>
                                        <div class="d-flex gap-3 justify-content-between align-items-center mt-3">
                                            <div class="input-group w-50">
                                                <span class="input-group-text">Duration (Days):</span>
                                                <input type="number" value="<?php echo $tDuration ?>" min="3" name="durationUpdate" class="form-control" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    <?php
        }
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
                    <li class="nav-link rounded-3">
                        <a href="setting.php">
                            <i class="ms-3 bi bi-gear-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Settings</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#addViewer">
                            <i class="ms-3 bi bi-person-fill-add fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Viewer</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a type="button" data-bs-toggle="modal" data-bs-target="#addSuperAdmin">
                            <i class="ms-3 bi bi-person-fill-lock fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">New Super Admin</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="super_department.php">
                            <i class="ms-3 bi bi-people-fill fs-4 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Departments</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="super_departments.php" type="button">
                            <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Overall Tasks</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#update">
                            <i class="ms-3 bi bi-person-fill-gear fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Account</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="proposal_logs.php">
                            <i class="ms-3 bi bi-clock-fill fs-4 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Proposal Logs</span>
                        </a>
                    </li>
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
                <a href="super_department.php" class="text-decoration-none btn-link fw-semibold">DEPARTMENTS </a> • <a href="#" class="text-decoration-none fw-semibold"><?php echo $person_name ?></a>
            </div>
            <div class="d-flex flex-column mt-3 gap-3 px-3 px-md-0">
                <!-- LEFT COLUMN -->
                <div class="d-flex flex-column flex-lg-row gap-3 align-items-start">
                    <!-- PROFILE -->
                    <div class="card shadow-sm col-12 col-lg-auto">
                        <div class="card-body pt-3">
                            <div class="d-flex flex-column flex-md-row justify-content-start align-items-center ms-md-3 my-3 gap-3">
                                <a href="<?php echo $pp ?>" target="_blank" data-bs-toggle="tooltip" title="View Profile"><img src="<?php echo $pp ?>" alt="<?php echo $person_name ?>" class="object-fit-cover d-block mx-auto p-1 border border-primary border-3" style="border-radius: 100%; height: 100px; min-height: 100px; max-height: 100px; width: 100px"></a>
                                <div class="d-flex flex-column text-center text-md-start">
                                    <h2 class="d-block offcanvas-title fw-bold text-secondary-emphasis mt-1"><?php echo $person_name; ?></h2>
                                    <p>DEPARTMENT: <span class="fw-bold"><?php echo $person_region ?></span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card shadow-sm col-12 col-md">
                        <div class="card-body pt-3 mx-auto mx-md-0">
                            <h2 class="fw-bold text-primary-emphasis">Total Tasks</h2>
                            <div class="d-flex align-items-center mt-3">
                                <div class="bg-primary-subtle shadow-sm rounded-circle" style="padding: 10px 16px">
                                    <i class="bi bi-list-task fs-3 text-primary-emphasis"></i>
                                </div>
                                <div class="ps-3 counter-section">
                                    <?php

                                    $totalTask = $conn->prepare("SELECT COUNT(id) AS totalTask FROM tasks WHERE supervisor = :supervisor");
                                    $totalTask->bindParam(":supervisor", $person_name);
                                    $totalTask->execute();

                                    $total = $totalTask->fetch(PDO::FETCH_ASSOC);
                                    $total = $total['totalTask'] ?? 0;

                                    echo '<h3 class="fw-bold fs-1 counter text-primary-emphasis">' . $total . '</h3>';

                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card shadow-sm col-12 col-md">
                        <div class="card-body pt-3 mx-auto mx-md-0">
                            <h2 class="fw-bold text-success-emphasis">Completed</h2>
                            <div class="d-flex align-items-center mt-3">
                                <div class="bg-success-subtle shadow-sm rounded-circle" style="padding: 10px 16px">
                                    <i class="bi bi-card-checklist fs-3 text-success-emphasis"></i>
                                </div>
                                <div class="ps-3" id="counter-section">
                                    <?php

                                    try {
                                        $completed = $conn->prepare("SELECT COUNT(id) AS completed FROM branch_tasks WHERE status = 100 AND supervisor = :supervisor");
                                        $completed->bindParam(":supervisor", $person_name);
                                        $completed->execute();

                                        $completed = $completed->fetch(PDO::FETCH_ASSOC);
                                        $completed = $completed['completed'] ?? 0;

                                        echo '<h6 class="fw-bold fs-1 counter text-success-emphasis">' . $completed . '</h6>';
                                    } catch (PDOException $e) {
                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                    }

                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card shadow-sm col-12 col-md">
                        <div class="card-body pt-3 mx-auto mx-md-0">
                            <h2 class="fw-bold text-primary">In Progress</h2>
                            <div class="d-flex align-items-center mt-3">
                                <div class="bg-primary-subtle shadow-sm rounded-circle" style="padding: 10px 16px">
                                    <i class="bi bi-hourglass-split fs-3 text-primary"></i>
                                </div>
                                <div class="ps-3" id="counter-section">
                                    <?php

                                    try {
                                        $totalProcessing = $conn->prepare("SELECT COUNT(id) AS processing FROM branch_tasks WHERE supervisor = :supervisor AND status != 100");
                                        $totalProcessing->bindParam(":supervisor", $person_name);
                                        $totalProcessing->execute();

                                        $processing = $totalProcessing->fetch(PDO::FETCH_ASSOC);
                                        $processing = $processing['processing'] ?? 0;

                                        echo '<h6 class="fw-bold fs-1 counter text-primary">' . $processing . '</h6>';
                                    } catch (PDOException $e) {
                                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                    }

                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm col-12">
                    <div class="card-body">
                        <div id="overallLine" style="height: 300px; width: 100%"></div>
                    </div>
                </div>
                <!-- RIGHT COLUMN -->
                <div class="d-flex flex-column flex-column-reverse flex-lg-row gap-3 justify-content-center align-items-start mb-5">
                    <div class="col-12 col-lg-8 d-flex flex-column gap-3">
                        <div class="card shadow-sm">
                            <div class="card-body pt-3">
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
                                                    <div class="mt-3 d-flex flex-column flex-md-row gap-3 justify-content-start align-items-center">
                                                        <div class="d-flex gap-3 col align-items-center">
                                                            <label for="supervisor" class="fw-bold">Supervisor:</label>
                                                            <input type="text" name="supervisor" class="form-control w-auto" value="<?php echo $supervisor ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-between mt-3 align-items-center">
                                                        <div id="taskContainer" class="new w-100">
                                                            <div class="d-flex flex-column flex-md-row gap-md-3 mb-3">
                                                                <label class="fw-bold">Category:</label>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" name="category" id="branch" value="New Branch" checked>
                                                                    <label for="branch" class="form-check-label">New Branch</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" name="category" value="Transfer Branch" id="transferBranch">
                                                                    <label for="transferBranch" class="form-check-label">Transfer Branch</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" name="category" value="Transfer Warehouse" id="transferWarehouse">
                                                                    <label for="transferWarehouse" class="form-check-label">Transfer Warehouse</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" name="category" value="Warehouse" id="warehouse">
                                                                    <label for="warehouse" class="form-check-label">Warehouse</label>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex justify-content-between align-items-end">
                                                                <label for="task" class="fw-bold" id="createTaskLabel">Add Task <span class="text-danger">*</span></label>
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
                                                            <div class="d-flex flex-column flex-md-row gap-1 gap-md-3 mt-3">
                                                                <div class="col-md-8">
                                                                    <input type="text" class="form-control" name="description[]" id="description" placeholder="Enter Remarks" maxlength="100" minlength="10">
                                                                </div>
                                                                <div class="col mt-3 mt-md-0 d-flex gap-1 gap-3 align-items-center">
                                                                    <div class="input-group">
                                                                        <span class="input-group-text">Duration (Days):</span>
                                                                        <input type="number" value="3" min="3" name="duration" class="form-control" id="duration" required>
                                                                    </div>
                                                                </div>
                                                            </div>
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
                        </div>
                        <div class="card shadow-sm overall-progress">
                            <div class="container card-body mt-3">
                                <h2 class="fw-semibold">Tasks</h2>
                                <ul class="nav nav-underline" id="myTab" role="tablist">
                                    <li class="nav-item flex-fill" role="presentation"><a href="#new-branch" id="new-branch-tab" class="nav-link text-center active" data-bs-toggle="tab" role="tab" aria-controls="new-branch" aria-selected="true">New Branch</a></li>
                                    <li class="nav-item flex-fill" role="presentation"><a href="#transfer-branch" id="transfer-branch-tab" class="nav-link text-center" data-bs-toggle="tab" role="tab" aria-controls="transfer-branch" aria-selected="false">Transfer Branch</a></li>
                                    <li class="nav-item flex-fill" role="presentation"><a href="#transfer-warehouse" id="transfer-warehouse-tab" class="nav-link text-center" data-bs-toggle="tab" role="tab" aria-controls="transfer-warehouse" aria-selected="false">Transfer Warehouse</a></li>
                                    <li class="nav-item flex-fill" role="presentation"><a href="#transfer" id="transfer-tab" class="nav-link text-center" data-bs-toggle="tab" role="tab" aria-controls="transfer" aria-selected="false">Warehouse</a></li>
                                </ul>
                                <div class="container-fluid tab-content overall-progress" id="myTabContent">
                                    <!-- NEW BRANCH -->
                                    <div class="tab-pane active show fade" id="new-branch">
                                        <?php

                                        if ($fetchTotalBranch) {
                                            foreach ($fetchTotalBranch as $branchItem) {
                                                $branch_id = $branchItem->id;
                                                $branchDept = $branchItem->department;
                                                $branch_date = $branchItem->created;

                                                $created = date('M. j, Y', strtotime($branch_date));

                                                try {
                                                    $branchInfo = $conn->prepare("SELECT target_date, mnth, yr, regional_manager FROM form");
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

                                                echo '<div class="container my-3 px-0 d-flex flex-column gap-2">';

                                                $totalBranches = $conn->prepare("SELECT id, user_id, tasks, duration, prqDept, prq, status, description, created, modified, department
                                                            FROM (SELECT *, ROW_NUMBER() OVER (PARTITION BY tasks, department ORDER BY id) AS rn
                                                                FROM tasks WHERE user_id = :user_id
                                                                AND department = :department AND removed = 0
                                                                AND branch_category = 'New Branch'
                                                            ) AS sub WHERE rn = 1 ORDER BY tasks;");
                                                $totalBranches->bindParam(":user_id", $person_id);
                                                $totalBranches->bindParam(":department", $person_region);
                                                $totalBranches->execute();

                                                $fetchTotal = $totalBranches->fetchAll(PDO::FETCH_OBJ);

                                                if ($fetchTotal) {
                                                    foreach ($fetchTotal as $branchTasks) {
                                                        $task_id = $branchTasks->id;
                                                        $task_user_id = $branchTasks->user_id;
                                                        $tasks = $branchTasks->tasks;
                                                        $duration = $branchTasks->duration;
                                                        $taskPrqDept = $branchTasks->prqDept;
                                                        $taskPrq = $branchTasks->prq;
                                                        $taskStatus = $branchTasks->status;
                                                        $taskDescription = $branchTasks->description;
                                                        $taskCreated = $branchTasks->created;
                                                        $modified = $branchTasks->modified;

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

                                                        $branchModified = date("M. j, Y", strtotime($modified));

                                                        if ($taskStatus == 100) {
                                                            $contentBackground = "bg-success-subtle";
                                                        } else {
                                                            $contentBackground = "bg-light";
                                                        }

                                                        $NA = empty($taskPrqDept) || $taskPrqDept == "" ? '<span class="fw-semibold text-dark">N/A</span>' : '';

                                                        echo '<div class="rounded-1 px-3 py-3 shadow-sm ' . $contentBackground . '">
                                                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                                                                <a class="text-decoration-none"><h6 class="fw-semibold" style="cursor: pointer">' . $tasks . '</h6></a>
                                                                 <div class="dropdown dropstart" style="cursor: pointer">
                                                                    <button type="button" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="bi bi-three-dots"></i>
                                                                    </button>
                                                                    <ul class="dropdown-menu">
                                                                        <li>
                                                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#task_' . $task_id . '_' . $task_user_id . '">Edit</a>
                                                                        </li>
                                                                        <li>
                                                                            <a class="dropdown-item disabled" href="#">Remove</a>
                                                                        </li>
                                                                        <li>
                                                                            <a class="dropdown-item disabled" href="#">Something else here</a>
                                                                        </li>
                                                                    </ul>
                                                                 </div>
                                                            </div>
                                                            <div>
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small><span class="fw-bold">Remarks: </span>' . ((isset($taskDescription) && !empty($taskDescription)) ? $taskDescription : 'No Remarks') . '</small>
                                                            </div>
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small>Duration: ' . $duration . ' Day(s)</small>
                                                                <small class="fw-lighter text-end text-secondary">Modified: ' . $branchModified . '</small>
                                                            </div>
                                                        </div>';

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

                                                                $sql = "SELECT department, tasks, duration, status, description FROM tasks WHERE id IN ($placeholdersString)";

                                                                $selectPrq = $conn->prepare($sql);

                                                                foreach ($taskPrq as $index => $taskId) {
                                                                    $selectPrq->bindValue(":id$index", $taskId, PDO::PARAM_INT);
                                                                }

                                                                try {
                                                                    $selectPrq->execute();
                                                                } catch (PDOException $e) {
                                                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                                }

                                                                $fetchPrq = $selectPrq->fetchAll(PDO::FETCH_OBJ);

                                                                if ($fetchPrq) {
                                                                    echo '<strong class="fw-bold text-danger">Prerequisite(s): ' . $NA . '</strong>
                                                                    <ul class="list-group list-group-flush">';
                                                                    foreach ($fetchPrq as $prq) {
                                                                        $prqDept = $prq->department;
                                                                        $prqTask = $prq->tasks;
                                                                        $prqStatus = $prq->status;
                                                                        $prqDuration = $prq->duration;
                                                                        $prqRemarks = $prq->description;

                                                                        $background = $prqStatus == 100 ? "bg-success-subtle" : "bg-light";

                                                                        echo '
                                                                        <li class="list-group-item d-flex justify-content-between align-items-start ' . $background . '">
                                                                            <div class="ms-2 me-auto">
                                                                                <div>
                                                                                    <small class="fw-bold">' . $prqDept . ' - ' . $prqTask . '</small>
                                                                                    <br>
                                                                                    <small>Remarks: ' . (isset($prqRemarks) && !empty($prqRemarks) ? $prqRemarks : 'No Remarks') . '</small>
                                                                                    <br>
                                                                                    <small>Duration: ' . $prqDuration . ' Days</small>
                                                                                </div>
                                                                            </div>
                                                                        </li>';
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

                                                        echo '</div>';
                                                    }
                                                } else {
                                                    echo '<div class="p-2 bg-light rounded-1 shadow-sm">
                                                        <h5 class="fw-semibold text-secondary">No task for this category.</h5>
                                                    </div>';
                                                }
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '<div class="bg-light shadow-sm p-2 rounded-1 mt-3">
                                                    <h5 class="fw-semibold text-secondary">No tasks has been added.</h5>
                                                </div>';
                                        }
                                        ?>

                                    </div>
                                    <!-- TRANSFER BRANCH -->
                                    <div class="tab-pane fade" id="transfer-branch">
                                        <?php

                                        if ($fetchTotalBranch) {
                                            foreach ($fetchTotalBranch as $branchItem) {
                                                $branch_id = $branchItem->id;
                                                $branchDept = $branchItem->department;
                                                $branch_date = $branchItem->created;

                                                $created = date('M. j, Y', strtotime($branch_date));

                                                try {
                                                    $branchInfo = $conn->prepare("SELECT target_date, mnth, yr, regional_manager FROM form");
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

                                                echo '<div class="container my-3 px-0 d-flex flex-column gap-2">';

                                                $totalBranches = $conn->prepare("SELECT id, tasks, duration, prqDept, prq, status, description, created, modified, department
                                                            FROM (SELECT *, ROW_NUMBER() OVER (PARTITION BY tasks, department ORDER BY id) AS rn
                                                                FROM tasks WHERE user_id = :user_id
                                                                AND department = :department AND removed = 0
                                                                AND branch_category = 'Transfer Branch'
                                                            ) AS sub WHERE rn = 1 ORDER BY tasks");
                                                $totalBranches->bindParam(":user_id", $person_id);
                                                $totalBranches->bindParam(":department", $person_region);
                                                $totalBranches->execute();

                                                $fetchTotal = $totalBranches->fetchAll(PDO::FETCH_OBJ);

                                                if ($fetchTotal) {
                                                    foreach ($fetchTotal as $branchTasks) {
                                                        $task_id = $branchTasks->id;
                                                        $tasks = $branchTasks->tasks;
                                                        $duration = $branchTasks->duration;
                                                        $taskPrqDept = $branchTasks->prqDept;
                                                        $taskPrq = $branchTasks->prq;
                                                        $taskStatus = $branchTasks->status;
                                                        $taskDescription = $branchTasks->description;
                                                        $taskCreated = $branchTasks->created;
                                                        $modified = $branchTasks->modified;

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

                                                        $branchModified = date("M. j, Y", strtotime($modified));

                                                        if ($taskStatus == 100) {
                                                            $contentBackground = "bg-success-subtle";
                                                        } else {
                                                            $contentBackground = "bg-light";
                                                        }

                                                        $NA = empty($taskPrqDept) || $taskPrqDept == "" ? '<span class="fw-semibold text-dark">N/A</span>' : '';

                                                        echo '<div class="rounded-1 px-3 py-3 shadow-sm ' . $contentBackground . '">
                                                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                                                                <a class="text-decoration-none"><h6 class="fw-semibold" style="cursor: pointer">' . $tasks . '</h6></a>
                                                                <div class="dropdown dropstart" style="cursor: pointer">
                                                                    <button type="button" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="bi bi-three-dots"></i>
                                                                    </button>
                                                                    <ul class="dropdown-menu">
                                                                        <li>
                                                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#task_' . $task_id . '">Edit</a>
                                                                        </li>
                                                                        <li>
                                                                            <a class="dropdown-item disabled" href="#">Remove</a>
                                                                        </li>
                                                                        <li>
                                                                            <a class="dropdown-item disabled" href="#">Something else here</a>
                                                                        </li>
                                                                    </ul>
                                                                 </div>
                                                            </div>
                                                            <div>
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small><span class="fw-bold">Remarks: </span>' . ((isset($taskDescription) && !empty($taskDescription)) ? $taskDescription : 'No Remarks') . '</small>
                                                            </div>
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small>Duration: ' . $duration . ' Days</small>
                                                                <small class="fw-lighter text-end text-secondary">Modified: ' . $branchModified . '</small>
                                                            </div>
                                                        </div>';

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

                                                                $sql = "SELECT department, tasks, duration, status, description FROM tasks WHERE id IN ($placeholdersString)";

                                                                $selectPrq = $conn->prepare($sql);

                                                                foreach ($taskPrq as $index => $taskId) {
                                                                    $selectPrq->bindValue(":id$index", $taskId, PDO::PARAM_INT);
                                                                }

                                                                try {
                                                                    $selectPrq->execute();
                                                                } catch (PDOException $e) {
                                                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                                }

                                                                $fetchPrq = $selectPrq->fetchAll(PDO::FETCH_OBJ);

                                                                if ($fetchPrq) {
                                                                    echo '<strong class="fw-bold text-danger">Prerequisite: ' . $NA . '</strong>
                                                                    <ul class="list-group list-group-flush list-group-numbered">';
                                                                    foreach ($fetchPrq as $prq) {
                                                                        $prqDept = $prq->department;
                                                                        $prqTask = $prq->tasks;
                                                                        $prqStatus = $prq->status;
                                                                        $prqDuration = $prq->duration;
                                                                        $prqRemarks = $prq->description;

                                                                        $background = $prqStatus == 100 ? "bg-success-subtle" : "bg-light";

                                                                        echo '
                                                                        <li class="list-group-item d-flex justify-content-between align-items-start ' . $background . '">
                                                                            <div class="ms-2 me-auto">
                                                                                <div>
                                                                                    <small class="fw-bold">' . $prqDept . ' - ' . $prqTask . '</small>
                                                                                    <br>
                                                                                    <small>Remarks: ' . (isset($prqRemarks) && !empty($prqRemarks) ? $prqRemarks : 'No Remarks') . '</small>
                                                                                    <br>
                                                                                    <small>Duration: ' . $prqDuration . ' Days</small>
                                                                                </div>
                                                                            </div>
                                                                        </li>';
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

                                                        echo '</div>';
                                                    }
                                                } else {
                                                    echo '<div class="p-2 bg-light rounded-1 shadow-sm">
                                                <h5 class="fw-semibold text-secondary">No task for this category.</h5>
                                            </div>';
                                                }
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '<div class="bg-light shadow-sm p-2 rounded-1 mt-3">
                                                    <h5 class="fw-semibold text-secondary">No tasks has been added.</h5>
                                                </div>';
                                        }
                                        ?>
                                    </div>
                                    <!-- TRANSFER WAREHOUSE -->
                                    <div class="tab-pane fade" id="transfer-warehouse">
                                        <?php

                                        if ($fetchTotalBranch) {
                                            foreach ($fetchTotalBranch as $branchItem) {
                                                $branch_id = $branchItem->id;
                                                $branchDept = $branchItem->department;
                                                $branch_date = $branchItem->created;

                                                $created = date('M. j, Y', strtotime($branch_date));

                                                try {
                                                    $branchInfo = $conn->prepare("SELECT target_date, mnth, yr, regional_manager FROM form");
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

                                                echo '<div class="container my-3 px-0 d-flex flex-column gap-2">';

                                                $totalBranches = $conn->prepare("SELECT id, tasks, duration, prqDept, prq, status, description, created, modified, department
                                                            FROM (SELECT *, ROW_NUMBER() OVER (PARTITION BY tasks, department ORDER BY id) AS rn
                                                                FROM tasks WHERE user_id = :user_id
                                                                AND department = :department AND removed = 0
                                                                AND branch_category = 'Transfer Warehouse'
                                                            ) AS sub WHERE rn = 1 ORDER BY tasks");
                                                $totalBranches->bindParam(":user_id", $person_id);
                                                $totalBranches->bindParam(":department", $person_region);
                                                $totalBranches->execute();

                                                $fetchTotal = $totalBranches->fetchAll(PDO::FETCH_OBJ);

                                                if ($fetchTotal) {
                                                    foreach ($fetchTotal as $branchTasks) {
                                                        $task_id = $branchTasks->id;
                                                        $tasks = $branchTasks->tasks;
                                                        $duration = $branchTasks->duration;
                                                        $taskPrqDept = $branchTasks->prqDept;
                                                        $taskPrq = $branchTasks->prq;
                                                        $taskStatus = $branchTasks->status;
                                                        $taskDescription = $branchTasks->description;
                                                        $taskCreated = $branchTasks->created;
                                                        $modified = $branchTasks->modified;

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

                                                        $branchModified = date("M. j, Y", strtotime($modified));

                                                        if ($taskStatus == 100) {
                                                            $contentBackground = "bg-success-subtle";
                                                        } else {
                                                            $contentBackground = "bg-light";
                                                        }

                                                        $NA = empty($taskPrqDept) || $taskPrqDept == "" ? '<span class="fw-semibold text-dark">N/A</span>' : '';

                                                        echo '<div class="rounded-1 px-3 py-3 shadow-sm ' . $contentBackground . '">
                                                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                                                                <a class="text-decoration-none"><h6 class="fw-semibold" style="cursor: pointer">' . $tasks . '</h6></a>
                                                                <div class="dropdown dropstart" style="cursor: pointer">
                                                                    <button type="button" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="bi bi-three-dots"></i>
                                                                    </button>
                                                                    <ul class="dropdown-menu">
                                                                        <li>
                                                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#task_' . $task_id . '">Edit</a>
                                                                        </li>
                                                                        <li>
                                                                            <a class="dropdown-item disabled" href="#">Remove</a>
                                                                        </li>
                                                                        <li>
                                                                            <a class="dropdown-item disabled" href="#">Something else here</a>
                                                                        </li>
                                                                    </ul>
                                                                 </div>
                                                            </div>
                                                            <div>
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small><span class="fw-bold">Remarks: </span>' . ((isset($taskDescription) && !empty($taskDescription)) ? $taskDescription : 'No Remarks') . '</small>
                                                            </div>
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small>Duration: ' . $duration . ' Days</small>
                                                                <small class="fw-lighter text-end text-secondary">Modified: ' . $branchModified . '</small>
                                                            </div>
                                                        </div>';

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

                                                                $sql = "SELECT department, tasks, duration, status, description FROM tasks WHERE id IN ($placeholdersString)";

                                                                $selectPrq = $conn->prepare($sql);

                                                                foreach ($taskPrq as $index => $taskId) {
                                                                    $selectPrq->bindValue(":id$index", $taskId, PDO::PARAM_INT);
                                                                }

                                                                try {
                                                                    $selectPrq->execute();
                                                                } catch (PDOException $e) {
                                                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                                }

                                                                $fetchPrq = $selectPrq->fetchAll(PDO::FETCH_OBJ);

                                                                if ($fetchPrq) {
                                                                    echo '<strong class="fw-bold text-danger">Prerequisite: ' . $NA . '</strong>
                                                                    <ul class="list-group list-group-flush list-group-numbered">';
                                                                    foreach ($fetchPrq as $prq) {
                                                                        $prqDept = $prq->department;
                                                                        $prqTask = $prq->tasks;
                                                                        $prqStatus = $prq->status;
                                                                        $prqDuration = $prq->duration;
                                                                        $prqRemarks = $prq->description;

                                                                        $background = $prqStatus == 100 ? "bg-success-subtle" : "bg-light";

                                                                        echo '
                                                                        <li class="list-group-item d-flex justify-content-between align-items-start ' . $background . '">
                                                                            <div class="ms-2 me-auto">
                                                                                <div>
                                                                                    <small class="fw-bold">' . $prqDept . ' - ' . $prqTask . '</small>
                                                                                    <br>
                                                                                    <small>Remarks: ' . (isset($prqRemarks) && !empty($prqRemarks) ? $prqRemarks : 'No Remarks') . '</small>
                                                                                    <br>
                                                                                    <small>Duration: ' . $prqDuration . ' Days</small>
                                                                                </div>
                                                                            </div>
                                                                        </li>';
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

                                                        echo '</div>';
                                                    }
                                                } else {
                                                    echo '<div class="p-2 bg-light rounded-1 shadow-sm">
                                                <h5 class="fw-semibold text-secondary">No task for this category.</h5>
                                            </div>';
                                                }
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '<div class="bg-light shadow-sm p-2 rounded-1 mt-3">
                                                    <h5 class="fw-semibold text-secondary">No tasks has been added.</h5>
                                                </div>';
                                        }
                                        ?>
                                    </div>
                                    <!-- WAREHOUSE -->
                                    <div class="tab-pane fade" id="transfer">
                                        <?php

                                        if ($fetchTotalBranch) {
                                            foreach ($fetchTotalBranch as $branchItem) {
                                                $branch_id = $branchItem->id;
                                                $branchDept = $branchItem->department;
                                                $branch_date = $branchItem->created;

                                                $created = date('M. j, Y', strtotime($branch_date));

                                                try {
                                                    $branchInfo = $conn->prepare("SELECT target_date, mnth, yr, regional_manager FROM form");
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

                                                echo '<div class="container my-3 px-0 d-flex flex-column gap-2">';
                                                $totalBranches = $conn->prepare("SELECT id, tasks, duration, prqDept, prq, status, description, created, modified, department
                                                            FROM (SELECT *, ROW_NUMBER() OVER (PARTITION BY tasks, department ORDER BY id) AS rn
                                                                FROM tasks WHERE user_id = :user_id
                                                                AND department = :department AND removed = 0
                                                                AND branch_category = 'Warehouse'
                                                            ) AS sub WHERE rn = 1 ORDER BY tasks");
                                                $totalBranches->bindParam(":user_id", $person_id);
                                                $totalBranches->bindParam(":department", $person_region);
                                                $totalBranches->execute();

                                                $fetchTotal = $totalBranches->fetchAll(PDO::FETCH_OBJ);

                                                if ($fetchTotal) {
                                                    foreach ($fetchTotal as $branchTasks) {
                                                        $task_id = $branchTasks->id;
                                                        $tasks = $branchTasks->tasks;
                                                        $duration = $branchTasks->duration;
                                                        $taskPrqDept = $branchTasks->prqDept;
                                                        $taskPrq = $branchTasks->prq;
                                                        $taskStatus = $branchTasks->status;
                                                        $taskDescription = $branchTasks->description;
                                                        $taskCreated = $branchTasks->created;
                                                        $modified = $branchTasks->modified;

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

                                                        $branchModified = date("M. j, Y", strtotime($modified));

                                                        if ($taskStatus == 100) {
                                                            $contentBackground = "bg-success-subtle";
                                                        } else {
                                                            $contentBackground = "bg-light";
                                                        }

                                                        $NA = empty($taskPrqDept) || $taskPrqDept == "" ? '<span class="fw-semibold text-dark">N/A</span>' : '';

                                                        echo '<div class="rounded-1 px-3 py-3 shadow-sm ' . $contentBackground . '">
                                                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                                                                <a class="text-decoration-none"><h6 class="fw-semibold" style="cursor: pointer">' . $tasks . '</h6></a>
                                                                <div class="dropdown dropstart" style="cursor: pointer">
                                                                    <button type="button" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="bi bi-three-dots"></i>
                                                                    </button>
                                                                    <ul class="dropdown-menu">
                                                                        <li>
                                                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#task_' . $task_id . '">Edit</a>
                                                                        </li>
                                                                        <li>
                                                                            <a class="dropdown-item disabled" href="#">Remove</a>
                                                                        </li>
                                                                        <li>
                                                                            <a class="dropdown-item disabled" href="#">Something else here</a>
                                                                        </li>
                                                                    </ul>
                                                                 </div>
                                                            </div>
                                                            <div>
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small><span class="fw-bold">Remarks: </span>' . ((isset($taskDescription) && !empty($taskDescription)) ? $taskDescription : 'No Remarks') . '</small>
                                                            </div>
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small>Duration: ' . $duration . ' Days</small>
                                                                <small class="fw-lighter text-end text-secondary">Modified: ' . $branchModified . '</small>
                                                            </div>
                                                        </div>';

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

                                                                $sql = "SELECT department, tasks, duration, status, description FROM tasks WHERE id IN ($placeholdersString)";

                                                                $selectPrq = $conn->prepare($sql);

                                                                foreach ($taskPrq as $index => $taskId) {
                                                                    $selectPrq->bindValue(":id$index", $taskId, PDO::PARAM_INT);
                                                                }

                                                                try {
                                                                    $selectPrq->execute();
                                                                } catch (PDOException $e) {
                                                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                                }

                                                                $fetchPrq = $selectPrq->fetchAll(PDO::FETCH_OBJ);

                                                                if ($fetchPrq) {
                                                                    echo '<strong class="fw-bold text-danger">Prerequisite: ' . $NA . '</strong>
                                                                    <ul class="list-group list-group-flush list-group-numbered">';
                                                                    foreach ($fetchPrq as $prq) {
                                                                        $prqDept = $prq->department;
                                                                        $prqTask = $prq->tasks;
                                                                        $prqStatus = $prq->status;
                                                                        $prqDuration = $prq->duration;
                                                                        $prqRemarks = $prq->description;

                                                                        $background = $prqStatus == 100 ? "bg-success-subtle" : "bg-light";

                                                                        echo '
                                                                        <li class="list-group-item d-flex justify-content-between align-items-start ' . $background . '">
                                                                            <div class="ms-2 me-auto">
                                                                                <div>
                                                                                    <small class="fw-bold">' . $prqDept . ' - ' . $prqTask . '</small>
                                                                                    <br>
                                                                                    <small>Remarks: ' . (isset($prqRemarks) && !empty($prqRemarks) ? $prqRemarks : 'No Remarks') . '</small>
                                                                                    <br>
                                                                                    <small>Duration: ' . $prqDuration . ' Days</small>
                                                                                </div>
                                                                            </div>
                                                                        </li>';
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

                                                        echo '</div>';
                                                    }
                                                } else {
                                                    echo '<div class="p-2 bg-light rounded-1 shadow-sm">
                                                <h5 class="fw-semibold text-secondary">No task for this category.</h5>
                                            </div>';
                                                }
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '<div class="bg-light shadow-sm p-2 rounded-1 mt-3">
                                                    <h5 class="fw-semibold text-secondary">No tasks has been added.</h5>
                                                </div>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 card card-shadow pt-5">
                        <div id="overallBar" style="height: 290px; width: 100%"></div>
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
    <!-- ECHART -->
    <script src="../lib/echarts/echarts.min.js"></script>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="js/checkInternetConnection.js"></script>
    <!-- COUNTER -->
    <script src="js/counter.js"></script>
    <!-- ADD SUPER ADMIN FORM -->
    <script src="js/addAdminForm.js"></script>
    <script>
        const personRegion = "<?php echo $person_region; ?>";
    </script>
    <script src="js/taskSetup.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="./js/customLogoutAdmin.js"></script>
    <!-- CUSTOM SCRIPTS -->
    <script src="js/addTask.js"></script>
    <!-- <script src="js/deptAnalytics.js"></script> -->
    <!-- UPDATE TASK -->
    <script src="js/editTask.js"></script>

    <script>
        const dept_id = <?php echo json_encode($supervisorId); ?>;
        fetch("charts/overallBar.php?user_id=" + dept_id)
            .then((response) => response.json())
            .then((data) => {
                // console.log(`DEPT ID: ${dept_id}`)
                // console.log("Received Data:", data);

                if (!Array.isArray(data) || data.length === 0) {
                    renderEmptyPieChart("overallBar");
                    return;
                }

                const seriesData = data.map((branch) => ({
                    name: branch.branch,
                    value: branch.task_count,
                    percentage: branch.percentage,
                    average: branch.average_status,
                }));

                const chart = echarts.init(document.getElementById("overallBar"));

                const options = {
                    title: {
                        text: "Total Tasks by Branch",
                        left: "center",
                    },
                    tooltip: {
                        trigger: "item",
                        formatter: (params) =>
                            `${params.name}<br>` +
                            `Total Tasks: ${params.value}<br>` +
                            // `Percentage: ${params.data.percentage}%`,
                            `Average: ${params.data.average}%`,
                    },
                    series: [{
                        name: "Tasks by Branch",
                        type: "pie",
                        radius: ["40%", "70%"],
                        label: {
                            formatter: "{b}: {c} ({d}%)",
                        },
                        data: seriesData,
                    }, ],
                };

                chart.setOption(options);
                window.addEventListener("resize", () => chart.resize());
            })
            .catch((err) => {
                // console.error("Error:", err);
                renderEmptyPieChart("overallBar");
            });

        // Function to render an empty pie chart if no data is available
        function renderEmptyPieChart(chartId) {
            const chartDom = document.getElementById(chartId);
            if (!chartDom) return;

            const myChart = echarts.init(chartDom);

            const option = {
                title: {
                    text: "No Data Available",
                    left: "center",
                },
                tooltip: {
                    trigger: "item",
                    formatter: "{a} <br/>{b}: {c} ({d}%)",
                },
                series: [{
                    name: "No Data",
                    type: "pie",
                    radius: "50%",
                    data: [{
                        value: 0,
                        name: "No Data"
                    }],
                }, ],
            };

            myChart.setOption(option);
        }

        // LINE CHART
        fetch("charts/overallLine.php?user_id=" + dept_id)
            .then((res) => res.json())
            .then((data) => {
                if (!Array.isArray(data) || data.length === 0) {
                    renderEmptyLineChart("overallLine");
                    return;
                }

                const branches = data.map((d) => d.branch);
                const averages = data.map((d) => parseFloat(d.average_status));

                const chart = echarts.init(document.getElementById("overallLine"));

                const options = {
                    title: {
                        text: "Average Task Status by Branch",
                        left: "center"
                    },
                    tooltip: {
                        trigger: "axis",
                        formatter: (params) => {
                            const p = params[0];
                            return `${p.axisValue}<br>Average Status: ${p.data}%`;
                        },
                    },
                    xAxis: {
                        type: "category",
                        data: branches,
                        name: "Branch",
                    },
                    yAxis: {
                        type: "value",
                        name: "Average Status",
                        min: 0,
                        max: 100,
                    },
                    series: [{
                        name: "Average Status",
                        type: "line",
                        data: averages,
                        smooth: true,
                        label: {
                            show: true,
                            formatter: "{c}%"
                        },
                    }, ],
                };

                chart.setOption(options);
                window.addEventListener("resize", () => chart.resize());
            })
            .catch((err) => {
                console.error("Error:", err);
                renderEmptyLineChart("overallLine");
            });

        // Empty line chart function
        function renderEmptyLineChart(chartId) {
            const chartDom = document.getElementById(chartId);
            if (!chartDom) return;

            const myChart = echarts.init(chartDom);
            const option = {
                title: {
                    text: "No Data Available",
                    left: "center"
                },
                xAxis: {
                    type: "category",
                    data: []
                },
                yAxis: {
                    type: "value",
                    min: 0,
                    max: 100
                },
                series: [{
                    type: "line",
                    data: []
                }],
            };
            myChart.setOption(option);
        }


        // TASK SETUP
        // document.addEventListener("DOMContentLoaded", function() {
        //     let addPrqEnabled = false;
        //     let prqContainerExists = false;

        //     let selectedCategory = getSelectedCategory();

        //     function getSelectedCategory() {
        //         const selectedCategory = document.querySelector(
        //             'input[name="category"]:checked'
        //         );
        //         return selectedCategory ? selectedCategory.value : null;
        //     }

        //     const radioButtons = document.querySelectorAll('input[name="category"]');
        //     radioButtons.forEach((radio) => {
        //         radio.addEventListener("change", function() {
        //             selectedCategory = this.value;
        //         });
        //     });

        //     function toggleTaskButtons() {
        //         const taskInput = document.getElementById("task");
        //         const addPrqButton = document.getElementById("addPrerequisite");
        //         const saveButton = document.getElementById("taskSubmitBtn");

        //         const prerequisiteCheckboxes = document.querySelectorAll(
        //             'input[name="prerequisite[]"]'
        //         );

        //         let hasUncheckedCheckbox = Array.from(prerequisiteCheckboxes).some(
        //             (checkbox) => !checkbox.checked
        //         );

        //         if (taskInput.value.trim() !== "") {
        //             if (addPrqButton && !addPrqEnabled && !prqContainerExists) {
        //                 // Check if it hasn't been enabled before
        //                 addPrqButton.disabled = false;
        //                 addPrqEnabled = true;
        //             }
        //             saveButton.disabled = false;
        //         } else {
        //             if (addPrqButton && !prqContainerExists) {
        //                 addPrqButton.disabled = true;
        //                 addPrqEnabled = false;
        //             }
        //             saveButton.disabled = true;
        //         }

        //         if (prerequisiteCheckboxes) {
        //             if (hasUncheckedCheckbox) {
        //                 saveButton.disabled = true;
        //             }
        //         }
        //     }

        //     function setupTaskInputHandling() {
        //         const taskInput = document.getElementById("task");

        //         if (taskInput) {
        //             taskInput.addEventListener("input", toggleTaskButtons);
        //         }
        //     }

        //     function setupAddPrerequisiteHandling() {
        //         const addPrqButton = document.getElementById("addPrerequisite");
        //         const taskContainer = document.getElementById("taskContainer");
        //         const taskSubmitButton = document.getElementById("taskSubmitBtn");
        //         let deptContainer = [];
        //         let prqTitle,
        //             taskListsContainer,
        //             taskItemContainer,
        //             removeButton,
        //             trashIcon;

        //         const branch = document.getElementById("branch");
        //         branchValue = branch.value;

        //         if (addPrqButton) {
        //             addPrqButton.addEventListener("click", function(event) {
        //                 prqContainerExists = false;
        //                 event.preventDefault();

        //                 if (prqContainerExists) {
        //                     return;
        //                 }

        //                 addPrqButton.disabled = true;
        //                 addButtonClicked = true;

        //                 taskSubmitButton.disabled = true;

        //                 prqTitle = document.createElement("label");
        //                 prqTitle.classList.add("fw-semibold", "mt-2");
        //                 prqTitle.innerHTML = "Prerequisite <span class='text-danger'>*</span>";

        //                 taskListsContainer = document.createElement("div");
        //                 taskListsContainer.classList.add(
        //                     "d-flex",
        //                     "flex-column",
        //                     "gap-1",
        //                     "mt-2"
        //                 );

        //                 taskItemContainer = document.createElement("div");

        //                 taskListsContainer.appendChild(taskItemContainer);
        //                 taskContainer.appendChild(prqTitle);
        //                 taskContainer.appendChild(taskListsContainer);

        //                 trashIcon = document.createElement("i");
        //                 trashIcon.classList.add("bi", "bi-trash3");

        //                 // Add a Remove button to remove the content
        //                 removeButton = document.createElement("button");
        //                 removeButton.classList.add(
        //                     "btn",
        //                     "btn-danger",
        //                     "mt-2",
        //                     "btn-sm",
        //                     "float-end"
        //                 );
        //                 removeButton.setAttribute("data-bs-toggle", "tooltip");
        //                 removeButton.setAttribute("title", "Remove Prerequisite");
        //                 removeButton.appendChild(trashIcon);

        //                 // Add event listener to remove button
        //                 removeButton.addEventListener("click", function(event) {
        //                     event.preventDefault();
        //                     removeAddedContent();
        //                 });

        //                 taskContainer.insertBefore(removeButton, taskListsContainer);

        //                 fetch(
        //                         `api/fetchDept.php?department=${personRegion}&branch_status=${selectedCategory}`
        //                     )
        //                     .then((res) => res.text())
        //                     .then((text) => {
        //                         // console.log(`SELECTED CATEGORY: ${selectedCategory}`)
        //                         return JSON.parse(text);
        //                     })
        //                     .then((data) => {
        //                         if (data.error) {
        //                             throw new Error(data.error);
        //                         }

        //                         deptContainer = data.options;

        //                         taskItemContainer.innerHTML = "";

        //                         if (deptContainer.length === 0) {
        //                             const noDeptLabel = document.createElement("span");
        //                             noDeptLabel.textContent = "No Available Department";
        //                             taskItemContainer.appendChild(noDeptLabel);
        //                         } else {
        //                             deptContainer.forEach((deptData) => {
        //                                 const deptCheckboxWrapper = document.createElement("div");
        //                                 deptCheckboxWrapper.classList.add("form-check", "ps-3", "ms-3");

        //                                 const deptCheckbox = document.createElement("input");
        //                                 deptCheckbox.type = "checkbox";
        //                                 deptCheckbox.name = "prerequisiteDept[]";
        //                                 deptCheckbox.classList.add("form-check-input");
        //                                 deptCheckbox.id = `dept-${deptData.user_id}`;
        //                                 deptCheckbox.value = deptData.user_id;

        //                                 const deptLabel = document.createElement("label");
        //                                 deptLabel.classList.add("form-check-label");
        //                                 deptLabel.setAttribute("for", `dept-${deptData.user_id}`);
        //                                 deptLabel.textContent = deptData.region;

        //                                 deptCheckboxWrapper.appendChild(deptCheckbox);
        //                                 deptCheckboxWrapper.appendChild(deptLabel);
        //                                 taskItemContainer.appendChild(deptCheckboxWrapper);

        //                                 deptCheckbox.addEventListener("change", function() {
        //                                     const taskWrapper =
        //                                         deptCheckboxWrapper.querySelector(".tasks-wrapper");
        //                                     const deptTasksCheckboxes = taskWrapper ?
        //                                         taskWrapper.querySelectorAll('input[type="checkbox"]') : [];

        //                                     if (deptCheckbox.checked) {
        //                                         if (deptTasksCheckboxes.length > 0) {
        //                                             deptTasksCheckboxes[0].checked = true;
        //                                         }
        //                                     } else {
        //                                         deptTasksCheckboxes.forEach((taskCheckbox) => {
        //                                             taskCheckbox.checked = false;
        //                                         });
        //                                         taskSubmitButton.disabled = true;
        //                                     }

        //                                     if (deptCheckbox.checked) {
        //                                         fetchTasksForDepartment(
        //                                             deptData.user_id,
        //                                             deptData.region,
        //                                             deptCheckboxWrapper
        //                                         );
        //                                     } else {
        //                                         if (taskWrapper) {
        //                                             taskWrapper.innerHTML = "";
        //                                         }
        //                                     }
        //                                     toggleSubmitButton();
        //                                 });
        //                             });
        //                         }
        //                     })
        //                     .catch((error) => {
        //                         console.error("Error fetching departments: ", error);
        //                         addPrqButton.disabled = false;
        //                     });
        //                 prqContainerExists = true;
        //             });
        //         }

        //         function fetchTasksForDepartment(userId, department, deptWrapper) {
        //             fetch(
        //                     `api/fetchTasks.php?user_id=${userId}&department=${department}&branch_status=${selectedCategory}`
        //                 )
        //                 .then((response) => {
        //                     if (!response.ok) {
        //                         throw new Error("Failed to fetch tasks for this department");
        //                     }
        //                     return response.json();
        //                 })
        //                 .then((taskData) => {
        //                     if (taskData.error) {
        //                         throw new Error(taskData.error);
        //                     }


        //                     // console.log(`SELECTED CAT: ${selectedCategory}`)

        //                     const tasks = taskData.tasks;
        //                     let tasksWrapper = deptWrapper.querySelector(".tasks-wrapper");

        //                     if (!tasksWrapper) {
        //                         tasksWrapper = document.createElement("div");
        //                         tasksWrapper.classList.add("tasks-wrapper", "mt-2", "ps-4");
        //                         deptWrapper.appendChild(tasksWrapper);
        //                     }

        //                     tasksWrapper.innerHTML = "";

        //                     if (tasks.length === 0) {
        //                         const noTasksLabel = document.createElement("span");
        //                         noTasksLabel.textContent =
        //                             "No tasks available for this department.";
        //                         tasksWrapper.appendChild(noTasksLabel);
        //                     } else {
        //                         tasks.forEach((deptTasks, index) => {

        //                             // removePrq()

        //                             // console.log("Task Data:", deptTasks);
        //                             // console.log(`PRQ TASK CATEGORY: ${deptTasks.branch_category}`);
        //                             const taskItemCheckbox = document.createElement("input");
        //                             taskItemCheckbox.type = "checkbox";
        //                             taskItemCheckbox.classList.add("form-check-input");
        //                             taskItemCheckbox.id = deptTasks.id;
        //                             taskItemCheckbox.value = deptTasks.id;
        //                             taskItemCheckbox.name = "prerequisite[]";

        //                             const taskItemLabel = document.createElement("label");
        //                             taskItemLabel.textContent = deptTasks.tasks;
        //                             taskItemLabel.classList.add("ms-1");
        //                             taskItemLabel.setAttribute("for", `${deptTasks.id}`);

        //                             const inlineWrapper = document.createElement("div");
        //                             inlineWrapper.classList.add("d-flex", "align-items-baseline");
        //                             inlineWrapper.appendChild(taskItemCheckbox);
        //                             inlineWrapper.appendChild(taskItemLabel);

        //                             tasksWrapper.appendChild(inlineWrapper);

        //                             taskItemCheckbox.addEventListener("change", function() {
        //                                 toggleSubmitButton();
        //                             });

        //                             if (index === 0) {
        //                                 taskItemCheckbox.checked = true;
        //                                 taskSubmitButton.disabled = false;
        //                             }
        //                             taskItemCheckbox.addEventListener("change", function() {
        //                                 if (taskItemCheckbox.checked) {
        //                                     toggleSubmitButton();
        //                                 } else {
        //                                     toggleSubmitButton();
        //                                 }
        //                             });
        //                         });
        //                     }
        //                 })
        //                 .catch((error) => {
        //                     console.error("Error fetching tasks: ", error);
        //                 });
        //         }

        //         function toggleSubmitButton() {
        //             const deptCheckboxes = document.querySelectorAll(
        //                 '.form-check input[type="checkbox"]'
        //             );
        //             const branch = document.getElementById("branch");
        //             const taskSubmitButton = document.getElementById("taskSubmitBtn");

        //             let isSubmitEnabled = true;

        //             Array.from(deptCheckboxes).forEach((deptCheckbox) => {
        //                 if (deptCheckbox.checked) {
        //                     const taskWrapper = deptCheckbox
        //                         .closest(".form-check")
        //                         .querySelector(".tasks-wrapper");

        //                     if (taskWrapper) {
        //                         const taskCheckboxes = taskWrapper.querySelectorAll(
        //                             'input[type="checkbox"]'
        //                         );

        //                         const isAnyTaskChecked = Array.from(taskCheckboxes).some(
        //                             (taskCheckbox) => taskCheckbox.checked
        //                         );

        //                         if (!isAnyTaskChecked) {
        //                             isSubmitEnabled = false;
        //                         }
        //                         taskSubmitButton.disabled = !isSubmitEnabled;
        //                     }
        //                 }
        //             });
        //             branch.addEventListener("change", function() {
        //                 if (branch.value.trim() !== "") {
        //                     taskSubmitButton.disabled = isSubmitEnabled;
        //                 } else {
        //                     taskSubmitButton.disabled = !isSubmitEnabled;
        //                 }
        //             });
        //         }

        //         // Function to remove added content and reset button states
        //         function removeAddedContent() {
        //             if (prqTitle) prqTitle.remove();
        //             if (taskListsContainer) taskListsContainer.remove();

        //             if (removeButton) removeButton.remove();

        //             const task = document.getElementById("task");

        //             console.log(`ADDED CONTENT REMOVED`)

        //             if (task.value.trim() == "") {
        //                 addPrqButton.disabled = true;
        //                 addButtonClicked = true;
        //                 taskSubmitButton.disabled = true;
        //             } else {
        //                 addPrqButton.disabled = false;
        //                 addButtonClicked = false;
        //                 taskSubmitButton.disabled = false;
        //             }
        //         }
        //         toggleSubmitButton();
        //     }

        //     setupTaskInputHandling();
        //     setupAddPrerequisiteHandling();

        //     function removePrq() {
        //         const removePrqButton = document.getElementById("removePrq_");
        //         if (removePrqButton) {
        //             removePrqButton.addEventListener("click", function() {
        //                 const prqContainer = document.querySelector(
        //                     "div[id^='removePrqContainer_']"
        //                 );

        //                 if (prqContainer) {
        //                     prqContainer.classList.add("d-none");
        //                 } else {
        //                     console.error(
        //                         "No button with id starting with 'removeDept_' was found."
        //                     );
        //                 }
        //             });
        //         }
        //     }
        //     removePrq();
        // });
    </script>
</body>

</html>