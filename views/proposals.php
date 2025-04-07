<?php

include("functions/config.php");

$changePassKey = bin2hex(random_bytes(128));
$changePassToken = hash_hmac('sha256', 'For first login', $changePassKey);

$recoveryPassKey = bin2hex(random_bytes(128));
$recoveryPassToken = hash_hmac('sha256', 'For recovery questions', $recoveryPassKey);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proposals</title>
    <!-- Icon -->
    <link rel="icon" href="../icons/logo.jpg" />

    <!-- CSS -->
    <link rel="stylesheet" href="css/sidebar_style.css" />

    <!-- INPUT SHADOW CSS -->
    <link rel="stylesheet" href="css/shadow.css" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />

    <!-- Datatables CSS -->
    <link rel="stylesheet" href="../lib/datatables/dataTables.css" />

    <!-- Alerts -->
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />

    <!-- BOOTSTRAP ICONS -->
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
    </style>
</head>

<body>
    <?php
    if ($reset == 1) {  ?>
        <div
            class="modal p-4 py-md-5 fade"
            data-bs-backdrop="static" data-bs-keyboard="false" id="reset"
            tabindex="-1"
            role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content rounded-3 shadow">
                    <div class="modal-body p-4">
                        <h5 class="mb-0 text-center fw-bold">Recovery Questions</h5>
                        <p class="mb-0 text-center mt-3">
                            To ensure your account's password, please answer the following question. This helps us verify your identity and protect your personal information.
                        </p>
                        <form id="recoveryPass" method="post" class="mt-3">
                            <input type="hidden" name="recoveryPassKey" value="<?php echo $recoveryPassKey ?>" required>
                            <input type="hidden" name="recoveryPassToken" value="<?php echo $recoveryPassToken ?>" required>
                            <input type="hidden" name="user_id" value="<?php echo $user_id ?>" required>
                            <input type="hidden" name="name" value="<?php echo $userName ?>" required>
                            <div class="form-floating">
                                <input type="text" name="q1" id="q1" class="form-control" placeholder="What is your Mother's maiden name?" required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                                <label for="q1" class="form-label">What is your Mother's maiden name?</label>
                            </div>
                            <div class="form-floating mt-3">
                                <input type="text" name="q2" id="q2" class="form-control" placeholder="What was the name of your first pet?" required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                                <label for="q2" class="form-label">What was the name of your first pet?</label>
                            </div>
                            <div class="form-floating mt-3">
                                <input type="text" name="q3" id="q3" class="form-control" placeholder="What is your favorite food?" required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                                <label for="q3" class="form-label">What is your favorite food?</label>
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
            data-bs-backdrop="static" data-bs-keyboard="false" id="modal"
            tabindex="-1"
            role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content rounded-3 shadow">
                    <div class="modal-body p-4">
                        <h5 class="mb-0 text-center fw-bold">Change Password</h5>
                        <p class="mb-0 text-center mt-3">
                            We recommend to change your password <br>the first time you log in.
                        </p>
                        <form id="viewerFirstLoginPass" method="post" class="mt-3">
                            <input type="hidden" name="changePassKey" value="<?php echo $changePassKey ?>" required>
                            <input type="hidden" name="changePassToken" value="<?php echo $changePassToken ?>" required>
                            <input type="hidden" name="viewerId" value="<?php echo $user_id ?>" required>
                            <div class="input-group">
                                <div class="form-floating">
                                    <input type="password" name="newPassword" id="newPassword" class="form-control" placeholder="New Password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." required autocomplete="off" maxlength="20">
                                    <label for="newPassword" class="form-label">New Password</label>
                                </div>
                                <span class="input-group-text" style="cursor: pointer">
                                    <i class="bi bi-eye-slash-fill" data-bs-toggle="tooltip" title="Show Password" id="showNewPassword"></i>
                                </span>
                            </div>
                            <div class="input-group mt-3">
                                <div class="form-floating ">
                                    <input type="password" name="confirmPassword" id="confirmPassword" class="form-control" placeholder="Confirm Password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." required autocomplete="off" maxlength="20">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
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
    ?>

    <nav class="sidebar close h-auto">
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
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="#">
                            <i class="ms-3 bi bi-folder-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Proposals</span>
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
                </ul>
            </div>
            <hr>
            <div class="bottom-content gap-5 d-flex flex-column gap-5 gap-md-3">
                <li class="nav-link rounded-3">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#logout">
                        <i class="ms-3 bi bi-door-closed-fill fs-3 text-primary-emphasis"></i>
                        <span class="text text-primary ms-2">Logout</span>
                    </a>
                </li>
                <li>
                    <div class="text-start ms-2 text-primary-emphasis">
                        <small id="date"></small>
                        <br>
                        <small id="time"></small>
                    </div>
                </li>
                <div class="ms-2 mt-5 mt-md-0">
                    <small style="font-weight: 400; font-size: .7rem; color: darkgrey">BPHUB Version 1.0</small>
                </div>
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

    <section class="home slate" id="printableArea">
        <main class="container-fluid p-0 p-md-3 p-lg-5 pt-3 slate">
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-end border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
                <div>
                    <h1 class="fw-bold text-primary-emphasis">Proposals</h1>
                </div>
                <div class="d-flex justify-content-end justify-content-md-center gap-1 d-block mx-md-auto mx-0 my-2 my-md-0 me-md-0">
                    <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
                        <i class="bi bi-arrow-clockwise d-block d-md-none"></i><span class="d-none d-md-block">Refresh</span>
                    </button>
                </div>
            </div>
            <div class="table-responsive-sm mx-3 mx-md-0">
                <table class="w-100 table-auto table-striped display shadow-sm bg-light" id="myTable">
                    <thead class="text-primary-emphasis">
                        <tr>
                            <th>ID</th>
                            <th>Regional Manager</th>
                            <th>Branch</th>
                            <th>Province</th>
                            <th>Municipality</th>
                            <th>Barangay</th>
                            <th>Modified</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $proposal = $conn->prepare("SELECT id, user_id, manager, branch, province, municipality, brgy, status, modified  FROM form WHERE cancelled = 0 ORDER BY id DESC");
                        $proposal->execute();

                        $fetchProposal = $proposal->fetchAll(PDO::FETCH_OBJ);

                        if (count($fetchProposal) > 0) {
                            foreach ($fetchProposal as $form) {

                                $proposal_id = $form->id;
                                $user_id = $form->user_id;
                                $rm = $form->manager;
                                $branch = $form->branch;
                                $prov = $form->province;
                                $mncplty = $form->municipality;
                                $brgy = $form->brgy;
                                $modified = date('h:i A - M. d, y', strtotime($form->modified));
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

                                echo '
                                <tr>
                                <td>' . $proposal_id . '</td>
                                <td>
                                    <a href="userForm.php?rm_id=' . $user_id . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $rm . '</a>
                                </td>
                                    <td><a href="userForm.php?rm_id=' . $user_id . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $branch . '</a></td>
                                    <td><a href="userForm.php?rm_id=' . $user_id . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $prov . '</a></td>
                                    <td><a href="userForm.php?rm_id=' . $user_id . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $mncplty . '</a></td>
                                    <td><a href="userForm.php?rm_id=' . $user_id . '&form_id=' . $proposal_id . '" class="text-decoration-none text-dark">' . $brgy . '</a></td>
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

    <!-- Bootstrap JavaScript -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap JQuery -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- ALERTS -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- Datatables -->
    <script src="../lib/datatables/dataTables.js"></script>
    <script src="js/sidebar.js"></script>
    <script src="js/time.js"></script>
    <!-- PROMPT FOR RECOVERY QUESTIONS -->
    <script src="js/recovery.js"></script>
    <!-- FIRST LOGIN PASSWORD -->
    <script src="js/firstLoginPass.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $("#myTable").DataTable();

            // FOR FIRST TIME LOG IN
            <?php if ($firstLogin == 1) { ?>
                var myModal = new bootstrap.Modal(document.getElementById('modal'));
                myModal.show();
            <?php } elseif ($reset == 1) { ?>
                var resetModal = new bootstrap.Modal(document.getElementById("reset"));
                resetModal.show();
            <?php } ?>

            const newPassInput = document.getElementById('newPassword');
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
            }
        })

        function convertToUppercase(inputField) {
            // Make sure inputField is the input element and convert its value to uppercase
            if (inputField && inputField.value) {
                inputField.value = inputField.value.toUpperCase();
            }
        }
    </script>
</body>



</html>