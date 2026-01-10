<?php

include("super_config.php");

$updateUserKey = bin2hex(random_bytes(128));
$updateUserToken = hash_hmac('sha256', 'For region', $updateUserKey);

$newAdminKey = bin2hex(random_bytes(128));
$newAdminToken = hash_hmac('sha256', 'For new admin', $newAdminKey);

$adminKey = bin2hex(random_bytes(128));
$adminToken = hash_hmac('sha256', 'Set admin to user', $adminKey);

$viewerKey = bin2hex(random_bytes(128));
$viewerToken = hash_hmac('sha256', "For new viewer", $viewerKey);

// REGION LIST
$regions = $conn->prepare("SELECT region FROM regionlist WHERE region != 'LUZON' ORDER BY region");
$regions->execute();

$regionArea = $regions->fetchAll(PDO::FETCH_OBJ);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User's Account</title>
    <link rel="icon" href="icons/logo.jpg" />
    <link rel="stylesheet" href="css/sidebar_style.css" />
    <link rel="stylesheet" href="css/style.css" />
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
    <!-- CREATE ADMIN MODAL -->
    <div class="modal fade" id="create_admin">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title fw-bold text-primary-emphasis">Create Admin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addAdmin" method="post" class="d-block mx-auto">
                        <input type="hidden" name="newAdminKey" value="<?php echo $newAdminKey ?>">
                        <input type="hidden" name="newAdminToken" value="<?php echo $newAdminToken ?>">
                        <div class="form-floating mt-3">
                            <input type="text" name="username" id="username" pattern="[A-Za-z\s]+"
                                title="Only letters and white spaces are allowed." placeholder="Username" class="form-control" autocomplete="off" required />
                            <label for="username" class="form-label">Username</label>
                        </div>
                        <div class="my-3">
                            <!-- <input type="text" class="form-control" name="region" value="HEAD OFFICE" required readonly> -->
                            <input type="text" class="form-control" name="region" placeholder="HEAD OFFICE" required>
                        </div>
                        <div class="row mb-3">
                            <?php

                            if ($regionArea) {
                                foreach ($regionArea as $area) {
                                    $areas =  $area->region;
                                    echo '<div class="col-md-6">
                                    <div class="mb-1">
                                        <div class="form-check d-flex align-items-baseline mb-1">
                                            <input type="checkbox" name="regions[]" id="' . $areas . '" class="form-check-input mt-1 me-2" value="' . $areas . '">
                                            <label for="' . $areas . '" class="form-check-label lh-sm">' . $areas . '</label>
                                        </div>
                                    </div>
                                </div>';
                                }
                            }
                            ?>
                        </div>
                        <button type="submit" name="addadmin" id="newUserBtn" class="btn btn-primary mt-2 w-100 d-block mx-auto" disabled>Create Admin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php

    $updateAdmin = $conn->prepare("SELECT user_id, admin, rm, region, areas FROM [user] ORDER BY user_id");
    $updateAdmin->execute();

    $fetchAdmins = $updateAdmin->fetchAll(PDO::FETCH_OBJ);

    if ($fetchAdmins) {
        foreach ($fetchAdmins as $admins) {
            $person_id = $admins->user_id;
            $admin_access = $admins->admin;
            $person_name = $admins->rm;
            $admin_region = $admins->region;
            $areaList = $admins->areas;

            $areaList = $admins->areas ?? '';
            $selectedAreas = array_map('trim', explode(',', $areaList));

            echo '<div class="modal fade p-4" id="modal_' . $person_id . '">
                <div class="modal-dialog" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <div class="modal-body p-4">
                        <div class="d-flex align-items-center">
                            <h5 class="text-center fw-bold text-secondary-emphasis text-center">Update User</h5>
                            <button class="btn btn-sm btn-close ms-auto" data-bs-dismiss="modal"></button>
                        </div>
                        <form id="setUser_' . $person_id . '" class="mt-3 mb-0" method="post">
                            <input type="hidden" name="user_id" value="' . $person_id . '">
                            <input type="hidden" name="person_name" value="' . $person_name . '">
                            <input type="hidden" name="adminKey" value="' . $adminKey . '">
                            <input type="hidden" name="adminToken" value="' . $adminToken . '">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="user" id="user_' . $person_id . '" placeholder="Username" required autocomplete="off" value="' . $person_name . '">
                                <label for="user_' . $person_id . '" class="form-label">Username</label>
                            </div>
                            <div class="form-floating mt-3">
                                <select class="form-select" name="role" id="role_' . $person_id . '" onchange="toggleRole(this, ' . $person_id . ')">';
            if ($admin_access == 1) {
                echo '<option value="admin" selected>Admin</option><option value="user">User</option>';
            } else {
                echo '<option value="user" selected>User</option><option value="admin">Admin</option>';
            }
            echo '</select><label class="form-label">Role</label>
                                    </div>
                                    <div class="form-floating mt-3">
                                        <input type="text" class="form-control" name="admin" id="admin_' . $person_id . '" value="HEAD OFFICE" readonly>
                                    </div>
                                    <div class="form-floating mt-3" id="regionContainer_' . $person_id . '" style="display: none;">
                                        <select class="form-select" id="regionSelection_' . $person_id . '" name="user_region" onchange="toggleRegion(this, ' . $person_id . ')">';
            if ($admin_access != 1) {
                echo '<option value="' . $admin_region . '" selected>' . $admin_region . '</option>';
            } else {
                echo '<option value="' . $admin_region . '" selected>No available region</option>';
            }
            // END OF OTHER REGION
            echo '</select>
                                <label class="form-label">Select a region</label>
                                </div><div class="flex nowrap p-0">
                                    <button type="submit" class="btn d-block mx-auto btn-link fs-6 text-decoration-none m-0 mt-3 rounded-0" id="submit_' . $person_id . '">
                                        <strong>Submit</strong>
                                    </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>';

            // AREAS
            echo '<div class="modal fade" id="areas_' . $person_id . '">
            <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-primary-emphasis">Update Area for ' . $person_name . '</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="updateAreas_' . $person_id . '" method="post" class="d-block mx-auto">
                        <input type="hidden" name="user_id" value="' . $person_id . '">
                        <div class="row mb-3">';
            if ($regionArea) {
                foreach ($regionArea as $area) {
                    $areas = $area->region;
                    $checked = in_array($areas, $selectedAreas) ? 'checked' : '';

                    echo '<div class="col-md-6">
                                    <div class="mb-1">
                                        <div class="form-check d-flex align-items-baseline mb-1">
                                            <input type="checkbox" name="areas[]" id="' . $person_id . '_' . $areas . '" class="form-check-input mt-1 me-2" value="' . $areas . '" ' . $checked . '>
                                            <label for="' . $person_id . '_' . $areas . '" class="form-check-label lh-sm">' . $areas . '</label>
                                        </div>
                                    </div>
                                </div>';
                }
            }

            echo '</div>
                        <button type="submit" name="updateAreas" class="btn btn-primary mt-2 w-100 d-block mx-auto">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>';
        }
    }

    include("super_profile.php");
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
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="super_users.php">
                            <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Users</span>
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
            <!-- FLOATING BUTTON -->
            <div class="floating-container">
                <button class="floating-button bg-primary" type="button" data-bs-toggle="modal" data-bs-target="#create_admin">
                    <i class="bi bi-plus-lg text-light"></i>
                </button>
            </div>
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px; cursor: pointer">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
                <div>
                    <h1 class="fw-bold text-primary-emphasis">Accounts</h1>
                </div>
                <div class="d-flex justify-content-center gap-1 d-block mx-0 mx-md-auto my-2 my-md-0 me-md-0">
                    <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
                        <i class="bi bi-arrow-clockwise d-md-none"></i><span class="d-none d-md-block">Refresh</span>
                    </button>
                </div>
            </div>
            <div class="table-responsive-sm mx-3 mx-md-0 table-container overall-progress">
                <table class="w-100 table-auto display shadow-sm table-responsive bg-light" id="myTable">
                    <thead class="text-start text-primary-emphasis">
                        <tr class="text-start">
                            <th>ID</th>
                            <th>Regional Manager</th>
                            <th>Profile</th>
                            <th>Region</th>
                            <th>Modified</th>
                            <th>Role</th>
                            <th style="width: 100px">Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $users = $conn->prepare("SELECT user_id, admin, rm, region, profile, disabled, modified, resigned FROM [user] ORDER BY user_id");
                        $users->execute();

                        $fetch = $users->fetchAll(PDO::FETCH_OBJ);

                        $regionLists = $conn->prepare("SELECT region FROM regionlist");
                        $regionLists->execute();

                        $fetchRegions = $regionLists->fetchAll(PDO::FETCH_COLUMN);

                        if ($fetch) {
                            foreach ($fetch as $user) {
                                $id = $user->user_id;
                                $admin = $user->admin;
                                $rm = $user->rm;
                                $region = $user->region;
                                $pp = $user->profile;
                                $created = date('h:i A - M. j, Y', strtotime($user->modified));
                                $resigned = $user->resigned;
                                $resign = '';
                                $areaOption = '';

                                if ($admin == 0 && empty($region)) {
                                    $userAccess = '<span class="badge bg-primary">Viewer</span>';
                                } elseif ($admin == 0 && !empty($region)) {
                                    $userAccess = '<span class="badge bg-info">User</span>';
                                } else {
                                    $userAccess = '<span class="badge bg-success">Administrator</span>';
                                }

                                if ($user->disabled == 1) {
                                    $option = '<li><a class="dropdown-item rounded-1 text-primary-emphasis enable" data-id=' . $id . '>Enable</a></li>';
                                    $status = '<span class="badge bg-danger rounded-5 d-inline-block p-1"></span><span class="ms-2 text-danger">Disabled</span>';
                                } else {
                                    $option = '<li><a class="dropdown-item rounded-1 text-primary-emphasis disable" data-id=' . $id . ' user-name=' . $rm . '>Disable</a></li>';
                                    $status = '<span class="badge bg-success rounded-5 d-inline-block p-1"></span><span class="ms-2 text-primary">Active</span>';
                                }

                                if ($pp == "" || empty($pp)) {
                                    $root = "../icons/dummy-profile.jpg";
                                } else {

                                    $checkDept = $conn->prepare("SELECT departments FROM dept");
                                    $checkDept->execute();

                                    $fetchDept = $checkDept->fetchAll(PDO::FETCH_COLUMN);

                                    if ($region == "" && !in_array($region, $fetchDept)) {
                                        $root = "../views/users/" . $id . ' - ' . $rm . '/profile/' . $pp;
                                    } else if (!empty($region) && (!empty($pp) || $pp != "")) {
                                        $root = "../users/" . $id . ' - ' . $rm . '/profile/' . $pp;
                                    } else {
                                        $root = "../icons/dummy-profile.jpg";
                                    }
                                    if (in_array($region, $fetchDept)) {
                                        $root = "../departments/users/" . $id . ' - ' . $rm . '/profile/' . $pp;
                                    }
                                }

                                $update = '<li><a class="dropdown-item rounded-1 text-primary-emphasis" data-bs-toggle="modal" data-bs-target="#modal_' . $id . '" href="#">Update</a></li>';
                                $reset = '<li><a class="dropdown-item rounded-1 text-primary-emphasis reset" data-id="' . $id . '" data-user="' . $rm . '" href="#">Reset Password</a></li>';
                                if ($resigned == 0) {
                                    $resign = '<li><a class="dropdown-item rounded-1 text-primary-emphasis resign" data-id="' . $id . '" href="#">Remove</a></li>';
                                }

                                if (!empty($region) && !in_array($region, $fetchRegions)) {
                                    $update = '';
                                    $resign = '';
                                }

                                if (empty($region)) {
                                    $region = "HEAD OFFICE";
                                    $update = "";
                                    $resign = '';
                                }

                                if ($admin == 1) {
                                    $areaOption = '<li><a class="dropdown-item rounded-1 text-primary-emphasis" data-bs-toggle="modal" data-bs-target="#areas_' . $id . '" href="#">Update Areas</a></li>';
                                }

                                $rowClass = $resigned == 1 ? 'class="bg-secondary-subtle"' : '';

                                echo '<tr ' . $rowClass . '>
                                        <td>' . $id . '</td>
                                        <td>' . $rm . '</td>
                                        <td><a href="' . $root . '" target="_blank" class="text-decoration-none" data-bs-toggle="tooltip" title="' . $rm . '"><img src="' . $root . '" style="width: 40px; height: 40px; border-radius: 100%" class="border border-2 border-primary object-fit-cover"></a></td>
                                        <td>' . $region . '</td>
                                        <td style="width: 200px">' . $created . '</td>
                                        <td>' . $userAccess . '</td>
                                        <td>' . $status . '</td>
                                        <td>
                                        <div class="dropdown col-1 rounded-3">
                                            <i class="bi bi-three-dots fs-5" data-bs-toggle="dropdown" style="cursor:pointer"></i>';
                                if ($resigned != 1) {
                                    echo '<ul class="dropdown-menu px-1 shadow" style="cursor: pointer">
                                            ' . $option . $update . $reset . $resign . $areaOption . '
                                            </ul>';
                                }
                                echo '</div>
                                        </td>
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
    <!-- SIDEBAR -->
    <script src="js/sidebar.js"></script>
    <!-- TIME -->
    <script src="js/time.js"></script>
    <!-- UPDATE ACCOUNT -->
    <script src="js/superUpdate.js"></script>
    <!-- ADD ADMIN -->
    <script src="js/addAdmin.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogoutSuper.js"></script>
    <!-- SET ADMIN TO USER -->
    <script src="js/updateAccess.js"></script>
    <!-- UPDATE AREAS -->
    <script src="js/updateAreas.js"></script>
    <!-- ADD VIEWER FORM -->
    <script src="js/addViewerForm.js"></script>
    <!-- ADD SUPER ADMIN FORM -->
    <script src="js/addAdminForm.js"></script>
    <!-- RESET USER PASSWORD -->
    <script src="js/resetUserPassword.js"></script>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="js/checkInternetConnection.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="./js/customLogoutAdmin.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Iterate through each modal (for each user)
            const modals = document.querySelectorAll("[id^='modal_']");
            modals.forEach(modal => {
                const personId = modal.id.split('_')[1]; // Extract the personId from the modal's ID
                const roleSelect = document.getElementById('role_' + personId);

                // Trigger the role toggle on page load based on the initial role
                toggleRole(roleSelect, personId);
            });
        });

        function toggleRole(selectElement, personId) {
            const role = selectElement.value;

            // Get references to the elements
            const regionContainer = document.getElementById('regionContainer_' + personId);
            const adminField = document.getElementById('admin_' + personId);
            const regionSelection = document.getElementById("regionSelection_" + personId);
            const submitButton = document.querySelector(`#setUser_${personId} button[type="submit"`);

            // Make sure the elements exist before proceeding
            if (regionContainer && adminField) {
                if (role === 'admin') {
                    // Show the admin input (HEAD OFFICE) and hide the region select
                    regionContainer.style.display = 'none'; // Hide region dropdown
                    adminField.style.display = 'block'; // Show the "HEAD OFFICE" input field

                    submitButton.disabled = false

                } else {
                    // Hide the admin input and show the region select dropdown
                    regionContainer.style.display = 'block'; // Show region dropdown
                    adminField.style.display = 'none'; // Hide the "HEAD OFFICE" input field

                    fetchRegions(personId, submitButton);
                }
            } else {
                console.error('Error: Missing element(s) for personId ' + personId);
            }
        }

        function fetchRegions(personId) {
            // Use the Fetch API to get the regions from the server
            fetch('api/fetchRegions.php') // Replace with the actual PHP script URL
                .then(response => response.json()) // Parse the response as JSON
                .then(data => {

                    const regionSelect = document.getElementById("regionSelection_" + personId);
                    const submitButton = document.getElementById("submit_" + personId);

                    if (regionSelect) {
                        regionSelect.innerHTML = '';


                        if (data.length === 0) {
                            submitButton.disabled = true
                        }

                        if (data && Array.isArray(data) && data.length > 0) {
                            const defaultOption = document.createElement('option');
                            defaultOption.value = '';
                            defaultOption.textContent = 'Select region';
                            defaultOption.selected = true
                            regionSelect.appendChild(defaultOption);

                            data.forEach(region => {
                                const option = document.createElement('option');
                                option.textContent = region;
                                option.value = region;
                                regionSelect.appendChild(option);
                            })
                            submitButton.disabled = false
                        } else {
                            const option = document.createElement('option');
                            option.textContent = 'No available region';
                            option.value = '';
                            option.selected = true
                            regionSelect.appendChild(option);
                        }
                    }
                })
                .catch(error => console.error('Error fetching regions:', error));
        }

        // FOR OTHERS IN TOGGLE REGION
        function toggleRegion(region, regionId) {
            const regionSelect = document.getElementById("regionSelection_" + regionId)
            regionContainer.classList.add("d-none")
        }

        $("#myTable").DataTable({
            "pageLength": 100,
        });

        // Ensure regions are loaded when modal is opened
        document.addEventListener("DOMContentLoaded", () => {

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

            // DISABLE A USER

            // Update the account accessibility of the user
            $(".disable").click(function(e) {
                e.preventDefault();

                var user_id = $(this).attr("data-id");
                var username = $(this).attr("user-name");

                Swal.fire({
                    title: "Disable " + username + "'s" + " account?",
                    text: "Account disabling blocks login, but preserves " + username + "'s proposals",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Confirm",
                    confirmButtonColor: "#45eb45",
                    cancelButtonText: "Cancel",
                    cancelButtonColor: "#d33",
                    allowOutsideClick: false,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "GET",
                            url: "function/super_disable.php",
                            data: {
                                id: user_id
                            },
                            success: function(res) {
                                if (res == "ok") {
                                    Swal.fire({
                                        icon: "success",
                                        iconColor: "#28a745",
                                        title: "Success",
                                        text: "User has been disabled",
                                        confirmButtonText: "Continue",
                                        allowOutsideClick: false,
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: res,
                                        confirmButtonColor: "#d33",
                                        confirmButtonText: "Try Again",
                                        allowOutsideClick: false,
                                    }).then(() => {
                                        location.reload();
                                    });
                                }
                            }
                        })
                    }
                })
            })

            $(".enable").click(function(e) {
                e.preventDefault();

                var user_id = $(this).attr("data-id");

                Swal.fire({
                    title: "Enable this user?",
                    text: "Enabling this account allows user to access the system.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Confirm",
                    confirmButtonColor: "#45eb45",
                    cancelButtonText: "Cancel",
                    cancelButtonColor: "#d33",
                    allowOutsideClick: false,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "GET",
                            url: "function/super_enable.php",
                            data: {
                                id: user_id
                            },
                            success: function(res) {

                                if (res == "ok") {
                                    Swal.fire({
                                        icon: "success",
                                        title: "Success",
                                        iconColor: "#28a745",
                                        text: "User has been enabled",
                                        confirmButtonText: "Continue",
                                        allowOutsideClick: false,
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: res,
                                        confirmButtonColor: "#d33",
                                        confirmButtonText: "Try Again",
                                        allowOutsideClick: false,
                                    }).then(() => {
                                        location.reload();
                                    });
                                }
                            }
                        })
                    }
                })
            })

            $(".resign").click(function(e) {
                e.preventDefault();

                var user_id = $(this).attr("data-id");

                Swal.fire({
                    title: "Remove this user?",
                    text: "This action will remove the user to the system.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Confirm",
                    confirmButtonColor: "#45eb45",
                    cancelButtonText: "Cancel",
                    cancelButtonColor: "#d33",
                    allowOutsideClick: false,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "GET",
                            url: "function/resigned.php",
                            data: {
                                id: user_id
                            },
                            success: function(res) {

                                if (res == "done") {
                                    Swal.fire({
                                        icon: "success",
                                        iconColor: "#28a745",
                                        title: "Success",
                                        text: "User has been removed",
                                        // confirmButtonColor: "#45eb45",
                                        confirmButtonText: "Continue",
                                        allowOutsideClick: false,
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: res,
                                        confirmButtonColor: "#d33",
                                        confirmButtonText: "Try Again",
                                        allowOutsideClick: false,
                                    }).then(() => {
                                        location.reload();
                                    });
                                }
                            }
                        })
                    }
                })
            })

            const usernameFields = document.querySelectorAll('[id^="user_"]');

            usernameFields.forEach(function(usernameField) {

                const form = usernameField.closest('form');
                const submitBtn = form.querySelector('button[type="submit"]');

                function toggleSubmitButton() {
                    if (usernameField.value.trim() !== '') {
                        submitBtn.disabled = false;
                    } else {
                        submitBtn.disabled = true;
                    }
                }

                usernameField.addEventListener('input', toggleSubmitButton);
            });

            // Get references to the input field and submit button
            const username = document.getElementById('username');
            const addAdminBtn = document.getElementById('newUserBtn');

            // Function to check input value and enable/disable the submit button
            function checkInput() {
                if (username.value.trim() !== '') {
                    addAdminBtn.disabled = false; // Enable the button
                } else {
                    addAdminBtn.disabled = true; // Disable the button
                }
            }
            // Event listener to monitor changes in the input field
            username.addEventListener('input', checkInput);

            // FORMATTING VIEWERS INPUT
            document.getElementById('viewer').addEventListener('input', function(e) {
                // Convert the input to uppercase
                e.target.value = e.target.value.toUpperCase();

                // Allow only uppercase letters and spaces, replace any other character
                e.target.value = e.target.value.replace(/[^A-Z\s]/g, '');
            });
        });

        // TO UPPERCASE
        document.getElementById("username").addEventListener("input", function() {
            this.value = this.value.toUpperCase();
        })

        const usernameFields = document.querySelectorAll('[id^="user_"]');
        // Function to force uppercase
        function toUpperCase(event) {
            const regex = /^[A-Za-z\s]*$/;

            if (!regex.test(event.target.value)) {
                event.target.value = event.target.value.replace(/[^A-Za-z\s]/g, '');
            }
            event.target.value = event.target.value.toUpperCase();
        }
        usernameFields.forEach(function(usernameField) {
            usernameField.addEventListener('input', toUpperCase);
        });
    </script>
</body>

</html>