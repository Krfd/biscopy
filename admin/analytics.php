<?php

include("config.php");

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

  <!-- CSS -->
  <link rel="stylesheet" href="css/sidebar_style.css" />

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />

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

  <title>Analytics</title>
</head>

<body>
  <nav class="sidebar close h-auto">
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
          <li class="nav-link rounded-3 bg-primary-subtle">
            <a href="analytics.php">
              <i class="ms-3 bi bi-bar-chart-line-fill fs-3 text-primary-emphasis"></i>
              <span class="text text-primary-emphasis ms-2">Analytics</span>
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
    <div class="container-fluid p-0 p-md-3 p-lg-4 pt-3 slate">
      <div class="d-block menu-box ms-3">
        <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px">
          <div class="text-center">
            <i class="bi bi-list fs-5"></i>
          </div>
        </div>
      </div>
      <div class="d-flex justify-content-between align-items-center border-bottom border-5 border-secondary mb-3 pb-3 mx-4 mx-md-0 mt-3 pe-3 pe-md-0">
        <div>
          <h1 class="fw-bold text-primary-emphasis">Analytics</h1>
        </div>
        <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
          <i class="bi bi-arrow-clockwise d-block d-md-none"></i><span class="d-none d-md-block">Refresh</span>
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
                    echo '<h6 class="fw-bold fs-3 counter">' . $total . '</h6>';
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
        <!-- <div class="row mt-3">
          <div class="col-xxl-4 col-md-3">
            <div class="card">
              <div class="card-body">
                <div class="card-title">
                  <div class="d-flex align-items-center">
                    total tasks
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xxl-4 col-md-3">
            <div class="card">
              <div class="card-body">
                <div class="card-title">
                  <div class="d-flex align-items-center">
                    total completed
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xxl-4 col-md-3">
            <div class="card">
              <div class="card-body">
                <div class="card-title">
                  <div class="d-flex align-items-center">
                    total departments
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xxl-4 col-md-3">
            <div class="card">
              <div class="card-body">
                <div class="card-title">
                  <div class="d-flex align-items-center">
                    total activities
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> -->
        <div class="container-fluid mt-3 mt-md-5 p-3">
          <div id="proposal" style="height:400px;"></div>
        </div>
        <div class="container-fluid d-flex flex-column flex-md-row gap-3 justify-content-between mt-3 md-md-0 p-3">
          <div id="status" style="width: 100%; height: 400px;"></div>
          <div id="proposal_status" style="width: 100%; height: 400px;"></div>
        </div>
        <!-- <div>
          task analytics
          should be composed of total completed , total departments, and total activities
        </div> -->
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
  <!-- CHARTS -->
  <script src="js/analytics.js"></script>
  <!-- COUNTER -->
  <script src="js/counter.js"></script>
  <!-- CHECK INTERNET CONNECTION -->
  <script src="js/checkAdminInternetConnection.js"></script>
</body>

</html>