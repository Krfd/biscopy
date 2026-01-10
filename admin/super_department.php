<?php

include("super_config.php");

$changePassKey = bin2hex(random_bytes(128));
$changePassToken = hash_hmac('sha256', "For first login of super admin", $changePassKey);

$recoveryPassKey = bin2hex(random_bytes(128));
$recoveryPassToken = hash_hmac('sha256', "For recovery questions", $recoveryPassKey);

$viewerKey = bin2hex(random_bytes(128));
$viewerToken = hash_hmac('sha256', "For new viewer", $viewerKey);

$deptKey = bin2hex(random_bytes(128));
$deptToken = hash_hmac('sha256', "For new department", $deptKey);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proposals</title>
    <link rel="icon" href="./icons/logo.jpg" />
    <link rel="stylesheet" href="css/sidebar_style.css" />
    <link rel="stylesheet" href="css/shadow.css" />
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../lib/datatables/dataTables.css" />
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        .table-container {
            max-height: 75vh;
            overflow-y: auto;
        }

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

        table thead {
            position: sticky;
            top: 0;
            z-index: 1;
            background-color: #f8f9fa
        }
    </style>
</head>

<body>
    <?php include("super_profile.php"); ?>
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
    <!-- CREATE DEPARTMENT -->
    <div class="modal fade p-4 py-md-5"
        tabindex="-1"
        role="dialog"
        id="addDept">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow">
                <form action="" method="post" id="addDeptForm">
                    <div class="modal-body p-4 text-center">
                        <h5 class="mb-0 fw-semibold">Add Department</h5>
                    </div>
                    <div class="px-5 mx-auto mb-3">
                        <input type="hidden" name="deptKey" value="<?php echo $deptKey ?>">
                        <input type="hidden" name="deptToken" value="<?php echo $deptToken ?>">
                        <select name="dept" id="dept" class="form-select" required>
                            <?php

                            $departments = $conn->prepare("SELECT departments FROM dept WHERE removed = 0 ORDER BY departments");
                            $departments->execute();

                            $fetchDept = $departments->fetchAll(PDO::FETCH_OBJ);

                            if ($fetchDept) {
                                echo '<option value="" selected disabled>Select department</option>';
                                foreach ($fetchDept as $dept) {
                                    $dept = $dept->departments;

                                    $filter = $conn->prepare("SELECT region FROM [user] WHERE region = :region");
                                    $filter->bindParam(":region", $dept);
                                    $filter->execute();

                                    $fetchFilter = $filter->fetchAll(PDO::FETCH_OBJ);

                                    if (empty($fetchFilter)) {
                                        echo '<option value="' . $dept . '">' . $dept . '</option>';
                                    }
                                }
                            }
                            ?>

                        </select>
                        <input type="text" name="supervisor" id="supervisor" class="form-control mt-3" placeholder="Enter Supervisor" oninput="convertToUppercase(this)" maxlength="30" required>
                    </div>
                    <div class="modal-footer flex-nowrap p-0">
                        <button
                            type="submit"
                            name="addDeptBtn"
                            id="addDeptBtn"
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
                    <!-- <li class="nav-link rounded-3">
                        <a href="super_drafts.php">
                            <i class="ms-3 bi bi-pencil-square fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Drafts</span>
                        </a>
                    </li> -->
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
                        <a type="button" data-bs-toggle="modal" data-bs-target="#addViewer">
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
                        <a href="#">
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
                        <a type="button" data-bs-toggle="modal" data-bs-target="#update">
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
    <section class="home slate">
        <main class="container-fluid p-0 p-md-3 p-lg-4 pt-3 slate">
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px; cursor: pointer">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
                <div>
                    <h1 class="fw-bold text-primary-emphasis">Departments</h1>
                </div>
                <div class="d-flex justify-content-end justify-content-md-center gap-1 d-block mx-md-auto mx-0 my-2 my-md-0 me-md-0">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDept">
                        <i class="bi bi-plus-lg"></i> New
                    </button>
                </div>
            </div>
            <div class="table-responsive table-responsive-lg mx-3 mx-md-0 table-container overall-progress">
                <table class="w-100 table-auto table-striped display shadow-sm bg-light" id="myTable">
                    <thead class="text-primary-emphasis">
                        <tr>
                            <th>ID</th>
                            <th>Supervisor</th>
                            <th>Profile</th>
                            <th>Department</th>
                            <th>Modified</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $departments = $conn->prepare("SELECT departments FROM dept WHERE removed = 0");
                        $departments->execute();

                        $fetchDepartments = $departments->fetchAll(PDO::FETCH_OBJ);

                        if ($fetchDepartments) {
                            foreach ($fetchDepartments as $department) {

                                $dept = $conn->prepare("SELECT user_id, profile, rm, admin, region, modified, disabled FROM [user] WHERE region = :region ORDER BY user_id DESC");
                                $dept->bindParam(':region', $department->departments);
                                $dept->execute();

                                $fetchDept = $dept->fetchAll(PDO::FETCH_OBJ);

                                if ($fetchDept) {
                                    foreach ($fetchDept as $sv) {

                                        $sup_id = $sv->user_id;
                                        $user = $sv->rm;
                                        $region = $sv->region;
                                        $created = date('h:i A - M. j, Y', strtotime($sv->modified));
                                        $disabled = $sv->disabled;
                                        $dp = $sv->profile;

                                        if ($disabled == 1) {
                                            $disabled = '<span class="badge bg-danger rounded-5 d-inline-block p-1"></span><span class="ms-2 text-danger">Disabled</span>';
                                        } else {
                                            $disabled = '<span class="badge bg-success rounded-5 d-inline-block p-1"></span><span class="ms-2 text-primary">Active</span>';
                                        }

                                        if ($dp != "" || !empty($dp)) {
                                            $pp = "../departments/users/" . $sup_id . " - " . $user . "/profile/" . $dp;
                                        } else {
                                            $pp = "../icons/dummy-profile.jpg";
                                        }

                                        echo '
                                            <tr>
                                            <td><a href="supervisor.php?user_id=' . $sup_id . '" class="text-decoration-none">' . $sup_id . '</a></td>
                                            <td><a href="supervisor.php?user_id=' . $sup_id . '" class="text-decoration-none">' . $user . '</a></td>
                                            <td><a href="' . $pp . '" target="_blank"><img src="' . $pp . '" alt="' . $dp . '" style="width: 40px; height: 40px; border-radius: 100%" class="object-fit-cover border border-2 border-danger" data-bs-toggle="tooltip" title="' . $user . '"></a></td>
                                            <td>' . $region . '</td>
                                            <td>' . $created . '</td>
                                            <td>'  . $disabled  . '</td>
                                            <td>
                                                <div class="dropdown">
                                                    <i class="bi bi-three-dots fs-5" data-bs-toggle="dropdown" style="cursor:pointer"></i>
                                                    <ul class="dropdown-menu">';
                                        if ($sv->disabled == 1) {
                                            echo '<li><a class="dropdown-item enable" href="#" data-id="' . $sup_id . '" user-name="' . $user . '">Enable</a></li>';
                                        } else {
                                            echo '<li><a class="dropdown-item disable" href="#" data-id="' . $sup_id . '" user-name="' . $user . '">Disabled</a></li>';
                                        }
                                        echo '<li><a class="dropdown-item bg-light-subtle" href="supervisor.php?user_id=' . $sup_id . '">View Profile</a></li>';
                                        echo '</ul>
                                                </div>
                                            </td>
                                        </tr>';
                                    }
                                }
                            }
                        }

                        ?>
                    </tbody>
                </table>
            </div>
            <br />
        </main>
    </section>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- BOOTSTRAP JQUERY -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- ALERTS -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- DATATABLES -->
    <script src="../lib/datatables/dataTables.js"></script>
    <script src="js/sidebar.js"></script>
    <script src="js/time.js"></script>
    <!-- UPDATE PROFILE -->
    <script src="js/superUpdate.js"></script>
    <!-- PROMPT FOR FIRST LOGIN -->
    <script src="js/superChangePass.js"></script>
    <!-- PROMPT FOR RECOVERY QUESTIONS -->
    <script src="js/superRecovery.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogoutSuper.js"></script>
    <!-- ADD VIEWER FORM -->
    <script src="js/addViewerForm.js"></script>
    <!-- ADD ADMIN FORM -->
    <script src="js/addAdminForm.js"></script>
    <!-- ADD DEPARTMENT -->
    <script src="js/addDept.js"></script>
    <!-- DISABLE & ENABLE SUPERVISOR -->
    <script src="js/enable_supervisor.js"></script>
    <script src="js/disable_supervisor.js"></script>
    <!-- ADD SUPER ADMIN FORM -->
    <script src="js/addAdminForm.js"></script>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="js/checkInternetConnection.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="./js/customLogoutAdmin.js"></script>

    <script>
        $(document).ready(function() {
            $("#myTable").DataTable();

            // FORMATTING VIEWERS INPUT
            document.getElementById('viewer').addEventListener('input', function(e) {
                // Convert the input to uppercase
                e.target.value = e.target.value.toUpperCase();

                // Allow only uppercase letters and spaces, replace any other character
                e.target.value = e.target.value.replace(/[^A-Z\s]/g, '');
            });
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

        // DISABLE SUBMIT BUTTON WHEN INPUTS IS EMPTY FOR UPDATE PASSWORD
        const form = document.getElementById("updateSuperAccount");
        const inputs = form.querySelectorAll("input");
        const saveBtn = document.getElementById("save");

        function checkForm() {
            let allFilled = true;

            inputs.forEach(input => {
                if (input.value.trim() === "") {
                    allFilled = false;
                }
            })
            saveBtn.disabled = !allFilled;
        }
        inputs.forEach(input => {
            input.addEventListener('input', checkForm);
        })

        checkForm();

        function convertToUppercase(inputField) {
            if (inputField && inputField.value) {
                inputField.value = inputField.value.replace(/[^a-zA-Z\s]/g, '').toUpperCase();
            }
        }
    </script>
</body>



</html>