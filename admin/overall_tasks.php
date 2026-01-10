<?php

include("config.php");

$updateAdminPassKey = bin2hex(random_bytes(128));
$updateAdminPassToken = hash_hmac('sha256', 'For update admin password', $updateAdminPassKey);

$viewerKey = bin2hex(random_bytes(128));
$viewerToken = hash_hmac('sha256', "For new viewer", $viewerKey);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Overall Tasks</title>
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

        /* RIGHT CLICK CONTEXT MENU */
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
<?php

try {
    $totalBranch = $conn->prepare("SELECT MIN(id) AS id, MIN(department) AS department, MIN(created) AS created FROM tasks ORDER BY id");
    $totalBranch->execute();

    $fetchTotalBranch = $totalBranch->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}

?>

<body class="overall-progress">
    <?php
    include("../layout/legend.php")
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
                    <li class="nav-link rounded-3">
                        <a href="departments.php" type="button">
                            <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Departments</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="overall_tasks.php" type="button">
                            <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Overall Tasks</span>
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
    <!-- PROFILE MODAL -->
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
    <section class="home slate h-auto min-vh-100">
        <main class="container-fluid p-0 p-md-3 p-lg-4 pt-3">
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px; cursor: pointer;">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-end border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
                <h1 class="fw-bold text-primary-emphasis">Overall Tasks</h1>
            </div>
            <div class="d-flex flex-column flex-lg-row mt-3 px-3 px-md-0 gap-3">
                <!-- LEFT COLUMN -->
                <div class="col-12 col-lg-3 d-flex flex-column gap-3 align-items-start">
                    <div class="card shadow-sm col-12">
                        <div class="card-body pt-3">
                            <h2 class="fw-bold">Proposals</h2>
                            <hr>
                            <div class="list-group list-group-flush overflow-y-scroll overall-progress" style="max-height: 70vh">
                                <?php

                                try {
                                    $deptCounter = $conn->prepare("SELECT COUNT(DISTINCT department) AS departments, COUNT(tasks) AS tasks FROM tasks WHERE removed = 0");
                                    $deptCounter->execute();
                                    $getDeptCount = $deptCounter->fetch(PDO::FETCH_OBJ);

                                    $departments = $getDeptCount->departments;
                                    $totalTasks = $getDeptCount->tasks;

                                    $sql = "SELECT id, branch, branch_status, started FROM form WHERE target_date != '' AND status = 'Approved'";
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
                                            $hasStarted = 1; // SUPPOSEDLY COMPLETED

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

                                            $taskProgress = [];

                                            try {
                                                $branchProgress = $conn->prepare("SELECT status, completed FROM branch_tasks WHERE branch = :branch AND branch_category = :branch_category");
                                                $branchProgress->execute([':branch' => $branch, ':branch_category' => $branch_status]);

                                                $tasksProgress = $conn->prepare("SELECT COUNT(*) AS total_tasks FROM tasks WHERE branch_category = :branch_category");
                                                $tasksProgress->bindParam(":branch_category", $branch_status);
                                                $tasksProgress->execute();

                                                $branchTasks = $branchProgress->fetchAll(PDO::FETCH_OBJ);
                                                $tasks = $tasksProgress->fetch(PDO::FETCH_OBJ);

                                                // $totalTasks = $tasks->total_tasks;

                                                $taskCount = count($branchTasks);

                                                $totalStatus = 0;

                                                foreach ($branchTasks as $task) {
                                                    $totalStatus += $task->status;
                                                }

                                                $averageStatus = 0;

                                                // if ($totalTasks > 0) {
                                                // $averageStatus = round($totalStatus / $totalTasks);

                                                $taskCount = count($branchTasks);
                                                $averageStatus = $taskCount > 0 ? round($totalStatus / $taskCount) : 0;
                                            } catch (PDOException $e) {
                                                errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                            }

                                            if ($hasStarted === 1) {
                                                echo '<a href="#" class="list-group-item list-group-item-action fs-4 fw-bold" onclick=\'updateContent(' . json_encode($branch) . ', ' . json_encode($branch_status) . ')\'>' . $branch . ' - <span>' . $averageStatus . ' %</span></a>';
                                                // echo '<a href="#" class="list-group-item list-group-item-action fs-4 fw-bold text-secondary" onclick=\'updateContent(' . json_encode($branch) . ', ' . json_encode($branch_status) . ')\' style="pointer-events: none; cursor: not-allowed;"><del>' . $branch . ' - <span>' . $averageStatus . ' %</span></del></a>';
                                            } else {
                                                echo '<a href="#" class="list-group-item list-group-item-action fs-4 fw-bold" onclick=\'updateContent(' . json_encode($branch) . ', ' . json_encode($branch_status) . ')\'>' . $branch . ' - <span>' . $averageStatus . ' %</span></a>';
                                            }

                                            // ORIGINAL
                                            // echo '<a href="#" class="list-group-item list-group-item-action fs-4 fw-bold" onclick=\'updateContent(' . json_encode($branch) . ', ' . json_encode($branch_status) . ')\'>' . $branch . ' - <span>' . $averageStatus . ' %</span></a>';
                                        }
                                    } else {
                                        echo '<a href="#" class="list-group-item list-group-item-action fs-3 text-secondary fw-bold">No approved branch proposal</span></a>';
                                    }
                                } catch (PDOException $e) {
                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                }
                                ?>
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
                                    <h2 class="fw-semibold">General Tasks</h2>
                                    <i class="bi bi-question-circle-fill fs-4" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#legend" title="Legend"></i>
                                </div>
                                <div class="list-group list-group-flush overflow-y-scroll overall-progress overflow-y-auto" style="max-height: 70vh">
                                    <div class="list-group-item mb-3 shadow-sm p-3 p-md-4 bg-light">
                                        <div class="d-flex justify-content-between align-items-baseline">
                                            <h2 class="fw-bold text-secondary" id="branch">No Branch selected</h2>
                                        </div>
                                        <hr>
                                        <div id="content-container" class="list-group list-group-flush" style="max-height: auto">
                                            <?php

                                            $branchLists = $conn->prepare("SELECT branch, started FROM form WHERE status = 'Approved' AND target_date IS NOT NULL ORDER BY id");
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
                        <div class="card-body pt-3">
                            <h2 class="fw-semibold">Prerequisites</h2>
                            <div class="list-group list-group-flush overflow-y-auto overall-progress" style="max-height: 70vh">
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

    <!-- JQUERY -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- BOOTSTRAP -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- ALERTS -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- SIDEBAR -->
    <script src="js/sidebar.js"></script>
    <!-- TIME -->
    <script src="js/time.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <!-- RENAME TASK -->
    <script src="js/renameTask.js"></script>
    <!-- MOVE TASK -->
    <script src="js/move_task.js"></script>
    <!-- UPDATE ADMIN PASSWORD -->
    <script src="js/adminUpdatePassword.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="../script/customLogout.js"></script>
    <script>
        async function showPrerequisitesForBranch(task, branch, branch_status) {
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
                        // const url = `../api/prq.php?user_id=${encodeURIComponent(prqDept)}&id=${encodeURIComponent(prqId)}&branch=${encodeURIComponent(branch)}`;
                        const url = `../api/prq.php?user_id=${encodeURIComponent(prqDept)}&id=${encodeURIComponent(prqId)}&branch=${encodeURIComponent(branch)}&branch_status=${encodeURIComponent(branch_status)}`;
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

                                const modifiedDate = new Date(item.modified);

                                const prqHTML = `
                                    <div class="list-group list-group-flush mt-1 col-lg-12">
                                        <div class="list-group-item shadow-sm p-2 rounded-1 ${prqBackgroundClass}">
                                            <div class="d-flex justify-content-between align-items-start gap-1">
                                                <h6 class="fw-bold text-primary">${item.department}</h6>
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
                prqContainer.innerHTML = `
                <div class="list-group list-group-flush pb-2 col-lg-12">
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
                        // const path = `../api/prerequisites.php?user_id=${encodeURIComponent(preqDept)}&id=${encodeURIComponent(prq_id)}&branch=${encodeURIComponent(branch)}`;
                        const path = `../api/prerequisites.php?user_id=${encodeURIComponent(preqDept)}&id=${encodeURIComponent(prq_id)}&branch=${encodeURIComponent(branch)}&branch_status=${encodeURIComponent(branch_status)}`;
                        const res = await fetch(path);
                        if (!res.ok) throw new Error('Invalid response');
                        const text = await res.text();
                        if (!text) throw new Error("Empty response from the server");

                        const lists = JSON.parse(text);
                        if (Array.isArray(lists)) {
                            lists.forEach(list => {
                                const itemTaskStatus = list.task_status || '';
                                // parentStatus = Number(list.status) || 0
                                task_statuses.push(itemTaskStatus);

                                // if (parentStatus < 100) parentStatus = list.status

                                const status = Number(list.status) || 0;
                                if (status < parentStatus) parentStatus = status;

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

        async function updateContent(branch, branch_status) {
            const fallbackBranches = <?php echo json_encode($getBranchLists); ?>;
            const branchName = document.getElementById("branch");
            branchName.textContent = branch

            const prqName = document.getElementById("prq");
            if (prqName) {
                prqName.textContent = 'No Task Selected';
                prqName.classList.add("p-3", "shadow-sm")
            }

            fetch('../api/tasks.php?branch=' + encodeURIComponent(branch) + '&branch_status=' + encodeURIComponent(branch_status))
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
                .then(data => {
                    const container = document.getElementById("content-container");
                    container.classList.add("mt-3")
                    if (!container) return;

                    container.innerHTML = '';

                    let dateData;

                    function getDefaultDateSync(branch, branch_status) {
                        const xhr = new XMLHttpRequest();
                        // xhr.open('GET', '../api/defaultDate.php?branch=' + encodeURIComponent(branch) + '&branch_status=' + encodeURIComponent(branch_status), false);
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
                            container.innerHTML = `<div class="mt-3"><h4 class="fw-bold">No tasks found for "${branch}"</h4></div>`;
                            return;
                        }

                        async function fetchStartingDate(task, branch, prqIds, prqDeptIds, branch_status) {
                            try {
                                if (!prqIds || prqIds.length === 0) {
                                    console.error("No valid prqIds provided for task:", task);
                                    throw new Error("No valid task IDs provided");
                                }

                                const prqIdsString = [...prqIds, task.id].join(',');
                                const prqDeptIdsString = [...prqDeptIds, task.user_id].join(',');

                                const res = await fetch(`../api/fetchStartingDate.php?user_id=${prqDeptIdsString}&task_id=${prqIdsString}&branch=${branch}&dept=${task.department}&branch_status=${branch_status}`);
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

                                const backgroundClass = 'bg-light';
                                const borderClass = 'bg-light';
                                let progressBackground = ''
                                let bgOpacity = ''

                                if (task.task_status === 'New') {
                                    task_status = 'In Progress';
                                } else {
                                    task_status = 'Waiting'
                                }

                                let taskStatus = task_status ?? 'Waiting';
                                let statusColor = '';


                                let firstStatus = Number(data[0].status);
                                let firstId = data[0].id;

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

                                let modifiedDate = '';
                                if (prqIds.length > 0) {
                                    modifiedDate = await fetchStartingDate(task, branch, prqIds, prqDeptIds, branch_status);
                                }
                                let modified = '';
                                if (modifiedDate) {
                                    if (status == 100) {
                                        modified = new Date(task.modified).toLocaleString("en-US", {
                                            dateStyle: "medium",
                                            timeStyle: "short"
                                        });
                                    } else {
                                        let prqDate = new Date(modifiedDate)
                                        let taskDate = new Date(task.modified);

                                        let maxDate = new Date(Math.max(prqDate.getTime(), taskDate.getTime()))

                                        modified = maxDate.toLocaleString("en-US", {
                                            dateStyle: "medium",
                                            timeStyle: "short"
                                        });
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

                                createdDate = new Date(Math.max(createdDate, formattedDateData, createdFromTask));
                                const today = new Date();

                                const diffTime = today.getTime() - createdDate.getTime();
                                // NEWLY ADDED
                                const totalDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                                let daysPassed = 0;

                                // REMOVED
                                // const daysPassed = Math.floor(diffTime / (1000 * 60 * 60 * 24));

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

                                let globalData;
                                let newModified;
                                let newUpdate;
                                let latestTimestamp;

                                function fetchData(data = "no data") {
                                    globalData = data;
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

                                    if (result.allDone == true) {
                                        taskStatus = 'Done'
                                    } else if (result.allDone == false) {
                                        statusColor = 'text-primary'
                                        progressBackground = 'bg-primary'
                                    } else {
                                        taskStatus = 'Waiting'
                                        progressBackground = 'bg-primary'
                                        statusColor = 'text-warning'
                                    }

                                    fetchData(result.parentStatus)

                                    newModified = new Date(result.newModified)
                                    newUpdate = new Date(task.modified)

                                    for (let i = 0; i < prqIds.length; i++) {
                                        if (globalData !== 100) {
                                            allPrerequisiteCompleted = false;

                                            // modified = createdFromTask.toLocaleString("en-US", {
                                            //     dateStyle: "medium",
                                            //     timeStyle: "short"
                                            // })

                                            // latestTimestamp = new Date(Math.max(createdDate.getTime(), createdFromTask.getTime()));
                                            latestTimestamp = new Date(Math.max(formattedDateData.getTime(), createdFromTask.getTime()));

                                            modified = latestTimestamp.toLocaleString("en-US", {
                                                dateStyle: "medium",
                                                timeStyle: "short"
                                            })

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

                                    const modifiedElement = document.getElementById(`task-modified-${task.id}`)

                                    // if (result.allDone === true) {
                                    if (modifiedElement) {
                                        const date1 = new Date(task.modified);
                                        const date2 = new Date(result.newModified);

                                        const latest = new Date(Math.max(date1, date2));

                                        modifiedElement.textContent = 'Modified: ' + modified;
                                    }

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
                                        if (globalData !== 100) {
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
                                        } else if (globalData == 100) {
                                            taskStatus = 'In Progress'
                                            statusColor = 'text-primary'
                                        } else if (globalData == 100 && status === (expectedStatus > 0 && expectedStatus)) {
                                            statusColor = 'text-primary';
                                            taskStatus = 'On Track'
                                        } else if (globalData == 100 && status < expectedStatus) {
                                            statusColor = 'text-danger'
                                            taskStatus = 'Delay'
                                            expectedBg = 'bg-danger';
                                        } else {
                                            taskStatus = 'Waiting'
                                            statusColor = 'text-warning'
                                        }
                                    }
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

                                const cursor = 'cursor: pointer';
                                const toggle = 'data-bs-toggle="tooltip"';

                                let taskHTML = `<div class="d-flex justify-content-between align-items-end gap-3 mt-3 p-3 border-start border-5 rounded-1 ${borderClass} ${backgroundClass}">
                                    <div class="flex-grow-1">
                                        <div>
                                            <a href="#" class="text-decoration-none show-prq"
                                            data-task='${JSON.stringify(task).replace(/'/g, "&apos;")}'
                                            data-branch='${branch}'>
                                                <h5 class="fw-bold" id="taskItem_${task.id}">• ${task.tasks}</h5>
                                            </a>
                                            <div>Remarks: ${task.description ? task.description : 'No Remarks'}</div>
                                        </div>
                                        <div class="d-flex flex-column gap-2">
                                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end">
                                                <div class="d-flex flex-column">
                                                    <div class="fw-semibold">${task.department ?? 'N/A'}</div>
                                                    <small class="text-secondary">Duration: ${task.duration} Day(s)</small>
                                                </div>
                                                <small id="task-modified-${task.id}" class="text-secondary">Modified: ${modified}</small>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <div class="progress col-10" role="progressbar" aria-valuenow="${status ?? 0}" aria-valuemin="0" aria-valuemax="100" style="position: relative">`;

                                if (expectedStatus < status) {
                                    taskHTML += `<div class="${defaultProgressClass} ${progressBackground}" ${toggle} title="Progress: ${status}" style="width: ${status ?? 0}%; ${cursor}; ${bgOpacity}">${status == 100 ? 'Completed' : status < 20 ? '' : 'Progress'} ${status ?? 0}%</div>
                                            ${showRemaining ? `<div class="${defaultProgressClass} bg-secondary position-absolute end-0 top-50 translate-middle-y pe-2 fw-bold text-white" ${toggle} title="Remaining: ${remaining}" style="width: ${remaining}%; ${cursor}">${remaining < 20 ? '' : 'Remaining'} ${remaining}%</div>` : ''}`;
                                } else if (status < expectedStatus) {
                                    expectedStatus = expectedStatus - status;
                                    remaining = 100 - (expectedStatus + status)
                                    taskHTML += `<div class="${defaultProgressClass} ${progressBackground}" ${toggle} title="Progress: ${status}" style="width: ${status ?? 0}%; ${cursor}; ${bgOpacity}">${status == 100 ? 'Completed' : status < 20 ? '' : 'Progress'} ${status ?? 0}%</div>
                                            <div class="${defaultProgressClass} ${expectedBg}" ${toggle} title="Required: ${expectedStatus}" style="width: ${expectedStatus}%; ${cursor}" id="expected-task-${task.id}" aria-valuenow="${expectedStatus}" aria-valuemin="0" aria-valuemax="100">${expectedStatus > 20 ? 'Required' : ''} ${expectedStatus}%</div>
                                            ${showRemaining && remaining > 0 ? `<div class="${defaultProgressClass} bg-secondary position-absolute end-0 top-50 translate-middle-y pe-2 fw-bold text-white" ${toggle} title="Remaining: ${remaining}" style="width: ${remaining}%; ${cursor}">
                                            ${remaining < 20 ? '' : 'Remaining'} ${remaining}%</div>` : ''}`;
                                } else {
                                    taskHTML += `<div class="${defaultProgressClass} ${progressBackground}" ${toggle} title="Progress: ${remaining}" style="width: ${status ?? 0}%; ${cursor}; ${bgOpacity}">${status == 100 ? 'Completed' : status < 20 ? '' : 'Progress'} ${status ?? 0}%</div>
                                            ${showRemaining ? `<div class="${defaultProgressClass} bg-secondary position-absolute end-0 top-50 translate-middle-y pe-2 fw-bold text-white" ${toggle} title="Remaining: ${remaining}" style="width: ${remaining}%; ${cursor}">
                                            ${remaining < 20 ? '' : 'Remaining'} ${remaining}%</div>` : ''}`;
                                }
                                taskHTML += `</div>
                                    <span id="task-status-${task.id}" class="${statusColor} fw-bold me-auto ms-3">${taskStatus}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>`;

                                let percentage = 0

                                if (expectedStatus > status) {
                                    percentage = ((expectedStatus) / 100)
                                    if (task.status === 100) {
                                        percentage = 0
                                    }
                                }
                                let adjustedDate = task.duration * percentage
                                totalAdjustedDays += Math.ceil(adjustedDate)
                                branchName_ = branch;

                                container.insertAdjacentHTML('beforeend', taskHTML);
                                const taskContainer = container.lastElementChild;

                                // ORIGINAL
                                const link = taskContainer.querySelector('.show-prq');
                                if (link) {
                                    link.addEventListener('click', async (e) => {
                                        e.preventDefault();

                                        document.querySelectorAll('.selected-task').forEach(el => {
                                            el.classList.remove('selected-task');
                                        });

                                        const parentTaskDiv = link.closest('.d-flex.justify-content-between.align-items-end');
                                        if (parentTaskDiv) {
                                            parentTaskDiv.classList.add('selected-task');
                                        }

                                        const taskData = JSON.parse(link.dataset.task);
                                        const branch = link.dataset.branch;
                                        const statuses = await showPrerequisitesForBranch(taskData, branch, branch_status);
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

                                if (prq !== null) {
                                    optionItem.textContent = "View link network";
                                    optionItem.addEventListener("click", () => {
                                        window.location.href = `taskLinks.php?branch=${branch}&prqDept=${prqDept}&prq=${prq}&currentDept=${task.department}&currentTaskId=${task.id}`;
                                    })
                                } else {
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

                            const url = `../api/adjustedDate.php?adjustedDate=${encodeURIComponent(Math.ceil(totalAdjustedDays))}&branch=${encodeURIComponent(branchName_)}&branch_status=${branch_status}`;
                            console.log(`TOTAL ADJUSTED DAYS: ${totalAdjustedDays}`)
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
                        renderTasks(data, branch);
                    } else {
                        console.error("Expected an array, but got:", data);
                    }
                }).catch(error => {
                    console.error('Fetch error:', error);
                });
        }
    </script>
</body>

</html>