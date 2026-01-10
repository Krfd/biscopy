<?php

include("config.php");
$key = bin2hex(random_bytes(128));
$token = hash_hmac('sha256', 'For new user', $key);

$updateAdminPassKey = bin2hex(random_bytes(128));
$updateAdminPassToken = hash_hmac('sha256', 'For update admin password', $updateAdminPassKey);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Departments</title>
    <link rel="icon" href="icons/logo.jpg" />
    <link rel="stylesheet" href="css/sidebar_style.css" />
    <link rel="stylesheet" href="css/shadow.css" />
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../lib/datatables/dataTables.css" />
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
                            <span class="text ms-2">Settings</span>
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
    <section class="home slate">
        <main class="container-fluid p-0 p-md-3 p-lg-4 pt-3 slate">
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px; cursor: pointer">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-end border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
                <div>
                    <h1 class="fw-bold text-primary-emphasis">Departments</h1>
                </div>
            </div>
            <div class="container-fluid">
                <div class="container-fluid table-responsive table-responsive-lg" style="max-height: 100vh;">
                    <table class="w-100 table table-striped table-auto shadow-sm table-light" id="myTable">
                        <thead class="text-primary-emphasis">
                            <tr>
                                <th>Supervisor</th>
                                <th>Profile</th>
                                <th>Department</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            $dept = $conn->prepare("SELECT departments FROM dept");
                            $dept->execute();

                            $fetchDept = $dept->fetchAll(PDO::FETCH_COLUMN);

                            if (count($fetchDept) > 0) {

                                $placeholders = implode(',', array_fill(0, count($fetchDept), '?'));

                                $supervisors = $conn->prepare("SELECT user_id, rm, region, profile FROM [user] WHERE region IN ($placeholders)");
                                $supervisors->execute($fetchDept);

                                $supervisorList = $supervisors->fetchAll(PDO::FETCH_OBJ);

                                if ($supervisorList) {
                                    foreach ($supervisorList as $sup) {
                                        $sup_id = $sup->user_id;
                                        $supervisor = $sup->rm;
                                        $department = $sup->region;
                                        $dp = $sup->profile;

                                        if ($dp != "" || !empty($dp)) {
                                            $pp = "../departments/users/" . $sup_id . " - " . $supervisor . "/profile/" . $dp;
                                        } else {
                                            $pp = "../icons/dummy-profile.jpg";
                                        }

                                        echo '<tr>
                                                    <td><a href="department.php?user_id=' . $sup_id . '" class="text-decoration-none">' . $supervisor . '</a></td>
                                                    <td><a href="' . $pp . '" target="_blank"><img src="' . $pp . '" alt="' . $dp . '" style="width: 40px; height: 40px; border-radius: 100%" class="object-fit-cover border border-2 border-danger" data-bs-toggle="tooltip" title="' . $supervisor . '"></a></td>
                                                    <td>' . $department . '</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <i class="bi bi-three-dots fs-5 mt-2" type="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                                                            <ul class="dropdown-menu px-1 shadow">
                                                                <li><a class="dropdown-item text-primary-emphasis bg-light-subtle" href="viewAnalytics.php?user_id=' . $sup_id . '">Overall Progress</a></li>
                                                                <li><a class="dropdown-item text-primary-emphasis bg-light-subtle" href="department.php?user_id=' . $sup_id . '">View Profile</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>';
                                    }
                                }
                            }
                            ?>
                        </tbody>
                    </table>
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
    <script src="js/adminUpdatePassword.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <!-- DATATABLES -->
    <script src="../lib/datatables/dataTables.js"></script>
    <!-- RENAME DATA -->
    <script src="js/renameSettings.js"></script>
    <!-- REMOVE SETTINGS -->
    <script src="js/remove_settings.js"></script>
    <!-- RESTORE SETTINGS -->
    <script src="js/restore_settings.js"></script>
    <!-- ADD DATA -->
    <script src="js/addSettings.js"></script>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="js/checkAdminInternetConnection.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="../script/customLogout.js"></script>

    <script>
        $(document).ready(function() {
            $("#myTable").DataTable();
        });
    </script>
</body>

</html>