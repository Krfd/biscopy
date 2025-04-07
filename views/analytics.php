<?php

include("functions/config.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Settings</title>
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

</head>

<body>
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
          <li class="nav-link rounded-3">
            <a href="proposals.php">
              <i class="ms-3 bi bi-folder-fill fs-3 text-primary-emphasis"></i>
              <span class="text text-primary ms-2">Proposals</span>
            </a>
          </li>
          <li class="nav-link rounded-3 bg-primary-subtle">
            <a href="#">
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
  <section class="home slate">
    <div class="container-fluid p-0 p-md-3 p-lg-5 pt-3 slate">
      <div class="d-block menu-box ms-3">
        <div class="rounded-5 bg-light p-2 d-md-none menu-toggler">
          <div class="text-center">
            <i class="bi bi-list fs-5"></i>
          </div>
        </div>
      </div>
      <!-- <div class="d-flex justify-content-between align-items-center border-bottom border-5 border-secondary mb-3 pb-3 mx-4 mx-md-0 mt-3 pe-3 pe-md-0">
        <div>
          <h1 class="fw-bold text-primary-emphasis">Analytics</h1>
        </div>
        <button class="btn btn-primary" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
          <i class="bi bi-arrow-clockwise"></i>
        </button>
      </div> -->
      <div class="d-flex justify-content-between align-items-end border-bottom border-5 border-secondary mb-3 pb-3 mx-4 mx-md-0 mt-3 pe-3 pe-md-0">
        <div>
          <h1 class="fw-bold text-primary-emphasis">Analytics</h1>
        </div>
        <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
          <i class="bi bi-arrow-clockwise d-block d-md-none"></i><span class="d-none d-md-block">Refresh</span>
        </button>
      </div>
      <div>
        <div class="row mx-auto">
          <div class="col-6 col-md-3">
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
          <div class="col-6 col-md-3">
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
          <div class="col-6 col-md-3 mt-3 mt-md-0">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title"><span class="fw-bold border-end pe-2 text-warning-emphasis">Total Pending</span></h5>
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
          <div class="col-6 col-md-3 mt-3 mt-md-0">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title"><span class="fw-bold border-end pe-2 text-danger-emphasis">Total Declined</span></h5>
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
  <!-- JQuery -->
  <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
  <!-- Bootstrap JavaScript -->
  <script src="../lib/js/bootstrap.bundle.min.js"></script>
  <!-- SIDEBAR -->
  <script src="js/sidebar.js"></script>
  <!-- TIME -->
  <script src="js/time.js"></script>
  <!-- AUTO LOGOUT -->
  <script src="js/autoLogout.js"></script>
  <!-- CHARTS -->
  <script src="../lib/echarts/echarts.min.js"></script>
  <script src="../admin/js/analytics.js"></script>
  <script src="../admin/js/counter.js"></script>
</body>

</html>