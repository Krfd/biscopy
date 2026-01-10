<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

include("functions/config.php");

$branch = isset($_GET['branch']) ? $_GET['branch'] : "Unknown";
$depts = isset($_GET['prqDept']) ? explode(',', $_GET['prqDept']) : [];
$prqs = isset($_GET['prq']) ? explode(',', $_GET['prq']) : [];
$currentDept = isset($_GET['currentDept']) ? $_GET['currentDept'] : '';
$currentTaskId = isset($_GET['currentTaskId']) ? $_GET['currentTaskId'] : '';

// GET ALL DEPARTMENTS
$deptPlaceholders = implode(',', array_fill(0, count($depts), '?'));

$departments = $conn->prepare("SELECT DISTINCT department FROM tasks WHERE user_id IN ($deptPlaceholders)");
foreach ($depts as $index => $dept) {
    $departments->bindValue($index + 1, $dept, PDO::PARAM_INT);
}
$departments->execute();

$getDept =  $departments->fetchAll(PDO::FETCH_OBJ);
$deptNames = !empty($getDept) ? $getDept : "";

// GET ALL TASK ID's
$taskPlaceholders = implode(',', array_fill(0, count($prqs), '?'));
$deptPlaceholders = implode(',', array_fill(0, count($depts), '?'));

