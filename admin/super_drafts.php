<?php

include("super_config.php");

$viewerKey = bin2hex(random_bytes(128));
$viewerToken = hash_hmac('sha256', "For new viewer", $viewerKey);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Drafts</title>
    <!-- ICON -->
    <link rel="icon" href="icons/logo.jpg" />

    <!-- SIDEBAR CSS -->
    <link rel="stylesheet" href="css/sidebar_style.css" />

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css" />

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />

    <!-- DATATABLES -->
    <link rel="stylesheet" href="../lib/datatables/dataTables.css" />

    <!-- BOOTSTRAP ICONS -->
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        .table-container {
            max-height: 75vh;
            /* Set your desired height */
            overflow-y: auto;
            /* Enables vertical scrolling */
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

        @media (min-width: 1200px) {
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
        }
    </style>
</head>

<body>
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
    <?php include("super_profile.php"); ?>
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
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="super_drafts.php">
                            <i class="ms-3 bi bi-pencil-square fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Drafts</span>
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
                    <li class="nav-link rounded-3">
                        <a href="super_department.php">
                            <i class="ms-3 bi bi-people-fill fs-4 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Departments</span>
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
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
                <h1 class="fw-bold text-primary-emphasis">Drafts</h1>
                <div class="d-flex justify-content-center gap-1 d-block mx-0 mx-md-auto my-2 my-md-0 me-md-0">
                    <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
                        <i class="bi bi-arrow-clockwise d-md-none"></i><span class="d-none d-md-block">Refresh</span>
                    </button>
                </div>
            </div>
            <div class="table-responsive-sm mx-3 mx-md-0 table-container overall-progress">
                <table class="w-100 table-auto display shadow-sm bg-light" id="myTable">
                    <thead class="text-primary-emphasis">
                        <tr>
                            <th>ID</th>
                            <th>Branch</th>
                            <th>Type</th>
                            <th>Created</th>
                            <th>Modified</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $users = $conn->prepare("SELECT id, user_id, branch, branch_status, created, modified FROM drafts WHERE removed = 0 AND isProposal = 0 ORDER BY id");
                        $users->execute();

                        $fetchForms = $users->fetchAll(PDO::FETCH_OBJ);

                        if ($fetchForms) {
                            foreach ($fetchForms as $user) {

                                $id = $user->id;
                                $user_id = $user->user_id;
                                $file = $user->branch;
                                $state = $user->branch_status;
                                $created = date('h:i A - M. j, Y', strtotime($user->created));
                                $modified = date('h:i A - M. j, Y', strtotime($user->modified));

                                echo '<tr>
                                    <td>' . $id . '</td>
                                    <td>' . $file . '</td>
                                    <td>' . $state . '</td>
                                    <td>' . $created . '</td>
                                    <td>' . $modified . '</td></tr>';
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
    <script src="js/superUpdate.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogoutSuper.js"></script>
    <!-- ADD VIEWER FORM -->
    <script src="js/addViewerForm.js"></script>
    <!-- ADD SUPER ADMIN FORM -->
    <script src="js/addAdminForm.js"></script>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="js/checkInternetConnection.js"></script>
    <script>
        $("#myTable").DataTable({
            "pageLength": 100,
        });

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

        const form = document.getElementById("updateSuperAccount");
        const inputs = form.querySelectorAll("input");
        const saveBtn = document.getElementById("save");

        function checkForm() {
            let allFilled = true;
            inputs.forEach(input => {
                if (input.value.trim() === "") {
                    allFilled = false;
                }
            });

            saveBtn.disabled = !allFilled;
        }

        inputs.forEach(input => {
            input.addEventListener('input', checkForm);
        });

        checkForm();


        document.getElementById('viewer').addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
            e.target.value = e.target.value.replace(/[^A-Z\s]/g, '');
        });

        function restrictAndUppercaseInput(event) {
            const input = event.target;

            input.value = input.value.replace(/[^A-Za-z\s]/g, '');
        }

        const inputFields = document.querySelectorAll('.form-control');

        inputFields.forEach(input => {
            input.addEventListener('input', restrictAndUppercaseInput);
        });
    </script>
</body>

</html>