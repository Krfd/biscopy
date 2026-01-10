<?php

include("config.php");

ini_set('display_errors', 1);
error_reporting(E_ALL);

$updateAdminPassKey = bin2hex(random_bytes(128));
$updateAdminPassToken = hash_hmac('sha256', 'For update admin password', $updateAdminPassKey);

$viewerKey = bin2hex(random_bytes(128));
$viewerToken = hash_hmac('sha256', "For new viewer", $viewerKey);

$branch = isset($_GET['branch']) ? $_GET['branch'] : "Unknown";
$depts = isset($_GET['prqDept']) ? explode(',', $_GET['prqDept']) : [];
$prqs = isset($_GET['prq']) ? explode(',', $_GET['prq']) : [];
$currentDept = isset($_GET['currentDept']) ? $_GET['currentDept'] : '';
$currentTaskId = isset($_GET['currentTaskId']) ? $_GET['currentTaskId'] : '';

if (empty($branch) || empty($depts) || empty($prqs) || empty($currentDept) || empty($currentTaskId)) {
    header("Location: overall_tasks.php");
    exit();
}

// 1️⃣ Build placeholders
$taskPlaceholders = implode(',', array_fill(0, count($prqs), '?'));
$deptPlaceholders = implode(',', array_fill(0, count($depts), '?'));

try {
    // 2️⃣ Unified query using LEFT JOIN + COALESCE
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

    // Bind values for both sets of placeholders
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

    // 3️⃣ Extract departments (same logic as before)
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
    <?php
    include("../layout/legend.php");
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
                    <li class="nav-link rounded-3">
                        <a href="overall_tasks.php" type="button">
                            <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Overall Tasks</span>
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
            <div class="d-flex justify-content-between align-items-end border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 pe-3 pe-md-0">
                <h1 class="fw-bold text-primary-emphasis ms-3 ms-md-0 mt-3"><span onclick="history.back()" style="cursor:pointer">DEPARTMENTS</span> • <?php echo $branch ?></h1>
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
                // CURRENT TASK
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
                                                <span class="badge bg-primary"> ' . ($getUpdatedStatus ? $getUpdatedStatus : $getCurrentTask->status) . '%</span>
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