try {
    $sql = "SELECT 
            COALESCE(bt.task_id, t.id) AS id,
            COALESCE(bt.status, t.status) AS status,
            t.department,
            t.tasks,
            t.user_id
        FROM tasks t
        LEFT JOIN branch_tasks bt 
            ON bt.task_id = t.id 
            AND bt.user_id = t.user_id
            AND bt.branch = ?
        WHERE t.id IN ($taskPlaceholders)
        AND t.user_id IN ($deptPlaceholders)";

    $stmt = $conn->prepare($sql);

    $bindIndex = 1;
    $stmt->bindValue($bindIndex++, $branch, PDO::PARAM_STR);
    foreach ($prqs as $prq) {
        $stmt->bindValue($bindIndex++, $prq, PDO::PARAM_INT);
    }
    foreach ($depts as $dept) {
        $stmt->bindValue($bindIndex++, $dept, PDO::PARAM_INT);
    }

    $stmt->execute();
    $tasksItems = $stmt->fetchAll(PDO::FETCH_OBJ);

    $deptQuery = $conn->prepare("SELECT DISTINCT department 
        FROM tasks 
        WHERE user_id IN (" . implode(',', array_fill(0, count($depts), '?')) . ")");
    foreach ($depts as $index => $dept) {
        $deptQuery->bindValue($index + 1, $dept, PDO::PARAM_INT);
    }
    $deptQuery->execute();
    $getDept = $deptQuery->fetchAll(PDO::FETCH_OBJ);
    $deptNames = !empty($getDept) ? $getDept : [];
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $branch ?></title>
    <link rel="icon" href="icons/logo.jpg" />
    <link rel="stylesheet" href="css/sidebar_style.css" />
    <link rel="stylesheet" href="css/shadow.css" />
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        .overall-progress {
            overflow-y: auto;
        }

        .overall-progress::-webkit-scrollbar {
            width: 3px;
        }

        .overall-progress::-webkit-scrollbar-track {
            background: #CECECE;
            border-radius: 50px;
        }

        .overall-progress::-webkit-scrollbar-thumb {
            background: #33A1F1;
            border-radius: 50px;
        }

        .bouncing-icon {
            display: inline-block;
            animation: bounce 1s infinite;
            font-size: 3rem;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }
    </style>
</head>

<body class="overall-progress">
    <?php include("../layout/legend.php"); ?>
    <nav class="sidebar close">
        <header>
            <div class="image-text toggle" style="cursor: pointer">
                <span class="image">
                    <?php
                    if (isset($profile) && !empty($profile)) {
                        echo '<img src="users\\' . $user_id . ' - ' . $userName . '\profile\\' . $profile . '" alt="' . $userName . '" class="fs-3 ms-4 shadow-sm border border-3 border-primary object-fit-cover" style="border-radius: 50%; min-height: 40px; height: 40px; min-width: 40px; width: 40px">';
                    } else {
                        echo '<img src="icons\dummy-profile.jpg" alt="' . $userName . '" class="fs-3 ms-4 rounded-5 shadow-sm border border-3 border-primary">';
                    }
                    ?>
                </span>
                <div class="text logo-text ms-4 text-primary-emphasis">
                    <span class="name">RM DASHBOARD</span>
                    <span class="profession"><?php echo $userName ?></span>
                </div>
            </div>
        </header>
        <div class="menu-bar">
            <div class="menu">
                <hr>
                <ul class="menu-links">
                    <li class="nav-link rounded-3">
                        <a href="proposals.php">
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
                        <a href="profile.php" type="button">
                            <i class="ms-3 bi bi-person-fill-gear fs-3 text-primary-emphasis"></i>
                            <span class="text ms-2 text-primary">Profile</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="overall_tasks.php" type="button">
                            <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Overall Tasks</span>
                        </a>
                    </li>
                    <hr>
                    <li class="nav-link rounded-3">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#logout">
                            <i class="ms-3 bi bi-door-closed-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="bottom-content gap-5 d-flex flex-column gap-5 gap-md-3">
                <li>
                    <div class="text-start ms-2 text-primary-emphasis">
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
                        <a href="functions/config.php?logout=true" class="text-decoration-none"><strong>Logout</strong></a>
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
            <div class="d-flex justify-content-between align-items-end border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 pe-3 pe-md-0">
                <h1 class="fw-bold text-primary-emphasis ms-3 ms-md-0 mt-3"><span onclick="history.back()" style="cursor:pointer">TASKS</span> • <?php echo $branch ?></h1>
            </div>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 mt-3 px-3 px-md-0 g-3 mb-5">
                <?php

                // PREREQUISITES
                try {
                    if (!empty($getDept) && is_array($getDept)) {
                        foreach ($getDept as $dept) {
                            if (isset($dept->department)) {
                                echo '<div class="col">
                                    <div class="card shadow-sm h-auto">
                                        <div class="card-body pt-3">
                                            <h2 class="fw-bold text-primary-emphasis">' . $dept->department . '</h2>
                                            <div class="list-group list-group-flush">';

                                if (!empty($tasksItems) && is_array($tasksItems)) {
                                    foreach ($tasksItems as $taskId) {
                                        if (isset($taskId->department) && trim(strtolower($taskId->department)) === trim(strtolower($dept->department))) {
                                            if (isset($taskId->id)) {
                                                echo '<div class="list-group-item bg-primary-subtle mb-2">
                                            <div class="icon-link icon-link-hover d-flex justify-content-between align-items-baseline fw-semibold">
                                            <span class="text-primary-emphasis">Task: <span class="text-primary">' . $taskId->tasks . ' </span></span>
                                            <div class="d-flex align-items-center ms-auto">
                                            <span class="badge bg-success me-2">'  . $taskId->status . '%' . '</span>
                                            </div>
                                            <i class="bi bi-arrow-right text-primary"></i>
                                            </div>
                                        </div>';
                                            }
                                        }
                                    }
                                }

                                echo '</div>
                                </div>
                            </div>
                        </div>';
                            }
                        }
                    }
                } catch (PDOException $e) {
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                }
                ?>

                <!-- MIDDLE COLUMN -->
                <div class="col">
                    <div class="card shadow-sm h-auto">
                        <div class="card-body pt-3">
                            <h2 class="fw-bold text-danger-emphasis"><?php echo $currentDept ?> <i class="bi bi-geo-alt-fill bouncing-icon fs-3"></i></h2>
                            <div class="list-group list-group-flush">
                                <?php

                                try {
                                    $current = $conn->prepare("SELECT tasks, status FROM tasks WHERE id = :id AND department = :department");
                                    $current->bindParam(":id", $currentTaskId);
                                    $current->bindParam(":department", $currentDept);
                                    $current->execute();

                                    $getCurrentTask = $current->fetch(PDO::FETCH_OBJ);

                                    $updatedCurrent = $conn->prepare("SELECT status FROM branch_tasks WHERE task_id = :task_id AND branch = :branch AND department = :department");
                                    $updatedCurrent->bindParam(":task_id", $currentTaskId);
                                    $updatedCurrent->bindParam(":branch", $branch);
                                    $updatedCurrent->bindParam(":department", $currentDept);
                                    $updatedCurrent->execute();

                                    $getUpdatedStatus = $updatedCurrent->fetchColumn();

                                    echo '<div class="list-group-item bg-danger-subtle">
                                        <div class="icon-link icon-link-hover d-flex justify-content-between align-items-baseline fw-semibold">
                                            <span class="text-danger-emphasis">Task: <span class="text-danger">' . $getCurrentTask->tasks . '</span></span>
                                            <div class="d-flex align-items-center ms-auto mt-1">
                                                <span class="badge bg-primary"> ' . ($getUpdatedStatus ?: $getCurrentTask->status) . '%</span>
                                            </div>
                                        </div>
                                    </div>';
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
            </div>
        </main>
    </section>
    <!-- CHECK INTERNET CONNECTION -->
    <!-- <script src="../script/checkInternetConnection.js"></script> -->
    <!-- JQUERY -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- DATATABLES -->
    <script src="../lib/datatables/dataTables.js"></script>
    <!-- BOOTSTRAP -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- ALERTS -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- SIDEBAR -->
    <script src="../script/sidebar.js"></script>
    <!-- TIME -->
    <script src="../lib/js/time.js"></script>
    <!-- AUTO LOGOUT AT MIDNIGHT -->
    <script src="../script/autoLogout.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="../script/customLogout.js"></script>
</body>

</html>