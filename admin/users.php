<?php

include("config.php");
$key = bin2hex(random_bytes(128));
$token = hash_hmac('sha256', 'For new user', $key);

$updateKey = bin2hex(random_bytes(128));
$updateToken = hash_hmac('sha256', 'For region', $updateKey);

$userKey = bin2hex(random_bytes(128));
$userToken = hash_hmac('sha256', 'Set user to admin', $userKey);

$updateAdminPassKey = bin2hex(random_bytes(128));
$updateAdminPassToken = hash_hmac('sha256', 'For update admin password', $updateAdminPassKey);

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
      /* Make sure the header stays above other content */
      background-color: #f8f9fa
    }
  </style>
</head>

<body>
  <!-- CREATE USER MODAL -->
  <div class="modal fade" id="create_user">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title fw-bold text-primary-emphasis">Create User</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="createUser" method="post" class="d-block mx-auto">
            <input type="text" style="display: none" name="key" value="<?php echo $key ?>">
            <input type="text" style="display: none" name="token" value="<?php echo $token ?>">
            <div class="form-floating mt-3">
              <input type="text" name="username" id="username" pattern="[A-Za-z\s]+"
                title="Only letters are allowed." placeholder="Username" class="form-control" autocomplete="off" required />
              <label for="username" class="form-label">Username</label>
            </div>
            <div class="form-floating my-3">
              <select name="region" id="region" class="form-select" autocomplete="off" required>
                <?php

                $regions = $conn->prepare("SELECT region FROM regionlist ORDER BY region");
                $regions->execute();

                foreach ($regions as $reg) {
                  $rgn = $reg['region'];

                  $verifyRegion = $conn->prepare("SELECT region FROM [user] WHERE region = :region");
                  $verifyRegion->bindParam(":region", $rgn);
                  $verifyRegion->execute();

                  $countRegion = $verifyRegion->fetchAll(PDO::FETCH_OBJ);
                  if (count($countRegion) <> 1) {
                    echo '<option value="' . $rgn . '">' . $rgn . '</option>';
                  }
                }
                ?>
              </select>
              <label for="region" class="form-label">Select a region</label>
            </div>
            <button type="submit" name="adduser" id="newUserBtn" class="btn btn-primary mt-2 w-100 d-block mx-auto" disabled>Create User</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- UPDATE USER ACCESS -->
  <?php

  $updateUser = $conn->prepare("SELECT user_id, admin, rm, region FROM [user] ORDER BY user_id");
  $updateUser->execute();

  $fetchUsers = $updateUser->fetchAll(PDO::FETCH_OBJ);

  if ($fetchUsers) {
    foreach ($fetchUsers as $person) {
      $person_id = $person->user_id;
      $person_access = $person->admin;
      $person_name = $person->rm;
      $person_region = $person->region;

      echo '<div class="modal fade p-4" id="modal_' . $person_id . '">
              <div class="modal-dialog" role="document">
                  <div class="modal-content rounded-3 shadow">
                      <div class="modal-body p-4">
                      <div class="d-flex align-items-center">
                          <h5 class="text-center fw-bold text-secondary-emphasis text-center">Update User</h5>
                          <button class="btn btn-sm btn-close ms-auto" data-bs-dismiss="modal"></button>
                      </div>
                      <form id="setAdmin_' . $person_id . '" class="mt-3 mb-0" method="post">
                              <input type="hidden" name="user_id" value="' . $person_id . '">
                              <input type="hidden" name="person_name" value="' . $person_name . '">
                              <input type="hidden" name="userKey" value="' . $userKey . '">
                              <input type="hidden" name="userToken" value="' . $userToken . '">
                              <div class="form-floating">
                                  <input type="text" class="form-control" name="user" id="user_' . $person_id . '" placeholder="Update username" required autocomplete="off" value="' . $person_name . '">
                                  <label for="user_' . $person_id . '" class="form-label">Update username</label>
                              </div>
                              <div class="form-floating mt-3">
                                  <select class="form-select" name="role" id="role_' . $person_id . '">
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                  </select>
                                  <label class="form-label">Role</label>
                              </div>
                              <div class="mt-3">
                                  <input type="text" class="form-control" name="admin" id="admin_' . $person_id . '" value="HEAD OFFICE" readonly>
                              </div>
                              <div class="form-floating mt-3" id="regionContainer_' . $person_id . '">
                                  <select class="form-select" id="regionSelection_' . $person_id . '" name="user_region"></select>
                                  <label class="form-label">Select a region</label>
                              </div>
                              <div class="flex nowrap p-0">
                                  <button type="submit" class="btn d-block mx-auto btn-link fs-6 text-decoration-none m-0 mt-3 rounded-0" id="submit_' . $person_id . '">
                                      <strong>Submit</strong>
                                  </button>
                              </div>
                          </form>
                      </div>
                  </div>
              </div>
          </div>';
    }
  }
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
          <li class="nav-link rounded-3 bg-primary-subtle">
            <a href="users.php">
              <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
              <span class="text text-primary-emphasis ms-2">Users</span>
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
          <!-- <li class="nav-link rounded-3">
            <a href="departments.php" type="button">
              <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
              <span class="text text-primary ms-2">Departments</span>
            </a>
          </li>
          <li class="nav-link rounded-3">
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
  <!-- ADMIN PROFILE -->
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
  <!-- CHANGE PASSWORD -->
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
      <div class="floating-container">
        <button class="floating-button bg-primary" type="button" data-bs-toggle="modal" data-bs-target="#create_user">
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
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $users = $conn->prepare("SELECT user_id, rm, region, profile, admin, disabled, resigned, modified FROM [user] WHERE admin = 0 AND region != '' ORDER BY user_id");
            $users->execute();

            $fetchUsers = $users->fetchAll(PDO::FETCH_OBJ);

            $regionLists = $conn->prepare("SELECT region FROM regionlist");
            $regionLists->execute();

            $fetchRegions = $regionLists->fetchAll(PDO::FETCH_COLUMN);

            if ($fetchUsers) {
              foreach ($fetchUsers as $user) {

                $id = $user->user_id;
                $admin = $user->admin;
                $rm = $user->rm;
                $region = $user->region;
                $pp = $user->profile;
                $created = date('h:i A - M. j, Y', strtotime($user->modified));
                $resigned = $user->resigned;
                $resign = '';

                $modal_id = 'update' . $id;

                if ($user->disabled == 1) {
                  $option = '<li><a class="dropdown-item rounded-1 text-primary-emphasis enable" data-id=' . $id . '>Enable</a></li>';
                  $status = '<span class="badge bg-danger rounded-5 d-inline-block p-1"></span><span class="ms-2 text-danger">Disabled</span>';
                } else {
                  $option = '<li><a class="dropdown-item rounded-1 text-primary-emphasis disable" data-id=' . $id . ' user-name=' . $rm . ' style="cursor: pointer">Disable</a></li>';
                  $status = '<span class="badge bg-success rounded-5 d-inline-block p-1"></span><span class="ms-2 text-primary">Active</span>';
                }

                if ($pp == "" || empty($pp)) {
                  $root = "../icons/dummy-profile.jpg";
                } else {

                  $checkDept = $conn->prepare("SELECT departments FROM dept");
                  $checkDept->execute();

                  $fetchDept = $checkDept->fetchAll(PDO::FETCH_COLUMN);

                  if ($region == "" && $pp == "") {
                    $root = "../views/users/" . $id . ' - ' . $rm . '/profile/' . $pp;
                  } else {
                    $root = "../icons/dummy-profile.jpg";
                  }
                  if (in_array($region, $fetchDept)) {
                    $root = "../departments/users/" . $id . ' - ' . $rm . '/profile/' . $pp;
                  } else {
                    $root = "../users/" . $id . ' - ' . $rm . '/profile/' . $pp;
                  }
                }

                // FOR SUPER ADMIN
                if ($user->admin == 0) {
                  $role = '<span class="badge bg-info">User</span>';
                } else {
                  $role = '<span class="badge bg-success">Administrator</span>';
                }

                $update = '<li><a class="dropdown-item rounded-1 text-primary-emphasis" data-bs-toggle="modal" data-bs-target="#modal_' . $id . '" href="#">Update</a></li>';
                $reset = '<li><a class="dropdown-item rounded-1 text-primary-emphasis reset" data-id="' . $id . '" data-user="' . $rm . '" href="#">Reset Password</a></li>';
                if ($resigned == 0) {
                  $resign = '<li><a class="dropdown-item rounded-1 text-primary-emphasis resign" data-id="' . $id . '" href="#">Remove</a></li>';
                }

                if (!empty($region) && !in_array($region, $fetchRegions)) {
                  $resign = '';
                  $update = '';
                }

                $rowClass = $resigned == 1 ? 'class="bg-secondary-subtle"' : '';

                echo '<tr ' . $rowClass . '>
                      <td>' . $id . '</td>
                      <td>' . $rm . '</td>
                      <td><a href="' . $root . '" target="_blank" class="text-decoration-none"><img src="' . $root . '" style="width: 40px; height: 40px; border-radius: 100%" class="border border-2 border-primary object-fit-cover"></a></td>
                      <td>' . $region . '</td>
                      <td style="width: 200px">' . $created . '</td>
                      <td>' . $role . '</td>
                      <td>' . $status . '</td>
                    <td>
                      <div class="dropdown col-1 rounded-3">
                        <i class="bi bi-three-dots fs-5" data-bs-toggle="dropdown" style="cursor:pointer"></i>';
                if (empty($areaResponsibility)) {
                  if ($resigned != 1) {
                    echo '<ul class="dropdown-menu px-1 shadow">
                        ' . $option . $update . $reset . $resign . '
                        </ul>';
                  }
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
  <!-- JQUERY -->
  <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
  <!-- BOOTSTRAP -->
  <script src="../lib/js/bootstrap.bundle.min.js"></script>
  <!-- ALERTS -->
  <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
  <!-- DATATABLES -->
  <script src="../lib/datatables/dataTables.js"></script>
  <script src="js/sidebar.js"></script>
  <script src="js/time.js"></script>
  <!-- UPDATE ADMIN PASSWORD -->
  <script src="js/adminUpdatePassword.js"></script>
  <!-- CREATE USER -->
  <script src="js/createUser.js"></script>
  <!-- AUTO LOGOUT -->
  <script src="js/autoLogout.js"></script>
  <!-- SET USER AS ADMIN -->
  <script src="js/userAsAdmin.js"></script>
  <!-- RESET USER PASSWORD -->
  <script src="js/resetUserPassword.js"></script>
  <!-- CHECK INTERNET CONNECTION -->
  <script src="js/checkAdminInternetConnection.js"></script>
  <script>
    const BASE_URL = "<?php echo "/bphub"; ?>";
  </script>
  <!-- AUTOLOGOUT FOR INACTIVE USER -->
  <script src="../script/customLogout.js"></script>
  <script>
    $(document).ready(function() {
      $("#myTable").DataTable({
        "pageLength": 500,
      });

      // Update the account accessibility of the user
      $(".disable").click(function(e) {
        e.preventDefault();

        var user_id = $(this).attr("data-id");
        var username = $(this).attr("user-name");

        Swal.fire({
          title: "Disable " + username + "'s" + " account?",
          text: "Account disabling blocks login, but preserves " + username + "'s proposal",
          icon: "warning",
          showCancelButton: true,
          confirmButtonText: "Confirm",
          confirmButtonColor: "#45eb45",
          cancelButtonText: "Cancel",
          cancelButtonColor: "#dc3545",
          allowOutsideClick: false,
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              type: "GET",
              url: "function/disable_user.php",
              data: {
                id: user_id
              },
              success: function(res) {

                if (res == "ok") {
                  Swal.fire({
                    icon: "success",
                    iconColor: "#28a745",
                    title: "Success!",
                    text: "User has been disabled",
                    confirmButtonColor: "#67CC65",
                    confirmButtonText: "Continue",
                    allowOutsideClick: false,
                  }).then(() => {
                    location.reload();
                  });
                } else {
                  Swal.fire({
                    icon: "error",
                    title: res,
                    confirmButtonColor: "#EB5546",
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
          cancelButtonColor: "#dc3545",
          allowOutsideClick: false,
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              type: "GET",
              url: "function/enable_user.php",
              data: {
                id: user_id
              },
              success: function(res) {

                if (res == "ok") {
                  Swal.fire({
                    icon: "success",
                    iconColor: "#28a745",
                    title: "Success!",
                    text: "User has been enabled",
                    confirmButtonColor: "#67CC65",
                    confirmButtonText: "Continue",
                    allowOutsideClick: false,
                  }).then(() => {
                    location.reload();
                  });
                } else {
                  Swal.fire({
                    icon: "error",
                    title: res,
                    confirmButtonColor: "#EB5546",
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
          cancelButtonColor: "#dc3545",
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
                    iconColor: "#45eb45",
                    title: "Success",
                    text: "User has been removed",
                    confirmButtonColor: "#45eb45",
                    confirmButtonText: "Continue",
                    allowOutsideClick: false,
                  }).then(() => {
                    location.reload();
                  });
                } else {
                  Swal.fire({
                    icon: "error",
                    title: res,
                    confirmButtonColor: "#EB5546",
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

      // UPPERCASE USERNAME
      document.getElementById("username").addEventListener("input", function() {
        this.value = this.value.toUpperCase();
      })

      const usernameFields = document.querySelectorAll('[id^="user_"]');

      function toUpperCase(event) {
        event.target.value = event.target.value.toUpperCase();
      }
      // Attach the toUpperCase function to each username input field
      usernameFields.forEach(function(usernameField) {

        usernameField.addEventListener('input', toUpperCase);
      });


      // Ensure submit button is enabled when username is not empty
      usernameFields.forEach(function(usernameField) {
        const form = usernameField.closest('form');
        const submitBtn = form.querySelector('button[type="submit"]');

        function toggleSubmitButton() {
          // Check if the username is non-empty
          const usernameIsNotEmpty = usernameField.value.trim() !== '';

          // Check if the role is "admin" and no region data exists
          const roleSelect = document.querySelector('[id^="role_"]:checked');
          var roleIsAdmin = true;
          if (document.querySelector("[id^='role']").value === "admin") {
            roleIsAdmin = document.querySelector('[id^="role_"]:checked').value === 'admin';
          }
          const noRegions = regionsData.length === 0;

          // Disable submit button if the username is empty, the role is "admin", and no regions data is available
          if (!usernameIsNotEmpty && (roleIsAdmin && noRegions)) {
            submitBtn.disabled = true;
          } else {
            submitBtn.disabled = false;
          }
        }
        // Attach input event to monitor changes
        usernameField.addEventListener('input', toggleSubmitButton);
      });

      // Get references to the input field and submit button
      const username = document.getElementById('username');
      const addUserBtn = document.getElementById('newUserBtn');

      // Function to check input value and enable/disable the submit button
      function checkInput() {
        if (username.value.trim() !== '') {
          addUserBtn.disabled = false; // Enable the button
        } else {
          addUserBtn.disabled = true; // Disable the button
        }
      }

      // Event listener to monitor changes in the input field
      username.addEventListener('input', checkInput);

      // Regions data initialization and population
      let regionsData = [];

      // POPULATE REGION LISTS
      function loadRegions() {
        // If regions data is already loaded, don't fetch again
        if (regionsData.length > 0) {
          populateRegions();
          return;
        }

        fetch('api/fetchRegions.php')
          .then(response => response.json())
          .then(data => {
            regionsData = data; // Store the fetched regions in a global variable
            populateRegions();
          })
          .catch(error => console.error("Error fetching regions: ", error));
      }

      function populateRegions() {
        const selectElements = document.querySelectorAll('.form-select'); // Select all region selects
        selectElements.forEach(selectElement => {
          // Check if the element's id contains 'role' and skip it if true
          if (selectElement.id.includes('role')) {
            return;
          }

          selectElement.innerHTML = ''; // Clear existing options

          // If there are no regions, add a default "No regions available" option
          if (regionsData.length === 0) {
            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = 'No regions available';
            defaultOption.disabled = true;
            defaultOption.selected = true;
            selectElement.appendChild(defaultOption);

            // Disable the submit button if no regions are available
            disableSubmitButton(true);
          } else {
            // Add options for each region
            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = 'Select region';
            defaultOption.selected = true;
            selectElement.appendChild(defaultOption);
            regionsData.forEach(region => {
              const option = document.createElement('option');
              option.value = region;
              option.textContent = region;
              selectElement.appendChild(option);
            });
            disableSubmitButton(false);
          }
        });
      }

      // Function to disable the submit button if no options are available
      function disableSubmitButton(disable) {
        const submitButtons = document.querySelectorAll('[id^="submit_"]'); // All submit buttons with dynamic IDs
        submitButtons.forEach(button => {
          button.disabled = disable;
        });
      }

      // Add event listeners to each role select element when the modal is shown
      document.querySelectorAll('.modal').forEach(modal => {
        const roleSelect = modal.querySelector('[id^="role_"]');

        // Handle role selection change
        if (roleSelect) {
          roleSelect.addEventListener('change', handleRoleChange);

          // Initialize the visibility when the modal is shown (in case of default values)
          handleRoleChange({
            target: roleSelect
          });
        }
      });

      loadRegions();

      // Function to handle role selection change within each modal
      function handleRoleChange(event) {
        const modal = event.target.closest('.modal'); // Get the modal container
        const roleSelect = modal.querySelector('[id^="role_"]');
        const adminInput = modal.querySelector('[id^="admin_"]');
        const regionContainer = modal.querySelector('[id^="regionContainer_"]');

        // Toggle visibility based on the selected role
        if (roleSelect.value === 'user') {
          // Show region selection and hide admin input
          regionContainer.classList.remove('d-none');
          adminInput.classList.add('d-none');
          disableSubmitButton(true);
        } else {
          // Show admin input and hide region selection
          regionContainer.classList.add('d-none');
          adminInput.classList.remove('d-none');
          disableSubmitButton(false); // Enable button when role is "admin"
        }
      }
    });
  </script>
</body>

</html>