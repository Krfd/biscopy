<?php

include("functions/config.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Users</title>
  <link rel="icon" href="../icons/logo.jpg" />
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
  <nav class="sidebar close">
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
          <li class="nav-link rounded-3">
            <a href="proposals.php">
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
            <a href="#">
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
            <a href="profile.php" type="button">
              <i class="ms-3 bi bi-person-fill-gear fs-3 text-primary-emphasis"></i>
              <span class="text ms-2 text-primary">Profile</span>
            </a>
          </li>
          <li class="nav-link rounded-3">
            <a href="overall_tasks.php" type="button">
              <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
              <span class="text text-primary ms-2">Overall Tasks</span>
            </a>
          </li>
          <hr>
          <li class="nav-link rounded-3">
            <a href="#" data-bs-toggle="modal" data-bs-target="#logout">
              <i class="ms-3 bi bi-door-closed-fill fs-3 text-primary-emphasis"></i>
              <span class="text text-primary ms-2">Logout</span>
            </a>
          </li>
        </ul>
      </div>
      <div class="bottom-content gap-5 d-flex flex-column gap-5 gap-md-3">
        <li>
          <div class="text-start ms-2 text-primary-emphasis">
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
          <h1 class="fw-bold text-primary-emphasis">Accounts</h1>
        </div>
        <div class="d-flex justify-content-center gap-1 d-block mx-0 mx-md-auto my-2 my-md-0 me-md-0">
          <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
            <i class="bi bi-arrow-clockwise d-block d-md-none"></i><span class="d-none d-md-block">Refresh</span>
          </button>
        </div>
      </div>
      <div class="table-responsive-md mx-3 mx-md-0 table-container overall-progress">
        <table class="w-100 table-auto display shadow-sm table-responsive bg-light" id="myTable">
          <thead class="text-start text-primary-emphasis">
            <tr class="text-start">
              <th>ID</th>
              <th>Regional Manager</th>
              <th>Region</th>
              <th>Created</th>
              <th>Role</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $users = $conn->prepare("SELECT user_id, rm, region, admin, disabled, modified FROM [user] WHERE admin = 0 AND region != '' ORDER BY user_id");
            $users->execute();

            $fetchUsers = $users->fetchAll(PDO::FETCH_OBJ);

            if ($fetchUsers) {
              foreach ($fetchUsers as $user) {

                $id = $user->user_id;
                $admin = $user->admin;
                $rm = $user->rm;
                $region = $user->region;
                $created = date('h:i A - M. j, Y', strtotime($user->modified));

                $modal_id = 'update' . $id;

                if ($user->disabled == 1) {
                  $status = '<span class="badge bg-danger rounded-5 d-inline-block p-1"></span><span class="ms-2 text-danger">Disabled</span>';
                } else {
                  $status = '<span class="badge bg-success rounded-5 d-inline-block p-1"></span><span class="ms-2 text-primary">Active</span>';
                }

                // FOR SUPER ADMIN
                if ($user->admin == 0) {
                  $role = '<span class="badge bg-info">User</span>';
                } else {
                  $role = '<span class="badge bg-success">Administrator</span>';
                }

                $update = '<li><a class="dropdown-item rounded-1 text-primary-emphasis" data-bs-toggle="modal" data-bs-target="#modal_' . $id . '" href="#">Update</a></li>';

                echo '<tr>
                      <td>' . $id . '</td>
                      <td><a href="user.php?user_id=' . $id . '" class="text-decoration-none">' . $rm . '</a></td>
                      <td>' . $region . '</td>
                      <td style="width: 200px">' . $created . '</td>
                      <td>' . $role . '</td>
                      <td>' . $status . '</td>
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
  <!-- SIDEBAR -->
  <script src="js/sidebar.js"></script>
  <!-- TIME -->
  <script src="js/time.js"></script>
  <!-- AUTO LOGOUT -->
  <script src="js/autoLogout.js"></script>
  <!-- CHECK CONNECTION -->
  <script src="js/checkInternetConnection.js"></script>
  <script>
    const BASE_URL = "<?php echo '/bphub'; ?>";
  </script>
  <script src="js/customLogoutBoss.js"></script>
  <script>
    $(document).ready(function() {
      $("#myTable").DataTable({
        "pageLength": 50
      });
    });
  </script>
</body>

</html>