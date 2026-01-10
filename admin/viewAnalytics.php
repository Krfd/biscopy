<?php

include("config.php");

if (!isset($_GET['user_id'])) {
    header("location: config.php?logout=true");
    exit();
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

$updateAdminPassKey = bin2hex(random_bytes(128));
$updateAdminPassToken = hash_hmac('sha256', 'For update admin password', $updateAdminPassKey);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="icons/logo.jpg" />
    <link rel="stylesheet" href="css/sidebar_style.css" />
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

    <title>Analytics</title>
</head>

<body>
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
                            <span class="text ms-2 text-primary">Account</span>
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
                            <label for="confirmAdminPassword" class="form-label">Confirm New Password</label>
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
    <section class="home slate overall-progress">
        <div class="container-fluid p-0 p-md-3 p-lg-4 pt-3 slate">
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px; cursor: pointer">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center border-bottom border-5 border-secondary mb-3 pb-3 mx-4 mx-md-0 mt-3 pe-3 pe-md-0">
                <div>
                    <a href="departments.php" class="text-decoration-none btn-link fw-semibold">DEPARTMENTS </a> • <a href="#" class="text-decoration-none fw-semibold"><?php echo $person_name ?></a> • <a href="#" class="text-decoration-none fw-semibold"> OVERALL PROGRESS</a>
                </div>
                <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
                    <i class="bi bi-arrow-clockwise d-block d-md-none"></i><span class="d-none d-md-block">Refresh</span>
                </button>
            </div>
            <div>
                <!-- LEFT COLUMN -->
                <div class="d-flex flex-column flex-lg-row gap-3 align-items-start px-3">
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
                <div class="d-flex flex-column flex-lg-row gap-3 mt-3 px-3 mb-5 mb-md-0">
                    <div class="card shadow-sm col-12 col-lg-8">
                        <div class="card-body pt-3">
                            <div id="overallLine" style="height: 300px; width: 100%"></div>
                        </div>
                    </div>
                    <div class="card shadow-sm col-12 col-lg-4">
                        <div class="card-body pt-3">
                            <h2 class="fw-bold text-secondary-emphasis">Overall Progress</h2>
                            <div>
                                <div id="overallBar" style="height: 290px; width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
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
    <script src="js/adminUpdatePassword.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <!-- ECHART -->
    <script src="../lib/echarts/echarts.min.js"></script>
    <!-- COUNTER -->
    <script src="js/counter.js"></script>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="js/checkAdminInternetConnection.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
        const dept_id = <?php echo json_encode($supervisorId); ?>;
    </script>
    <script src="js/deptAnalytics.js"></script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="../script/customLogout.js"></script>
</body>

</html>