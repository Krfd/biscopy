<?php

include("super_config.php");

$viewerKey = bin2hex(random_bytes(128));
$viewerToken = hash_hmac('sha256', "For new viewer", $viewerKey);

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

    <!-- CSS -->
    <link rel="stylesheet" href="css/shadow.css" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />

    <!-- Alerts -->
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />

    <!-- BOOTSTRAP ICONS -->
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        .form-control,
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
    <title>Analytics</title>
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
                    <!-- <li class="nav-link rounded-3">
                        <a href="super_drafts.php">
                            <i class="ms-3 bi bi-pencil-square fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Drafts</span>
                        </a>
                    </li> -->
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="super_analytics.php">
                            <i class="ms-3 bi bi-bar-chart-line-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Analytics</span>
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
                    <h1 class="fw-bold text-primary-emphasis">
                        Analytics
                    </h1>
                </div>
                <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
                    <i class="bi bi-arrow-clockwise d-md-none"></i><span class="d-none d-md-block">Refresh</span>
                </button>
            </div>
            <div>
                <div class="row mx-auto">
                    <div class="col-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><span class="fw-bold border-end pe-2 text-primary-emphasis">Total Proposals</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary-subtle shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="padding: 10px 16px">
                                        <i class="bi bi-folder-fill fs-3 text-primary-emphasis"></i>
                                    </div>
                                    <div class="ps-3" id="counter-section">
                                        <?php

                                        $totalProposal = $conn->prepare("SELECT COUNT(id) as totalProposal FROM form");
                                        $totalProposal->execute();

                                        $totalProposed = $totalProposal->fetch(PDO::FETCH_ASSOC);
                                        $total = $totalProposed['totalProposal'];
                                        echo '<h6 class="fw-bold fs-3 counter text-primary-emphasis">' . $total . '</h6>';
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><span class="fw-bold border-end pe-2 text-success-emphasis">Total Approved</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="bg-success-subtle shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="padding: 10px 16px">
                                        <i class="bi bi-clipboard-check-fill fs-3 text-success-emphasis"></i>
                                    </div>
                                    <div class="ps-3" id="counter-section">
                                        <?php

                                        $totalApproved = $conn->prepare("SELECT COUNT(id) as totalApproved FROM form WHERE status = 'Approved'");
                                        $totalApproved->execute();

                                        $approved = $totalApproved->fetch(PDO::FETCH_ASSOC);
                                        $approve = $approved['totalApproved'];
                                        echo '<h6 class="fw-bold fs-3 text-success counter">' . $approve . '</h6>';
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 mt-3 mt-lg-0">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><span class="fw-bold border-end pe-2 text-warning-emphasis">Total Processing</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="bg-warning-subtle shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="padding: 10px 16px">
                                        <i class="bi bi-hourglass-split fs-3 text-warning-emphasis"></i>
                                    </div>
                                    <div class="ps-3" id="counter-section">
                                        <?php

                                        $totalPending = $conn->prepare("SELECT COUNT(id) as totalPending FROM form WHERE status = 'Processing'");
                                        $totalPending->execute();

                                        $pending = $totalPending->fetch(PDO::FETCH_ASSOC);
                                        $processing = $pending['totalPending'];
                                        echo '<h6 class="fw-bold fs-3 text-warning counter">' . $processing . '</h6>';
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 mt-3 mt-lg-0">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><span class="fw-bold border-end pe-2 text-danger-emphasis">Total Rejected</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="bg-danger-subtle shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="padding: 10px 16px">
                                        <i class="bi bi-clipboard-x-fill fs-3 text-danger-emphasis"></i>
                                    </div>
                                    <div class="ps-3" id="counter-section">
                                        <?php

                                        $totalDeclined = $conn->prepare("SELECT COUNT(id) as totalDeclined FROM form WHERE status = 'Rejected'");
                                        $totalDeclined->execute();

                                        $declined = $totalDeclined->fetch(PDO::FETCH_ASSOC);
                                        $decline = $declined['totalDeclined'];
                                        echo '<h6 class="fw-bold fs-3 text-danger counter">' . $decline . '</h6>';
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container-fluid mt-3 mt-md-5 p-3">
                    <div id="proposal" style="height:400px;"></div>
                </div>
                <div class="container-fluid d-flex flex-column flex-md-row gap-3 justify-content-between mt-3 md-md-0 p-3">
                    <div id="status" style="width: 100%; height: 400px;"></div>
                    <div id="proposal_status" style="width: 100%; height: 400px;"></div>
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
    <script src="js/superUpdate.js"></script>
    <!-- ECHART -->
    <script src="../lib/echarts/echarts.min.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogoutSuper.js"></script>
    <!-- ADD VIEWER FORM -->
    <script src="js/addViewerForm.js"></script>
    <!-- ADD SUPER ADMIN FORM -->
    <script src="js/addAdminForm.js"></script>
    <!-- CHARTS -->
    <script src="js/analytics.js"></script>
    <!-- COUNTER -->
    <script src="js/counter.js"></script>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="js/checkInternetConnection.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="./js/customLogoutAdmin.js"></script>

    <script>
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

        // FORMATTING VIEWERS INPUT
        document.getElementById('viewer').addEventListener('input', function(e) {
            // Convert the input to uppercase
            e.target.value = e.target.value.toUpperCase();

            // Allow only uppercase letters and spaces, replace any other character
            e.target.value = e.target.value.replace(/[^A-Z\s]/g, '');
        });
    </script>
</body>

</html>