<?php

include("config.php");

$updateKey = bin2hex(random_bytes(128));
$updateToken = hash_hmac('sha256', "For update", $updateKey);

$changePassKey = bin2hex(random_bytes(128));
$changePassToken = hash_hmac('sha256', "For first login", $changePassKey);

$recoveryPassKey = bin2hex(random_bytes(128));
$recoveryPassToken = hash_hmac('sha256', "For recovery questions", $recoveryPassKey);

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $userName ?></title>

  <!-- BOOTSTRAP ICONS -->
  <link href="lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

  <?php include("layout/header.php") ?>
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
              <input type="hidden" name="recoveryPass_id" value="<?php echo $user_id ?>" required>
              <input type="hidden" name="name" value="<?php echo $userName ?>" required>
              <div class="form-floating">
                <input type="text" name="maiden" id="maiden" class="form-control" placeholder="What is your Mother's maiden name?"
                  pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                <label for="maiden" class="form-label">What is your Mother's maiden name?</label>
              </div>
              <div class="form-floating mt-3">
                <input type="text" name="pet" id="pet" class="form-control" placeholder="What was the name of your first pet?"
                  pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                <label for="pet" class="form-label">What was the name of your first pet?</label>
              </div>
              <div class="form-floating mt-3">
                <input type="text" name="food" id="food" class="form-control" placeholder="What is your favorite food?"
                  pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                <label for="food" class="form-label">What is your favorite food?</label>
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
  } ?>
  <nav class="sidebar close h-auto">
    <header>
      <div class="image-text toggle">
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
          <span class="profession" style="font-size: <?php echo strlen($userName) > 18 ? '13px' : '16px'; ?>"><?php echo $userName ?></span>
        </div>
      </div>
    </header>
    <div class="menu-bar">
      <div class="menu">
        <hr>
        <ul class="menu-links">
          <li class="nav-link rounded-3 bg-primary-subtle">
            <a href="home.php">
              <i class="ms-3 bi bi-file-earmark-plus-fill fs-3 text-primary-emphasis"></i>
              <span class="text text-primary ms-2">Proposals</span>
            </a>
          </li>
          <li class="nav-link rounded-3">
            <a href="drafts.php">
              <i class="ms-3 bi bi-pencil-square fs-3 text-primary-emphasis"></i>
              <span class="text text-primary ms-2">Drafts</span>
            </a>
          </li>
          <li class="nav-link rounded-3">
            <a href="cancelled.php">
              <i class="ms-3 bi bi-archive-fill fs-3 text-primary-emphasis"></i>
              <span class="text text-primary ms-2">Cancelled</span>
            </a>
          </li>
          <li class="nav-link rounded-3">
            <a href="profile.php" type="button">
              <i class="ms-3 bi bi-person-circle fs-3 text-primary-emphasis"></i>
              <span class="text text-primary ms-2">Profile</span>
            </a>
          </li>
          <li class="nav-link rounded-3">
            <a href="tasks.php" type="button">
              <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
              <span class="text text-primary ms-2">Tasks</span>
            </a>
          </li>
          <hr>
          <li class="nav-link rounded-3">
            <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#logout">
              <i class="ms-3 bi bi-door-closed-fill fs-3 text-primary-emphasis"></i>
              <span class="text text-primary ms-2">Logout</span>
            </a>
          </li>
        </ul>
      </div>
      <div class="bottom-content text-primary-emphasis py-3 mt-3 mt-md-0">
        <li>
          <div class="text-start ms-2 mb-3">
            <small id="date"></small>
            <br>
            <small id="time"></small>
          </div>
        </li>
        <?php include("version.php") ?>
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
  <!-- IF APPROVED, MODAL TO ADD A TARGET DATE -->
  <?php

  $addTargetDate = $conn->prepare("SELECT id, branch, branch_status, area, branch_manager, bm_contact, cnc_manager, cncm_contact, whsman, whsman_contact, municipality, brgy, province, created FROM FORM WHERE status = 'Approved' AND (target_date IS NULL OR target_date = '') ORDER BY id");
  $addTargetDate->execute();

  $fetchApproved = $addTargetDate->fetchAll(PDO::FETCH_OBJ);

  if ($fetchApproved) {
    foreach ($fetchApproved as $approved) {
      $approved_id = $approved->id;
      $approved_branch = $approved->branch;
      $approved_branch_manager = $approved->branch_manager;
      $approved_branch_status = $approved->branch_status;
      $area = $approved->area;
      if (isset($approved->target_date) && !empty($approved_target_date)) {
        $approved_target_date = date('F d, Y', strtotime($approved->target_date));
      }
      $approved_bm_contact = $approved->bm_contact;
      $approved_cnc_manager = $approved->cnc_manager;
      $approved_cncm_contact = $approved->cncm_contact;
      $approved_whsman = $approved->whsman;
      $approved_whsman_contact = $approved->whsman_contact;
      $approved_province = $approved->province;
      $approved_mncplty = $approved->municipality;
      $approved_brgy = $approved->brgy;
      $approved_created = $approved->created;
      $modal_id = 'proposal_' . $approved_id;

      $warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
      $warehouseLists->execute();
      $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

      $target_month = '';
      $target_year = '';

      $required_date = $conn->prepare("SELECT target_month, target_year FROM target_date WHERE region = :region AND removed = 0");
      $required_date->bindParam(":region", $area);
      $required_date->execute();

      $fetchDate = $required_date->fetch(PDO::FETCH_OBJ);

      if ($fetchDate) {
        $target_month = $fetchDate->target_month;
        $target_year = $fetchDate->target_year;
      }

      $currentDate = date('j');
      $currentMonth = date("F");
      $currentYear = date("Y");

      $target_date = new DateTime("$currentMonth $currentDate, $currentYear");
      $target_date->modify("+3 months");
      if ($target_date->format("j") != $currentDate) {
        $target_date->modify('last day of previous month');
      }
      $target_date->setTime(0, 0);

      echo '
      <div
        class="modal p-4 py-md-5 approved fade"
        tabindex="-1"
        role="dialog"
        data-bs-backdrop="static"
        id="' . $modal_id . '">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content rounded-3 shadow">
            <div class="modal-body p-4">
            <div class="d-flex justify-content-between align-items-center">
              <h2 class="mb-0 fw-semibold text-center">' . $approved_branch . ' has been <span class="text-success">Approved</span></h2>
              <button class="btn-close float-end" data-bs-dismiss="modal"></button>
              </div>
              <hr>
              <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <h3 class="fw-semibold">Proposal Details:<h5>
                <small class="text-danger"><i class="bi bi-exclamation-circle-fill"></i> Minimum Target Date: 
                  ' . (!empty($target_month) || !empty($target_year) ? '<small class="fw-semibold">' . $target_month . '  ' . date("j,", strtotime("+1 day")) . ' ' . $target_year . '</small>' : '<small class="fw-semibold">' . $target_date->format("F Y") . '</small>') . '
                </small>
              </div>
              <form id="approvedId_' . $approved_id . '" method="post" class="mt-3">
                <div class="d-flex flex-column flex-column-reverse flex-md-row justify-content-between align-items-baseline gap-3">
                  <div class="d-flex flex-column gap-3">
                      <div>
                        <small>Branch:</small>
                        <small class="fw-bold">' . $approved_branch . '</small>
                      </div>';
      if ($approved_branch_status == "Warehouse" || ($approved_branch_status == "Transfer" && in_array($approved_branch, $warehouses))) {
        echo '<div>
                                  <small>Warehouseman:</small>
                                  <small class="fw-bold">' . ($approved_whsman ? $approved_whsman : "N/A") . '</small>
                                </div>';
      } else {
        echo '
                            <div>
                              <small>Branch Manager:</small>
                              <small class="fw-bold">' . $approved_branch_manager . '</small>
                            </div>
                            <div>
                              <small>CNC Manager:</small>
                              <small class="fw-bold">' . $approved_cnc_manager . '</small>
                            </div>';
      }
      echo '
                      <div>
                        <small>Province:</small>
                        <small class="fw-bold">' . $approved_province . '</small>
                      </div>
                      <div>
                        <small>Municipality:</small>
                        <small class="fw-bold">' . $approved_mncplty . '</small>
                      </div>
                      <div>
                        <small>Barangay:</small>
                        <small class="fw-bold">' . $approved_brgy . '</small>
                      </div>
                  </div>
                  <div class="d-flex flex-column gap-3 col-md-6">
                    <div>
                      <input type="hidden" name="region" value="' . $area . '">
                      <input type="hidden" name="approved_id" value="' . $approved_id . '">
                      <small class="fw-bold">Target Date:</small>
                      <div class="input-group input-group-sm mt-1">
                        <select class="form-select" name="target_month" id="target_month_' . $approved_id . '">';

      $monthNames = [
        "January",
        "February",
        "March",
        "April",
        "May",
        "June",
        "July",
        "August",
        "September",
        "October",
        "November",
        "December"
      ];

      $selectedMonth = (!empty($target_month)) ? $target_month : $currentMonth;

      foreach ($monthNames as $month) {
        $selected = ($month == $selectedMonth) ? 'selected' : '';
        echo '<option value="' . $month . '" ' . $selected . '>' . $month . '</option>';
      }

      echo '</select>
                        <select class="form-select" name="target_date" id="target_date_' . $approved_id . '">
                        </select>
                        <select class="form-select" name="target_year" id="target_year_' . $approved_id . '">';
      for ($year = $currentYear; $year <= $currentYear + 25; $year++) {
        $selected = ($year == $target_year) ? 'selected' : '';
        echo '<option value="' . $year . '" ' . $selected . '>' . $year . '</option>';
      }
      echo '</select>
                      </div>
                    </div>';

      if ($approved_branch_status == "Warehouse" || ($approved_branch_status == "Transfer" && in_array($approved_branch, $warehouses))) {
        echo '<div>
                               <small class="fw-bold">Warehouseman:</small>
                               <div class="input-group input-group-sm">
                                 <input type="text" name="whsman" id="bm" maxlength="25" class="form-control input text-uppercase" placeholder="Enter name" value="' . $approved_whsman . '" oninput="checkInputs()" required>
                                 <input type="tel" name="whsman_contact" id="bm_contact" maxlength="11" minlength="11" class="form-control" placeholder="09XX-XXX-XXXX" value="' . $approved_whsman_contact . '" required>
                             </div>
                             </div>';
      } else {

        echo '<div>
                      <small class="fw-bold">Branch Manager:</small>
                      <div class="input-group input-group-sm">
                          <input type="text" name="bm" id="bm" maxlength="25" class="form-control input text-uppercase" placeholder="Enter name" value="' . $approved_branch_manager . '" required oninput="checkInputs()">
                          <input type="tel" name="bm_contact" id="bm_contact" maxlength="11" minlength="11" class="form-control" placeholder="09XX-XXX-XXXX" value="' . $approved_bm_contact . '" required>
                      </div>
                    </div>
                    <div>
                      <small class="fw-bold">CNC Manager:</small>
                      <div class="input-group input-group-sm">
                          <input type="text" name="cnc" id="cnc" maxlength="25" class="form-control input text-uppercase" placeholder="Enter name" value="' . $approved_cnc_manager . '" required oninput="checkInputs()">
                          <input type="tel" name="cnc_contact" id="cnc_contact" maxlength="11" minlength="11" class="form-control" placeholder="09XX-XXX-XXXX" value="' . $approved_cncm_contact . '" required>
                      </div>
                    </div>';
      }
      echo '
                    </div>
                </div>
                <div class="bg-light mt-3 flex-nowrap p-0">
                  <button
                    type="submit"
                    id="updateBtn"
                    class="btn btn-lg btn-link fs-6 text-decoration-none col-12 py-2 rounded-2">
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

  <section class="home" style="height: auto;">
    <div class="floating-container h-auto" data-bs-toggle="tooltip" title="Create Proposal">
      <a class="text-decoration-none" onclick="openForm()">
        <button class="floating-button text-center bg-primary" id="init">
          <i class="bi bi-plus-lg text-white"></i>
        </button>
      </a>
    </div>
    <main class="container-fluid p-0 p-md-3 p-lg-5 pt-3">
      <div class="d-block d-md-none menu-box ms-3">
        <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px">
          <div class="text-center">
            <i class="bi bi-list fs-5"></i>
          </div>
        </div>
      </div>
      <div class="d-flex justify-content-between align-items-center border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
        <div>
          <h1 class="fw-bold ms-3 ms-md-0 text-primary-emphasis">Proposals</h1>
        </div>
        <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
          <i class="bi bi-arrow-clockwise pb-1 d-md-none"></i> <span class="d-none d-md-block">Refresh</span>
        </button>
        <!-- <button class="btn btn-primary" onclick="location.href='form_draft.php'">Draft</button> -->
      </div>
      <div class="table-responsive-sm mx-3 mx-md-0">
        <table class="w-100 table-auto display shadow-sm bg-light" id="myTable">
          <thead class="text-primary-emphasis">
            <tr>
              <th>ID</th>
              <th>Branch</th>
              <th>Type</th>
              <th>Modified</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>

            <?php
            $users = $conn->prepare("SELECT id, user_id, branch, branch_status, target_date, modified, mapView, frontView, rightView, rearView, leftView, landmark, status FROM form WHERE user_id = :user_id AND cancelled != 1 ORDER BY id");
            $users->bindParam(":user_id", $user_id);
            $users->execute();

            $fetchForms = $users->fetchAll(PDO::FETCH_OBJ);

            if ($fetchForms) {
              foreach ($fetchForms as $user) {

                $id = $user->id;
                $user_id = $user->user_id;
                $file = $user->branch;
                $state = $user->branch_status;
                $status = $user->status;
                $mapImage = $user->mapView;
                $frontImage = $user->frontView;
                $rightImage = $user->rightView;
                $rearImage = $user->rearView;
                $leftImage = $user->leftView;
                $landmarkImage = $user->landmark;
                $modified = date('h:i A - M. j, Y', strtotime($user->modified));

                switch ($status) {
                  case "Processing":
                    $dispStatus = '<span class="badge bg-warning">' . $status . '</span>';
                    break;
                  case "Approved":
                    $dispStatus = '<span class="badge bg-success">' . $status . '</span>';
                    break;
                  default:
                    $dispStatus = '<span class="badge bg-danger">' . $status . '</span>';
                }

                echo '
                    <tr>
                      <td>' . $id . '</td>
                      <td>' . $file . '</td>
                      <td>' . $state . '</td>
                      <td>' . $modified . '</td>
                      <td>' . $dispStatus . '</td>
                    <td>
                    <div class="dropdown">
                      <i class="bi bi-three-dots fs-5" data-bs-toggle="dropdown" style="cursor:pointer"></i>
                        <ul class="dropdown-menu px-1 shadow">';
                switch ($status) {
                  case "Approved":
                    echo '<li><a class="dropdown-item rounded-1 text-primary-emphasis" href="preview.php?form-id=' . $id . '&user-id=' . $user_id . '" file-id=' . $id . '">Open</a></li>';
                    // if ($user->target_date == "" || $user->target_date == NULL) {
                    //   if (!empty($mapImage) || !empty($frontImage) || !empty($rightImage) || !empty($rearImage) || !empty($left) || !empty($landmark)) {
                    //     echo '<li><a class="dropdown-item rounded-1 text-primary-emphasis" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#proposal_' . $id . '">Add Target Date</a></li>';
                    //   }
                    // }
                    echo '<li><a class="dropdown-item rounded-1 text-primary-emphasis" href="fpdf.php?form-id=' . $id . '&user-id=' . $user_id . '" download>Download</a></li>';
                    break;
                  case "Rejected":
                    echo '
                    <li><a class="dropdown-item rounded-1 text-primary-emphasis" href="preview.php?form-id=' . $id . '&user-id=' . $user_id . '" file-id=' . $id . '">Open</a></li>
                    <li><a class="dropdown-item rounded-1 text-primary-emphasis" href="fpdf.php?form-id=' . $id . '&user-id=' . $user_id . '" download>Download</a></li>';
                    break;
                  case "Dismissed":
                    echo '
                    <li><a class="dropdown-item rounded-1 text-primary-emphasis" href="preview.php?form-id=' . $id . '&user-id=' . $user_id . '" file-id=' . $id . '">Open</a></li>';
                    break;
                  default:
                    echo '<li><a class="dropdown-item rounded-1 text-primary-emphasis" href="preview.php?form-id=' . $id . '&user-id=' . $user_id . '" file-id=' . $id . '">Open</a></li>
                    <li><a class="dropdown-item rounded-1 text-primary-emphasis" href="updateform.php?form-id=' . $id . '&user-id=' . $user_id . '" file-id="' . $id . '">Update</a></li>
                    <li><a class="dropdown-item rounded-1 text-primary-emphasis" href="fpdf.php?form-id=' . $id . '&user-id=' . $user_id . '" download>Download</a></li>
                    <li><a class="dropdown-item rounded-1 text-primary-emphasis cancel" href="#" file-id="' . $id . '">Cancel</a></li>';
                }
                echo '</ul>
                      </div>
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
  <!-- CHECK INTERNET CONNECTION -->
  <script src="script/checkInternetConnection.js"></script>
  <!-- JQUERY -->
  <script src="lib/jquery/jquery-3.7.1.min.js"></script>
  <!-- ALERTS -->
  <script src="lib/sweetalert/dist/sweetalert2.all.min.js"></script>
  <!-- DATATABLES -->
  <script src="lib/datatables/dataTables.js"></script>
  <!-- BOOTSTRAP -->
  <script src="lib/js/bootstrap.bundle.min.js"></script>
  <!-- SIDEBAR -->
  <script src="script/sidebar.js"></script>
  <!-- TIME -->
  <script src="lib/js/time.js"></script>
  <!-- UPDATE PROFILE -->
  <script src="script/update.js"></script>
  <!-- PROMPT FOR FIRST LOGIN -->
  <script src="script/changePass.js"></script>
  <!-- PROMPT FOR RECOVERY QUESTIONS -->
  <script src="script/recovery.js"></script>
  <!-- AUTO LOGOUT -->
  <script src="script/autoLogout.js"></script>
  <!-- VALIDATE INPUT FOR SETTING TARGET DATE -->
  <script src="script/checkInputs.js"></script>
  <script>
    $(document).ready(function() {
      $("#myTable").DataTable({
        "pageLength": 50
      });

      <?php
      // UNSET ALL THE ERROR SESSION
      unset($_SESSION['municipality']);
      unset($_SESSION['mnc_code']);
      unset($_SESSION['brgy']);
      unset($_SESSION['brgy_code']);
      unset($_SESSION['address']);
      unset($_SESSION['quantity']);
      unset($_SESSION['month']);
      unset($_SESSION['year']);
      unset($_SESSION['exists']);
      unset($_SESSION['inserted']);
      unset($_SESSION['offline']);
      unset($_SESSION['error']);
      unset($_SESSION['address']);
      unset($_SESSION['lot']);
      unset($_SESSION['frontage']);
      unset($_SESSION['existingFirm']);
      ?>

      // CANCEL PROPOSAL
      $(".cancel").click(function(e) {
        e.preventDefault();

        var file_id = $(this).attr("file-id");

        Swal.fire({
          title: "Cancel this proposal?",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Confirm",
          confirmButtonColor: "#45eb45",
          cancelButtonText: "Back",
          cancelButtonColor: "#dc3545",
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              type: "GET",
              url: "functions/cancel.php",
              data: {
                id: file_id
              },
              success: function(res) {
                switch (res) {
                  case "success":
                    Swal.fire({
                      icon: "success",
                      title: "Proposal has been cancelled",
                      iconColor: "#28a745",
                      confirmButtonColor: "#45eb45",
                      confirmButtonText: "Okay",
                      allowOutsideClick: false,
                    }).then(() => {
                      location.reload();
                    });
                    break;
                  default:
                    Swal.fire({
                      icon: "error",
                      title: "Something went wrong",
                      iconColor: "#dc3545",
                      allowOutsideClick: false,
                    })
                }
              }
            })
          }
        })
      })

      // FOR FIRST TIME LOG IN
      <?php if ($firstLogin == 1): ?>
        var myModal = new bootstrap.Modal(document.getElementById('modal'));
        myModal.show();
      <?php elseif ($reset == 1): ?>
        var resetModal = new bootstrap.Modal(document.getElementById("reset"));
        resetModal.show();
      <?php endif; ?>
    });

    $(document).on('submit', 'form[id^="approvedId_"]', function(e) {
      e.preventDefault();

      Swal.fire({
        title: "Submit target date?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes",
        allowOutsideClick: false,
      }).then((result) => {
        if (result.isConfirmed) {
          const update = $(this).serialize();
          const updateBtn = document.getElementById("updateBtn");
          updateBtn.disabled = true;

          $.ajax({
            type: "POST",
            url: "./functions/updateApproved.php",
            data: update,
            success: function(response) {
              switch (response) {
                case "updated":
                  Swal.fire({
                    icon: "success",
                    iconColor: "#28a745",
                    title: "Success",
                    text: "Target date has been added successfully!",
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    willClose: () => {
                      location.reload();
                    },
                    customClass: {
                      popup: 'small-alert',
                      title: 'small-title',
                      content: 'small-content'
                    }
                  });
                  break;
                case "invalid":
                  Swal.fire({
                    icon: "error",
                    title: "Invalid Target Date",
                    text: "Please refer to the minimum required target date",
                    timer: 4000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    customClass: {
                      popup: 'small-alert',
                      title: 'small-title',
                      content: 'small-content'
                    }
                  }).then(() => {
                    Swal.close();
                    updateBtn.disabled = false
                  })
                  break;
                default:
                  Swal.fire({
                    icon: "error",
                    title: "Something went wrong.",
                    text: "Please try again.",
                    confirmButtonText: "Try again",
                    allowOutsideClick: false,
                    confirmButtonColor: "#d33",
                  })
              }
            },
            error: function(xhr, status, error) {
              Swal.fire({
                icon: "error",
                title: "Request Failed",
                text: "There was an error processing your request. Please try again later.",
                confirmButtonText: "Try again",
                confirmButtonColor: "#d33",
                allowOutsideClick: false,
              })
            }
          });
          updateBtn.disabled = false
        }
      });
    });

    // OPEN FORM
    function openForm() {

      var user_id = <?php echo json_encode($user_id) ?>

      <?php

      unset($_SESSION['branch']);
      unset($_SESSION['branch_status']);

      ?>

      let timerInterval;
      Swal.fire({
        title: "Redirecting",
        html: "Please wait...", // Removed <b></b> so the number is not shown
        timer: 1000,
        timerProgressBar: true,
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
          timerInterval = setInterval(() => {}, 100); // Keeps timer logic but does nothing
        },
        willClose: () => {
          clearInterval(timerInterval);
        },
      }).then((result) => {
        if (result.dismiss === Swal.DismissReason.timer) {
          // Make an AJAX request to delete the user data from the backend
          fetch("api/delete_persist_data.php", {
              method: "POST",
              headers: {
                "Content-Type": "application/x-www-form-urlencoded",
              },
              body: "user_id=" + encodeURIComponent(user_id), // Ensure user_id is defined
            })
            .then((response) => response.json())
            .then((data) => {
              if (data.status === "success") {
                // Clear localStorage and redirect
                localStorage.clear();
                location.href = "form.php";
              } else {
                console.error("Failed to delete data:", data.message);
                Swal.fire("Error", "An error occurred while clearing your data.", "error");
              }
            })
            .catch((error) => {
              console.error("Request failed", error);
              Swal.fire("Error", "An error occurred during the request.", "error");
            });
        }
        localStorage.clear();
      });


    }

    // ADD NEW TARGET DATE FOR APPROVED
    document.addEventListener('DOMContentLoaded', function() {
      // Function to generate days of the current month for a specific modal
      function generateDayOptions(modal_id) {

        const selectElement = document.getElementById("target_date_" + modal_id);

        // Check if the select element exists
        if (!selectElement) {
          // console.error("Element with ID target_date_" + modal_id + " not found.");
          return; // Exit the function if the element doesn't exist
        }

        // Get current date
        const today = new Date();
        const currentMonth = today.getMonth(); // 0-indexed (0 = January, 11 = December)
        const currentYear = today.getFullYear();

        // Get the number of days in the current month
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

        // Clear any previous options
        selectElement.innerHTML = "";

        // Generate options from 1 to the number of days in the current month
        for (let i = 1; i <= daysInMonth; i++) {
          const option = document.createElement("option");
          option.value = i;
          option.textContent = i;

          // Append the option to the select element
          selectElement.appendChild(option);
        }
      }

      // Make sure all modals are fully loaded before generating options
      document.querySelectorAll('.modal').forEach(function(modal) {
        const modalId = modal.id;
        generateDayOptions(modalId); // Update the target_date dropdown for this modal
      });

      // SHOW NEW PASSWORD FROM PROMPT
      const newPassInput = document.getElementById('new');
      const confirmPassInput = document.getElementById('confirmPassword');
      const showNewPass = document.getElementById('showNewPassword');
      const showConfirmPass = document.getElementById('showConfirmPassword');

      if (showNewPass) {
        showNewPass.addEventListener('click', function(e) {
          e.preventDefault();

          if (newPassInput.type == "password") {
            newPassInput.type = "text";
            // open
            showNewPass.classList.remove("bi-eye-slash-fill");
            showNewPass.classList.add("bi-eye-fill")
          } else {
            newPassInput.type = "password";
            // close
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
            // open
            showConfirmPass.classList.remove("bi-eye-slash-fill");
            showConfirmPass.classList.add("bi-eye-fill")
          } else {
            confirmPassInput.type = "password";

            // close
            showConfirmPass.classList.remove("bi-eye-fill")
            showConfirmPass.classList.add("bi-eye-slash-fill");
          }
        })
      } else {
        return;
      }
      // END OF SHOW NEW PASSWORD
    });

    function convertToUppercase(inputField) {
      // Make sure inputField is the input element and convert its value to uppercase
      if (inputField && inputField.value) {
        inputField.value = inputField.value.toUpperCase();
      }
    }

    function generateDateSelectors(approvedId) {
      const monthSelect = document.getElementById('target_month_' + approvedId);
      const daySelect = document.getElementById('target_date_' + approvedId);
      const yearSelect = document.getElementById('target_year_' + approvedId);

      const today = new Date();
      const currentYear = today.getFullYear();
      const currentMonth = today.getMonth();
      const currentDay = today.getDate();

      const monthNames = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
      ];

      if (!monthSelect || !yearSelect || !daySelect) {
        console.log("Select element not found!");
        return;
      }

      function updateDays() {
        daySelect.innerHTML = '';

        const selectedMonthName = monthSelect.value;
        const selectedYear = parseInt(yearSelect.value);
        if (!selectedMonthName || isNaN(selectedYear)) return;

        const selectedMonth = monthNames.indexOf(selectedMonthName);
        const daysInMonth = new Date(selectedYear, selectedMonth + 1, 0).getDate();

        for (let day = 1; day <= daysInMonth; day++) {
          const option = document.createElement('option');
          option.value = day;
          option.textContent = day;
          daySelect.appendChild(option);
        }

        // Set default day: If month and year match current date, use today's date; otherwise, default to 1st
        daySelect.value = (selectedMonth === currentMonth && selectedYear === currentYear) ? currentDay : 1;
      }

      monthSelect.addEventListener('change', updateDays);
      yearSelect.addEventListener('change', updateDays);
      updateDays();
    }

    document.querySelectorAll('.approved').forEach(modal => {
      const approvedId = modal.id.split('_')[1]; // Get the approved_id from the modal ID
      generateDateSelectors(approvedId);
    });

    // Function to handle phone number input
    function validatePhoneNumber(event) {
      const input = event.target;
      let value = input.value;

      // Remove all non-numeric characters
      value = value.replace(/\D/g, ''); // Removes everything that's not a digit

      // Ensure the first two digits are '09'
      if (value.length > 0 && value[0] !== '0') {
        value = '0' + value; // Add '0' at the start if missing
      }
      if (value.length > 1 && value[1] !== '9') {
        value = '09' + value.substring(2); // Force '09' as the first two digits
      }

      // Set the cleaned and modified value back to the input field
      input.value = value;
    }

    // Event listener to handle input event for phone number fields
    window.onload = function() {
      const phoneInputs = document.querySelectorAll('input[type="tel"]');
      phoneInputs.forEach(input => {
        input.addEventListener('input', validatePhoneNumber);
      });
    };

    document.addEventListener("contextmenu", function(e) {
      e.preventDefault();
    });

    document.onkeydown = function(e) {
      if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && e.keyCode == 73)) { // F12 or Ctrl+Shift+I
        return false;
      }
    };
  </script>
</body>

</html>