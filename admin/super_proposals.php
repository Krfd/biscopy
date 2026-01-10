<?php

include("super_config.php");

$changePassKey = bin2hex(random_bytes(128));
$changePassToken = hash_hmac('sha256', "For first login of super admin", $changePassKey);

$recoveryPassKey = bin2hex(random_bytes(128));
$recoveryPassToken = hash_hmac('sha256', "For recovery questions", $recoveryPassKey);

$viewerKey = bin2hex(random_bytes(128));
$viewerToken = hash_hmac('sha256', "For new viewer", $viewerKey);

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
    <?php
    if ($reset == 1) {  ?>
        <div
            class="modal p-4 py-md-5 fade"
            data-bs-backdrop="static"
            data-bs-keyboard="false" id="reset"
            tabindex="-1"
            role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content rounded-3 shadow">
                    <div class="modal-body p-4">
                        <h5 class="mb-0 text-center fw-bold">Recovery Questions</h5>
                        <p class="mb-0 text-center mt-3">
                            Complete your account setup by answering recovery questions.
                        </p>
                        <form id="superRecoveryPass" method="post" class="mt-3">
                            <input type="hidden" name="recoveryPassKey" value="<?php echo $recoveryPassKey ?>" required>
                            <input type="hidden" name="recoveryPassToken" value="<?php echo $recoveryPassToken ?>" required>
                            <input type="hidden" name="recoveryPass_id" value="<?php echo $user_id ?>" required>
                            <input type="hidden" name="name" value="<?php echo $username ?>" required>
                            <div class="form-floating">
                                <input type="text" name="username" id="username" class="form-control" placeholder="Enter username" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                                <label for="username" class="form-label">Enter username</label>
                            </div>
                            <div class="form-floating mt-3">
                                <input type="text" name="q1" id="q1" class="form-control" placeholder="First pet of your sister/brother?" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                                <label for="q1" class="form-label">First pet of your sister/brother?</label>
                            </div>
                            <div class="form-floating mt-3">
                                <input type="text" name="q2" id="q2" class="form-control" placeholder="Favorite place to visit?" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                                <label for="q2" class="form-label">Favorite place to visit?</label>
                            </div>
                            <div class="flex-nowrap p-0">
                                <button
                                    type="submit"
                                    class="btn d-block mx-auto btn-link fs-6 text-decoration-none m-0 mt-3 rounded-0" id="recoveryBtn">
                                    <strong>Submit</strong>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }
    ?>
    <?php
    if ($firstLogin == 1) {
    ?>
        <div
            class="modal p-4 py-md-5 fade"
            data-bs-backdrop="static"
            data-bs-keyboard="false" id="modal"
            tabindex="-1"
            role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content rounded-3 shadow">
                    <div class="modal-body p-4">
                        <h5 class="mb-0 text-center fw-bold">Change Password</h5>
                        <p class="mb-0 text-center mt-3">
                            We recommend to change your password <br>the first time you log in.
                        </p>
                        <form id="changePass" method="post" class="mt-3">
                            <input type="hidden" name="changePassKey" value="<?php echo $changePassKey ?>" required>
                            <input type="hidden" name="changePassToken" value="<?php echo $changePassToken ?>" required>
                            <input type="hidden" name="changePass_id" value="<?php echo $user_id ?>" required>
                            <input type="hidden" name="reset" value="<?php echo $reset ?>" required>
                            <div class="input-group">
                                <div class="form-floating">
                                    <input type="password" name="new" id="new" class="form-control" placeholder="New Password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." required autocomplete="off">
                                    <label for="new" class="form-label">New Password</label>
                                </div>
                                <span class="input-group-text" style="cursor: pointer">
                                    <i class="bi bi-eye-slash-fill" data-bs-toggle="tooltip" title="Show Password" id="showNewPassword"></i>
                                </span>
                            </div>
                            <div class="input-group mt-3">
                                <div class="form-floating ">
                                    <input type="password" name="confirmPassword" id="confirmPassword" class="form-control" placeholder="Confirm New Password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." required autocomplete="off">
                                    <label for="confirmPassword" class="form-label">Confirm New Password</label>
                                </div>
                                <span class="input-group-text" style="cursor: pointer">
                                    <i class="bi bi-eye-slash-fill" data-bs-toggle="tooltip" title="Show Password" id="showConfirmPassword"></i>
                                </span>
                            </div>
                            <div class="flex-nowrap p-0">
                                <button
                                    type="submit"
                                    class="btn d-block mx-auto btn-link fs-6 text-decoration-none m-0 mt-3 rounded-0" id="savePassBtn">
                                    <strong>Save Password</strong>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }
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
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="super_proposals.php">
                            <i class="ms-3 bi bi-folder-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Proposals</span>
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
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px; cursor: pointer">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
                <h1 class="fw-bold text-primary-emphasis">Proposals</h1>
                <div class="d-flex justify-content-end justify-content-md-center gap-1 d-block mx-md-auto mx-0 my-2 my-md-0 me-md-0">
                    <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
                        <i class="bi bi-arrow-clockwise d-block d-md-none"></i><span class="d-none d-md-block">Refresh</span>
                    </button>
                </div>
            </div>
            <div class="table-responsive mx-3 mx-md-0 table-container overall-progress">
                <table class="w-100 table-auto table-striped display shadow-sm bg-light" id="myTable">
                    <thead class="text-primary-emphasis">
                        <tr>
                            <th>ID</th>
                            <th>Regional Manager</th>
                            <th>Profile</th>
                            <th>Branch</th>
                            <th>Type</th>
                            <th>Province</th>
                            <th>Municipality</th>
                            <th>Barangay</th>
                            <th>Modified</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $proposal = $conn->prepare("SELECT id, user_id, manager, branch, branch_status, province, municipality, brgy, modified, status 
                        FROM form WHERE cancelled = 0 
                        -- AND (
                        --     (
                        --         area IN ('SOUTHERN LUZON', 'NORTHERN LUZON', 'SOUTH NCR & CAVITE') AND tagged = 1
                        --     )
                        -- OR
                        --     (
                        --         area NOT IN ('SOUTHERN LUZON', 'NORTHERN LUZON', 'SOUTH NCR & CAVITE') AND tagged = 0
                        --     )
                        -- )
                        ORDER BY id DESC");
                        $proposal->execute();

                        $fetchProposals = $proposal->fetchAll(PDO::FETCH_OBJ);

                        if ($fetchProposals) {
                            foreach ($fetchProposals as $form) {

                                $proposal_id = $form->id;
                                $userId = $form->user_id;
                                $rm = $form->manager;
                                $branch = $form->branch;
                                $branch_status = $form->branch_status;
                                $prov = $form->province;
                                $mncplty = $form->municipality;
                                $brgy = $form->brgy;
                                $modified = date('h:i A - M. j, Y', strtotime($form->modified));
                                $status = $form->status;

                                switch ($status) {
                                    case "New":
                                        $status = '<span class="badge bg-primary">' . $status . '</span>';
                                        break;
                                    case "Processing":
                                        $status = '<span class="badge bg-warning">' . $status . '</span>';
                                        break;
                                    case "Approved":
                                        $status = '<span class="badge bg-success">' . $status . '</span>';
                                        break;
                                    default:
                                        $status = '<span class="badge bg-danger">' . $status . '</span>';
                                }

                                $userProfile = $conn->prepare("SELECT profile FROM [user] WHERE user_id = :user_id");
                                $userProfile->bindParam(":user_id", $userId);
                                $userProfile->execute();

                                $pp = $userProfile->fetchColumn();

                                if ($pp == "" || empty($pp)) {
                                    $root = "../icons/dummy-profile.jpg";
                                } else {
                                    $root = "../users/" . $userId . ' - ' . $rm . '/profile/' . $pp;
                                }

                                echo '
                                <tr>
                                <td>' . $proposal_id . '</td>
                                <td>
                                    <a href="superUserForm.php?rm_id=' . $userId . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $rm . '</a>
                                </td>
                                <td><a href="' . $root . '" target="_blank" class="text-decoration-none text-dark"><img src="' . $root . '" style="width: 40px; height: 40px; border-radius: 100%" class="border border-2 border-primary object-fit-cover"></a></td>
                                    <td><a href="superUserForm.php?rm_id=' . $userId . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $branch . '</a></td>
                                    <td><a href="superUserForm.php?rm_id=' . $userId . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $branch_status . '</a></td>
                                    <td><a href="superUserForm.php?rm_id=' . $userId . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $prov . '</a></td>
                                    <td><a href="superUserForm.php?rm_id=' . $userId . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $mncplty . '</a></td>
                                    <td><a href="superUserForm.php?rm_id=' . $userId . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $brgy . '</a></td>
                                    <td style="width: 200px">'  . $modified  . '</td>
                                    <td>'  . $status  . '</td>
                                </tr>';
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
            $("#myTable").DataTable({
                "pageLength": 50,
                order: [
                    [0, "desc"]
                ]
            });

            <?php if ($firstLogin == 1) { ?>
                var myModal = new bootstrap.Modal(document.getElementById('modal'));
                myModal.show();
            <?php } ?>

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

            const newPassInput = document.getElementById('new');
            const confirmPassInput = document.getElementById('confirmPassword');
            const showNewPass = document.getElementById('showNewPassword');
            const showConfirmPass = document.getElementById('showConfirmPassword');

            if (showNewPass) {
                showNewPass.addEventListener('click', function(e) {
                    e.preventDefault();

                    if (newPassInput.type == "password") {
                        newPassInput.type = "text";

                        showNewPass.classList.remove("bi-eye-slash-fill");
                        showNewPass.classList.add("bi-eye-fill")
                    } else {
                        newPassInput.type = "password";

                        showNewPass.classList.remove("bi-eye-fill")
                        showNewPass.classList.add("bi-eye-slash-fill");
                    }
                })
            } else {
                return;
            }

            if (showConfirmPass) {
                showConfirmPass.addEventListener('click', function(e) {
                    e.preventDefault();

                    if (confirmPassInput.type == "password") {
                        confirmPassInput.type = "text";

                        showConfirmPass.classList.remove("bi-eye-slash-fill");
                        showConfirmPass.classList.add("bi-eye-fill")
                    } else {
                        confirmPassInput.type = "password";

                        showConfirmPass.classList.remove("bi-eye-slash-fill");
                        showConfirmPass.classList.add("bi-eye-fill")
                    }
                })
            } else {
                return;
            }

            // FORMATTING VIEWERS INPUT
            document.getElementById('viewer').addEventListener('input', function(e) {
                // Convert the input to uppercase
                e.target.value = e.target.value.toUpperCase();

                // Allow only uppercase letters and spaces, replace any other character
                e.target.value = e.target.value.replace(/[^A-Z\s]/g, '');
            });
        })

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
            // Make sure inputField is the input element and convert its value to uppercase
            if (inputField && inputField.value) {
                inputField.value = inputField.value.toUpperCase();
            }
        }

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