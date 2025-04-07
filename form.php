<?php

include("config.php");
include("servers/server.php");

$key = bin2hex(random_bytes(128));
$token = hash_hmac('sha256', 'For new form', $key);

function backToPage()
{
?>
  <script>
    history.back();
  </script>
  <?php
  exit();
}

function insertTempData($conn, $user_id, $branch, $branch_status, $prov_code, $mun_code, $brgy_code)
{
  try {
    $checkData = $conn->prepare("SELECT user_id FROM persist_data WHERE user_id = :user_id");
    $checkData->bindParam(":user_id", $user_id);
    $checkData->execute();

    $fetchData = $checkData->fetchAll(PDO::FETCH_OBJ);

    if (count($fetchData) == 0) {

      $sql = "INSERT INTO persist_data (user_id, branch, branch_status, prov_code, mnc_code, brgy_code)
            VALUES (:user_id, :branch, :branch_status, :prov_code, :mnc_code, :brgy_code)";
      $stmt = $conn->prepare($sql);

      $stmt->bindValue(':user_id', $user_id, PDO::PARAM_STR);
      $stmt->bindValue(':branch', $branch, PDO::PARAM_STR);
      $stmt->bindValue(':branch_status', $branch_status, PDO::PARAM_STR);
      $stmt->bindValue(':prov_code', $prov_code, PDO::PARAM_STR);
      $stmt->bindValue(':mnc_code', $mun_code, PDO::PARAM_STR);
      $stmt->bindValue(':brgy_code', $brgy_code, PDO::PARAM_STR);
      $stmt->execute();
    } else {
      $sql = "UPDATE persist_data SET branch = :branch, branch_status = :branch_status, prov_code = :prov_code, mnc_code = :mnc_code, brgy_code = :brgy_code WHERE user_id = :user_id";
      $stmt = $conn->prepare($sql);

      $stmt->bindValue(':user_id', $user_id, PDO::PARAM_STR);
      $stmt->bindValue(':branch', $branch, PDO::PARAM_STR);
      $stmt->bindValue(':branch_status', $branch_status, PDO::PARAM_STR);
      $stmt->bindValue(':prov_code', $prov_code, PDO::PARAM_STR);
      $stmt->bindValue(':mnc_code', $mun_code, PDO::PARAM_STR);
      $stmt->bindValue(':brgy_code', $brgy_code, PDO::PARAM_STR);
      $stmt->execute();
    }
    backToPage();
  } catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
  }
}
// Form Process here
if (isset($_POST['submit'])) {

  $warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
  $warehouseLists->execute();
  $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

  $manager = htmlspecialchars($_POST['manager']);
  $user_id = htmlspecialchars($_POST['user_id']);
  $branch = isset($_POST['warehouse']) ? htmlspecialchars($_POST['warehouse']) : (isset($_POST['transferBranch']) ? htmlspecialchars($_POST['transferBranch']) :
    htmlspecialchars($_POST['branch']));
  $branch = trim($branch);
  $branch_status = htmlspecialchars($_POST['branch_status']);
  $area = $_POST['area'];
  $ownership = htmlspecialchars($_POST['ownership']);
  $mnth = htmlspecialchars($_POST['mnth']);
  $yr = htmlspecialchars($_POST['yr']);

  if (isset($_POST['population'])) {
    $population = trim(htmlspecialchars($_POST['population']));
  } else {
    $population = "";
  }
  if (isset($_POST['livelihood'])) {
    $livelihood = trim(htmlspecialchars($_POST['livelihood']));
  } else {
    $livelihood = "";
  }

  // Competitors Checkbox
  if (isset($_POST['firms']) && !empty($_POST['firms'])) {
    $firms = $_POST['firms'];  // This should be an array
    $countFirms = count($firms);

    for ($j = 0; $j < $countFirms; $j++) {
      // Check if the value is empty or not
      if (empty($firms[$j])) {
        continue;
      }
      $selectedFirms[] = $firms[$j];
    }

    // If any valid items were collected, implode them into a string
    if (isset($selectedFirms)) {
      $firm = implode(",", $selectedFirms);
    } else {
      $firm = "";
    }
  } else {
    $firm = "";
  }

  $prov = $_POST['prov_code'];
  $mun = $_POST['mncplty_code'];
  $br = $_POST['brgy_code'];

  if ($branch_status == "New Branch" || $branch_status == "Warehouse") {
    $query = $conn->prepare("SELECT DISTINCT branch FROM branches");
    $query->execute();
    $fetchBranchLists = $query->fetchAll(PDO::FETCH_OBJ);

    if ($fetchBranchLists) {
      foreach ($fetchBranchLists as $branchName) {
        $branchName = $branchName->branch;
        $branchName = trim($branchName);

        if ($branch == $branchName) {
          $compareBranch = $conn->prepare("SELECT branch FROM form WHERE branch = :branch AND branch_status != 'Transfer'");
          $compareBranch->bindParam(":branch", $branch);
          $compareBranch->execute();

          $fetchComparedBranch = $compareBranch->fetchAll(PDO::FETCH_OBJ);

          if ($fetchComparedBranch) {
            $_SESSION['exists'] = "exists";
            insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
          }
        }
      }
    }
  }

  $checkMonth = $conn->prepare("SELECT target_month, target_year FROM target_date WHERE region = :region");
  $checkMonth->bindParam(":region", $area);
  $checkMonth->execute();

  $fetchTargets = $checkMonth->fetchAll(PDO::FETCH_OBJ);
  if ($fetchTargets) {
    foreach ($fetchTargets as $targetMonth) {
      $target_Month = $targetMonth->target_month;
      $targetYear = $targetMonth->target_year;

      $inputDate = strtotime($mnth . ', ' . $yr);
      $targetDate = strtotime($target_Month . ', ' . $targetYear);

      $inputMonthNum = date('n', strtotime($mnth));        // e.g., "March" => 3
      $targetMonthNum = date('n', strtotime($target_Month)); // e.g., "May" => 5

      // Compare years first
      // if ($yr < $targetYear || ($yr == $targetYear && $inputMonthNum < $targetMonthNum)) {
      //   // Input year is less than target year => INVALID
      //   $_SESSION['shortMonth'] = "invalid month";
      //   insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
      // }
      // elseif ($yr == $targetYear && $inputMonthNum < $targetMonthNum) {
      //   // Same year, but input month is less than target month => INVALID
      //   $_SESSION['shortMonth'] = "invalid month";
      //   insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
      // }
      // if ($yr < $targetYear) {
      //   $_SESSION['shortMonth'] = "invalid month";
      //   insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
      // } elseif ($yr == $targetYear) {
      //   if ($inputMonthNum < $targetMonthNum) {
      //     $_SESSION['shortMonth'] = "invalid month";
      //     insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
      //   } elseif ($inputMonthNum < $targetMonthNum) {
      //     $_SESSION['shortMonth'] = "invalid month"; // This prevents months greater than target
      //     insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
      //   }
      // }
      if ($yr < $targetYear || ($yr == $targetYear && $inputMonthNum < $targetMonthNum)) {
        // If the year is before the target OR the same year but before the target month -> INVALID
        $_SESSION['shortMonth'] = "invalid month";
        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
      }
    }
  } else {
    // Convert month names to numbers
    function monthToNumber($monthName)
    {
      $months = [
        "January" => 1,
        "February" => 2,
        "March" => 3,
        "April" => 4,
        "May" => 5,
        "June" => 6,
        "July" => 7,
        "August" => 8,
        "September" => 9,
        "October" => 10,
        "November" => 11,
        "December" => 12,
      ];
      return $months[$monthName];
    }

    // Get the current month in full textual representation (e.g., "September")
    $currentMonth = date("F");

    $monthNumber = monthToNumber($mnth);
    $currentMonthNumber = monthToNumber($currentMonth);

    if ($yr < date('Y')) {
      $_SESSION['year'] = "year";
      insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
    } else {
      if ($monthNumber <= $currentMonthNumber) {
        $_SESSION['month'] = "month";
        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
      }
    }
  }

  $checkBranch = $conn->prepare("SELECT branch FROM form WHERE branch = :branch AND status != 'Rejected' AND user_id != :user_id");
  $checkBranch->bindParam(":branch", $branch);
  $checkBranch->bindParam(":user_id", $user_id);
  $checkBranch->execute();

  $countBranch = $checkBranch->fetchAll(PDO::FETCH_OBJ);

  if ($countBranch) {
    $_SESSION['exists'] = 'exists';
    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
  }

  // CHECK DUPLICATED PROCESSING BRANCH
  $checkProcessingBranch = $conn->prepare("SELECT branch FROM form WHERE branch = :branch AND status = 'Processing' AND user_id = :user_id");
  $checkProcessingBranch->bindParam(":branch", $branch);
  $checkProcessingBranch->bindParam(":user_id", $user_id);
  $checkProcessingBranch->execute();

  $fetchProcessingBranch = $checkProcessingBranch->fetchAll(PDO::FETCH_OBJ);

  if (count($fetchProcessingBranch) >= 1) {
    $_SESSION['exists'] = 'exists';
    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
  }

  $province = htmlspecialchars($_POST['prov_code']);

  $selectProvince = $server->prepare("SELECT Name FROM PHR1 WHERE Code = :code");
  $selectProvince->bindParam(":code", $province);
  $selectProvince->execute();

  $fetchSelectProvince = $selectProvince->fetchAll(PDO::FETCH_OBJ);

  if ($fetchSelectProvince) {
    foreach ($fetchSelectProvince as $provinces) {
      $provi = $provinces->Name;
    }
  }

  // NEW MUNICIPALITY
  $mncplty_code = htmlspecialchars($_POST['mncplty_code']);

  $selectMunicipality = $server->prepare("SELECT Code, Name FROM PHR2 WHERE Code = :code");
  $selectMunicipality->bindParam(":code", $mncplty_code);
  $selectMunicipality->execute();

  $municipalityRows = $selectMunicipality->fetchAll(PDO::FETCH_OBJ);

  if ($municipalityRows) {
    foreach ($municipalityRows as $municipalityRow) {
      $mnc = $municipalityRow->Name;
      $mnc_code = $municipalityRow->Code;

      $_SESSION['municipality'] = $mnc;
      $_SESSION['mnc_code'] = $mnc_code;
    }
  }

  $brgy_code = htmlspecialchars($_POST['brgy_code']);

  $selectBrgy = $server->prepare("SELECT Code, Name FROM PHR3 WHERE Code = :code");
  $selectBrgy->bindParam(":code", $brgy_code);
  $selectBrgy->execute();

  $baranggayRows = $selectBrgy->fetchAll(PDO::FETCH_OBJ);

  if ($baranggayRows) {
    foreach ($baranggayRows as $baranggayRow) {
      $brgy = $baranggayRow->Name;
      $brgy_code = $baranggayRow->Code;
      $_SESSION['brgy'] = $brgy;
      $_SESSION['brgy_code'] = $brgy_code;
    }
  }

  $street = htmlspecialchars($_POST['st']);
  $building = htmlspecialchars($_POST['bldg']);

  $rm = htmlspecialchars($_POST['rm']);
  $rm_contact = htmlspecialchars($_POST['rm_contact']);

  if (isset($_POST['bm'])) {
    $bm = htmlspecialchars($_POST['bm']);
  } else {
    $bm = '';
  }
  if (isset($_POST['bm_contact'])) {
    $bm_contact = htmlspecialchars($_POST['bm_contact']);
  } else {
    $bm_contact = '';
  }

  if (isset($_POST['cncm'])) {
    if ($branch_status == "Warehouse") {
      $warehouseman = htmlspecialchars($_POST['cncm']);
      $cncm = "";
    } elseif ($branch_status == "Transfer" && in_array($branch, $warehouses)) {

      $warehouseman = htmlspecialchars(($_POST['cncm']));
      $cncm = "";
    } else {
      $cncm = htmlspecialchars($_POST['cncm']);
      $warehouseman = "";
    }
  } else {
    $cncm = '';
    $warehouseman = '';
  }

  if (isset($_POST['cncm_contact'])) {
    if ($branch_status == "Warehouse") {
      $cncm_contact = '';
      $warehouseman_contact = htmlspecialchars($_POST['cncm_contact']);
    } elseif ($branch_status == "Transfer" && in_array($branch, $warehouses)) {
      $warehouseman_contact = htmlspecialchars(($_POST['cncm_contact']));
      $cncm_contact = "";
    } else {
      $cncm_contact = htmlspecialchars($_POST['cncm_contact']);
      $warehouseman_contact = '';
    }
  } else {
    $cncm_contact = '';
    $warehouseman_contact = '';
  }

  $company = htmlspecialchars($_POST['company']);

  if (isset($_POST['prprty'])) {
    $prprty = $_POST['prprty'];
    if ($prprty == '' || empty($prprty)) {
      $prprty = "";
    } else {
      $prprty = $_POST['prprty'];
    }
  }

  $zip_code = htmlspecialchars($_POST['zip']);

  $remarks = $_POST['remarks'];
  $lot = htmlspecialchars($_POST['lot']);
  $frontage = htmlspecialchars($_POST['frontage']);

  $checkArea = $conn->prepare("SELECT lot, frontage, region FROM area WHERE region = :region");
  $checkArea->bindParam(":region", $area);
  $checkArea->execute();

  $fetchArea = $checkArea->fetchAll(PDO::FETCH_OBJ);

  if (count($fetchArea) > 0) {
    foreach ($fetchArea as $land) {
      $lotsqm = $land->lot;
      $frontagesqm = $land->frontage;

      if ($lot < $lotsqm) {
        $_SESSION['lot'] = "lot";
        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
      }
      if ($frontage < $frontagesqm) {
        $_SESSION['frontage'] = "frontage";
        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
      }
    }
  }
  // NOT WORKING DEFAULT SETTINGS
  else {
    if ($lot < 500) {
      $_SESSION['lot'] = "lot";
      insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
    }
    if ($frontage < 20) {
      $_SESSION['frontage'] = "frontage";
      insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
    }
  }

  // Bank Checkbox
  if (isset($_POST['bank']) && !empty($_POST['bank'])) {
    $stat_bank = $_POST['bank'];  // This should be an array
    $countBank = count($stat_bank);

    for ($j = 0; $j < $countBank; $j++) {
      // Check if the value is empty or not
      if (empty($stat_bank[$j])) {
        continue;
      }
      // Add the valid value to the stat_bank array
      $final_bank[] = $stat_bank[$j];
    }

    // If any valid items were collected, implode them into a string
    if (isset($final_bank)) {
      $bank = implode(",", $final_bank);
    } else {
      $bank = '';  // If no valid items were found
    }
  } else {
    $bank = '';
  }

  if (isset($_POST['distance'])) {
    // Initialize $dist as an empty array to avoid "undefined variable" errors
    $dist = [];
    if (empty($_POST['distance']) || $_POST['distance'] == []) {
      // If no data, set $distance to an empty string
      $distance = [];
    } else {
      // Process the provided distance data
      $selectedDistance = $_POST['distance'];
      $countDistance = count($selectedDistance);

      for ($k = 0; $k < $countDistance; $k++) {
        // Skip empty entries
        if (
          $selectedDistance[$k] == "" || empty($selectedDistance[$k])
        ) {
          continue;
        }
        $dist[] = $selectedDistance[$k];  // Add valid distances to $dist array
      }

      // Join the valid distances into a comma-separated string
      $distance = implode(",", $dist);
    }
  } else {
    // If 'distance' is not set, set $distance to an empty string
    $distance = '';
  }

  // Initialize $telecommunication to ensure it's always defined
  $telecommunication = [];

  if (isset($_POST['telco']) && !empty($_POST['telco'])) {
    // Process the provided telecommunication data
    $selectedTelco = $_POST['telco'];
    $countTelco = count($selectedTelco);

    for ($l = 0; $l < $countTelco; $l++) {
      // Skip empty entries
      if (empty($selectedTelco[$l])) {
        continue;
      }
      $telecommunication[] = $selectedTelco[$l]; // Add valid telco to array
    }

    // Join the valid telecommunication entries into a comma-separated string
    $telcom = implode(",", $telecommunication);
  } else {
    // If no data is provided, set $telcom to an empty string
    $telcom = '';
  }
  $status = "Processing";

  $map = $_FILES['map']['name'];
  $mapTmpName = $_FILES['map']['tmp_name'];
  $mapExt = pathinfo($map, PATHINFO_EXTENSION);

  $front = $_FILES['front']['name'];
  $frontTmpName = $_FILES['front']['tmp_name'];
  $frontExt = pathinfo($front, PATHINFO_EXTENSION);

  $right = $_FILES['right']['name'];
  $rightTmpName = $_FILES['right']['tmp_name'];
  $rightExt = pathinfo($right, PATHINFO_EXTENSION);

  $rear = $_FILES['rear']['name'];
  $rearTmpName = $_FILES['rear']['tmp_name'];
  $rearExt = pathinfo($rear, PATHINFO_EXTENSION);

  $left = $_FILES['left']['name'];
  $leftTmpName = $_FILES['left']['tmp_name'];
  $leftExt = pathinfo($left, PATHINFO_EXTENSION);

  $landmark = $_FILES['landmark']['name'][0];
  $landmarkTmpName = $_FILES['landmark']['tmp_name'][0];
  $landmarkExt = pathinfo($landmark, PATHINFO_EXTENSION);

  $allowed = array('jpg', 'jpeg', 'png');

  $key = htmlspecialchars($_POST['key']);
  $token = hash_hmac('sha256', 'For new form', $key);

  $counterLandmark = count($_FILES['landmark']['name']);

  if ($counterLandmark > 3) {
    $_SESSION['quantity'] = "quantity";
    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
  }

  if (!in_array($mapExt, $allowed)) {
    $_SESSION['invalid'] = "invalid";
    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
  }
  if (!in_array($frontExt, $allowed)) {
    $_SESSION['invalid'] = "invalid";
    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
  }
  if (!in_array($rightExt, $allowed)) {
    $_SESSION['invalid'] = "invalid";
    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
  }
  if (!in_array($rearExt, $allowed)) {
    $_SESSION['invalid'] = "invalid";
    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
  }
  if (!in_array($leftExt, $allowed)) {
    $_SESSION['invalid'] = "invalid";
    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
  }
  for ($j = 0; $j < count($_FILES['landmark']['tmp_name']); $j++) {
    $landmark = $_FILES['landmark']['name'][$j];
    $marks = pathinfo($landmark, PATHINFO_EXTENSION);
    if (!in_array($marks, $allowed)) {
      $_SESSION['invalid'] = "invalid";
    }
  }

  try {
    if (hash_equals($token, $_POST['token'])) {

      $checkTransferDir = $conn->prepare("SELECT branch FROM form WHERE branch = :branch AND status = 'Approved' AND user_id = :user_id");
      $checkTransferDir->bindParam(":branch", $branch);
      $checkTransferDir->bindParam(":user_id", $user_id);
      $checkTransferDir->execute();

      $fetchCheckTransferDir = $checkTransferDir->fetchAll(PDO::FETCH_OBJ);

      if ($fetchCheckTransferDir) {
        $transferApproved = $conn->prepare("SELECT id, user_id, manager, branch, mapView, frontView, rightView, rearView, leftView, landmark FROM form WHERE branch = :branch AND status = 'Approved' AND user_id = :user_id");
        $transferApproved->bindParam(":branch", $branch);
        $transferApproved->bindParam(":user_id", $user_id);
        $transferApproved->execute();

        $fetchTransferApproved = $transferApproved->fetchAll(PDO::FETCH_OBJ);

        $root = 'users/';
        $filesDirectory = "";
        if ($fetchTransferApproved) {
          foreach ($fetchTransferApproved as $row) {
            $approved_id = $row->id;
            $rm_id = $row->user_id;
            $person = $row->manager;
            $approveBranch = $row->branch;
            $approvedMap = $row->mapView;
            $approvedFront = $row->frontView;
            $approvedRight = $row->rightView;
            $approvedRear = $row->rearView;
            $approvedLeft = $row->leftView;
            $approvedLandmark = $row->landmark;

            $approvedLandmarks = explode(", ", $approvedLandmark);

            $filesDirectory = $rm_id . ' - ' . $person . '/' . $rm_id . ' - ' . $approveBranch  . '/';

            try {
              unlink($root . $filesDirectory . 'map/' . $approvedMap);
              unlink($root . $filesDirectory . 'front/' . $approvedFront);
              unlink($root . $filesDirectory . 'right/' . $approvedRight);
              unlink($root . $filesDirectory . 'rear/' . $approvedRear);
              unlink($root . $filesDirectory . 'left/' . $approvedLeft);

              for ($j = 0; $j < count($approvedLandmarks); $j++) {
                unlink($root . $filesDirectory . 'landmark/' . $approvedLandmarks[$j]);
              }

              $fileDir = ['map', 'front', 'right', 'rear', 'left', 'landmark'];

              foreach ($fileDir as $subDirectory) {
                rmdir($root . $filesDirectory . $subDirectory);
              }
              rmdir($root . $filesDirectory);
            } catch (PDOException $e) {
              errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
            }

            $updateApproved = $conn->prepare("UPDATE form SET mapView = '', frontView = '', rightView = '', rearView = '', leftView = '', landmark = '' WHERE id = :id");
            $updateApproved->bindParam(":id", $approved_id);
            $updateApproved->execute();
          }
        }
      }

      $dir = 'users/' . $user_id . ' - ' . $manager . '/' . $user_id . ' - ' . $branch;
      if (file_exists($dir)) {
        // DUPLICATE DIRECTORY || MUST BE CONFIGURED
        $_SESSION['exists'] = "exists";
        try {
          insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
        } catch (PDOException $e) {
          errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
          backToPage();
        }
      }

      // COUNT THE NUMBER OF LANDMARK
      $countLandmark = count($_FILES['landmark']['tmp_name']);

      if ($countLandmark == 1) {

        // CHECK THE FILE SIZE OF AN IMAGE
        if ($_FILES['map']['size'] > 5000000 || $_FILES['front']['size'] > 5000000 || $_FILES['right']['size'] > 5000000 || $_FILES['rear']['size'] > 5000000 || $_FILES['left']['size'] > 5000000 || $_FILES['landmark']['size'][0] > 5000000) {
          $_SESSION['exceed'] = "exceed";
          try {
            insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
          } catch (PDOException $e) {
            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
            backToPage();
          }
        } else {

          try {

            $directory = 'users/' . $user_id . ' - ' . $manager . '/' . $user_id . ' - ' . $branch . '/';

            $mView = $_FILES['map']['name'];
            $mExt = explode(".", $mView);
            $actualMapFile = strtolower(end($mExt));

            $newMView = $mExt[0];
            $newMViewExt = $mExt[1];

            $fView = $_FILES['front']['name'];
            $fExt = explode(".", $fView);
            $actualFrontFile = strtolower(end($fExt));

            $newFView = $fExt[0];
            $newFViewExt = $fExt[1];
            // END OF FRONT

            $rView = $_FILES['right']['name'];
            $rExt = explode(".", $rView);
            $actualRightFile = strtolower(end($rExt));

            $newRView = $rExt[0];
            $newRViewExt = $rExt[1];
            // END OF RIGHT

            $bView = $_FILES['rear']['name'];
            $bExt = explode(".", $bView);
            $actualRearFile = strtolower(end($bExt));

            $newBView = $bExt[0];
            $newBViewExt = $bExt[1];
            // END OF REAR

            $lView = $_FILES['left']['name'];
            $lExt = explode(".", $lView);
            $actualLeftFile = strtolower(end($lExt));

            $newLView = $lExt[0];
            $newLViewExt = $lExt[1];
            // END OF LEFT

            // LANDMARK
            $landmark = $_FILES['landmark']['name'][0];
            $landmarkTmpName = $_FILES['landmark']['tmp_name'][0];
            $exploded = explode('.', $landmark);
            $fileActualExt = strtolower(end($exploded));

            $newFileName = explode('.', $_FILES['landmark']['name'][0]);
            $newName = $exploded[0];
            $newExt = $exploded[1];

            // END OF LANDMARK

            // Inserting the data to the database
            $insert = $conn->prepare("INSERT INTO form 
                                        (user_id, manager, branch, branch_status, area, ownership, 
                                        mnth, yr, regional_manager, rm_contact, branch_manager, bm_contact, cnc_manager, cncm_contact, whsman, whsman_contact,
                                        company, property, population, livelihood, firms, street, building, brgy, municipality, province, zip_code, bank, distance, telcom, remarks, lot, frontage, 
                                        mapView, frontView, rightView, rearView, leftView, landmark, cancelled, status, created, modified) 
                                        VALUES (:user_id, :manager, :branch, :branch_status, 
                                        :area, :ownership, :mnth, :yr, :regional_manager, :rm_contact, :branch_manager, 
                                        :bm_contact, :cnc_manager, :cncm_contact, :whsman, :whsman_contact, :company, :property, :population, :livelihood, :firms, :street, :building, :brgy, :municipality, :province, :zip_code, :bank, :distance, :telcom, 
                                        :remarks, :lot, :frontage, :mapView, :frontView, :rightView, :rearView, :leftView, :landmark, 0, :status, SYSDATETIME(), SYSDATETIME())");

            $insert->bindParam(":user_id", $user_id, PDO::PARAM_INT);
            $insert->bindParam(":manager", $manager, PDO::PARAM_STR);
            $insert->bindParam(":branch", $branch, PDO::PARAM_STR);
            $insert->bindParam(":branch_status", $branch_status, PDO::PARAM_STR);
            $insert->bindParam(":area", $area, PDO::PARAM_STR);
            $insert->bindParam(":ownership", $ownership, PDO::PARAM_STR);
            $insert->bindParam(":mnth", $mnth, PDO::PARAM_STR);
            $insert->bindParam(":yr", $yr, PDO::PARAM_STR);
            $insert->bindParam(":regional_manager", $rm, PDO::PARAM_STR);
            $insert->bindParam(":rm_contact", $rm_contact, PDO::PARAM_STR);
            $insert->bindParam(":branch_manager", $bm, PDO::PARAM_STR);
            $insert->bindParam(":bm_contact", $bm_contact, PDO::PARAM_STR);
            $insert->bindParam(":cnc_manager", $cncm, PDO::PARAM_STR);
            $insert->bindParam(":cncm_contact", $cncm_contact);
            $insert->bindParam(":whsman", $warehouseman);
            $insert->bindParam(":whsman_contact", $warehouseman_contact);
            $insert->bindParam(":company", $company, PDO::PARAM_STR);
            $insert->bindParam(":property", $prprty, PDO::PARAM_STR);
            $insert->bindParam(":population", $population, PDO::PARAM_STR);
            $insert->bindParam(":livelihood", $livelihood, PDO::PARAM_STR);
            $insert->bindParam(":firms", $firm, PDO::PARAM_STR);
            $insert->bindParam(":street", $street, PDO::PARAM_STR);
            $insert->bindParam(":building", $building, PDO::PARAM_STR);
            $insert->bindParam(":brgy", $brgy, PDO::PARAM_STR);
            $insert->bindParam(":municipality", $mnc, PDO::PARAM_STR);
            $insert->bindParam(":province", $provi, PDO::PARAM_STR);
            $insert->bindParam(":zip_code", $zip_code, PDO::PARAM_INT);
            $insert->bindParam(":bank", $bank, PDO::PARAM_STR);
            $insert->bindParam(":distance", $distance, PDO::PARAM_STR);
            $insert->bindParam(":telcom", $telcom, PDO::PARAM_STR);
            $insert->bindParam(":remarks", $remarks, PDO::PARAM_STR);
            $insert->bindParam(":lot", $lot, PDO::PARAM_STR);
            $insert->bindParam(":frontage", $frontage, PDO::PARAM_STR);
            // Images
            $insert->bindParam(":mapView", $map, PDO::PARAM_LOB);
            $insert->bindParam(":frontView", $front, PDO::PARAM_LOB);
            $insert->bindParam(":rightView", $right, PDO::PARAM_LOB);
            $insert->bindParam(":rearView", $rear, PDO::PARAM_LOB);
            $insert->bindParam(":leftView", $left, PDO::PARAM_LOB);
            $insert->bindParam(":landmark", $landmark, PDO::PARAM_LOB);
            $insert->bindParam(":status", $status, PDO::PARAM_STR);
            $insert->execute();

            // Ensure the base directory exists, create if necessary
            $baseDir = rtrim($directory, '/'); // Ensure no trailing slash
            if (!file_exists($baseDir)) {
              if (!mkdir($baseDir, 0755, true)) {
                die("Failed to create base directory: $baseDir");
              }
            }

            // List of subdirectories to create (for each type of file)
            $subDirs = ['map', 'front', 'right', 'rear', 'left', 'landmark'];

            // Create subdirectories inside the base directory
            foreach ($subDirs as $subDir) {
              $path = $baseDir . '/' . $subDir;  // Correct path concatenation
              if (!file_exists($path)) {
                if (!mkdir($path, 0755, true)) {
                  die("Failed to create subdirectory: $path");
                }
              }
            }

            // Function to move uploaded file
            function moveUploadedFile($tmpName, $path, $filename)
            {
              if (is_uploaded_file($tmpName)) {
                return move_uploaded_file($tmpName, $path . '/' . $filename);
              }
              return false;  // Return false if the file is not uploaded
            }

            // List of file input names and corresponding subdirectories
            $uploads = [
              'map' => 'map',
              'front' => 'front',
              'right' => 'right',
              'rear' => 'rear',
              'left' => 'left',
              'landmark' => 'landmark',
            ];

            // Handle file uploads for each category (map, front, right, etc.)
            foreach ($uploads as $inputName => $subDir) {
              // Check if the file is uploaded
              if (isset($_FILES[$inputName])) {
                // If the input is a single file (not an array)
                if (!is_array($_FILES[$inputName]['name'])) {
                  // Single file upload
                  $tmpName = $_FILES[$inputName]['tmp_name'];
                  $filename = $_FILES[$inputName]['name'];

                  // Define the target directory for this subdirectory
                  $uploadPath = $baseDir . '/' . $subDir;

                  // Ensure the directory exists
                  if (!file_exists($uploadPath)) {
                    if (!mkdir($uploadPath, 0755, true)) {
                      die("Failed to create directory for $subDir: $uploadPath");
                    }
                  }

                  // Ensure the directory is writable
                  if (!is_writable($uploadPath)) {
                    die("Directory is not writable for $subDir: $uploadPath");
                  }

                  // Attempt to move the uploaded file to the appropriate subdirectory
                  $fileMoved = moveUploadedFile($tmpName, $uploadPath, $filename);

                  // Check if the file was successfully moved
                  if (!$fileMoved) {
                    die("Failed to move file for $subDir: $filename");
                  }
                }
                // If the input is an array (landmark[]), handle multiple files
                elseif (is_array($_FILES[$inputName]['name'])) {
                  // Loop through the uploaded files (in case multiple files are uploaded)
                  foreach ($_FILES[$inputName]['name'] as $index => $filename) {
                    // Get the temporary file name
                    $tmpName = $_FILES[$inputName]['tmp_name'][$index];

                    // Define the target directory for this subdirectory
                    $uploadPath = $baseDir . '/' . $subDir;

                    // Ensure the directory exists
                    if (!file_exists($uploadPath)) {
                      if (!mkdir($uploadPath, 0755, true)) {
                        die("Failed to create directory for $subDir: $uploadPath");
                      }
                    }

                    // Ensure the directory is writable
                    if (!is_writable($uploadPath)) {
                      die("Directory is not writable for $subDir: $uploadPath");
                    }

                    // Attempt to move the uploaded file to the appropriate subdirectory
                    $fileMoved = moveUploadedFile($tmpName, $uploadPath, $filename);

                    // Check if the file was successfully moved
                    if (!$fileMoved) {
                      die("Failed to move file for $subDir: $filename");
                    }
                  }
                }
              } else {
                // Handle the case where no files are uploaded or there is an error
                echo "Error with file upload for $subDir: " . $_FILES[$inputName]['error'] . "<br>";
              }
            }

            $_SESSION['inserted'] = "inserted";
  ?>
            <script>
              localStorage.clear();
            </script>
            <?php

            $truncate = $conn->prepare("DELETE FROM persist_data WHERE user_id = :user_id");
            $truncate->bindParam(":user_id", $user_id);
            $truncate->execute();

            redirect("home.php");
          } catch (PDOException $e) {
            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
            backToPage();
          }
        }
      } else {

        try {
          for ($l = 0; $l < $countLandmark; $l++) {
            // CHECK THE FILE SIZE OF AN IMAGE
            if ($_FILES['map']['size'] > 5000000 || $_FILES['front']['size'] > 5000000 || $_FILES['right']['size'] > 5000000 || $_FILES['rear']['size'] > 5000000 || $_FILES['left']['size'] > 5000000 || $_FILES['landmark']['size'][$l] > 5000000) {
              $_SESSION['exceed'] = "exceed";
              if (insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br)) {
                echo "Temporary data inserted successfully!";
              }
            } else {

              $directory = 'users/' . $user_id . ' - ' . $manager . '/' . $user_id . ' - ' . $branch . '/';

              // Inserting the data to the database
              $insertQuery = "INSERT INTO form 
                                      (user_id, manager, branch, branch_status, area, ownership, 
                                      mnth, yr, regional_manager, rm_contact, branch_manager, bm_contact, cnc_manager, cncm_contact, whsman, whsman_contact,
                                      company, property, population, livelihood, firms, street, building, brgy, municipality, province, zip_code, bank, distance, telcom, remarks, lot, frontage,
                                      mapView, frontView, rightView, rearView, leftView, landmark, cancelled, status, created, modified) 
                                      VALUES (:user_id, :manager, :branch, :branch_status, 
                                      :area, :ownership, :mnth, :yr, :regional_manager, :rm_contact, :branch_manager, 
                                      :bm_contact, :cnc_manager, :cncm_contact, :whsman, :whsman_contact, :company, :property, :population, :livelihood, :firms, :street, :building, :brgy, :municipality, :province, 
                                      :zip_code, :bank, :distance, :telcom, :remarks, :lot, :frontage, :mapView, :frontView, :rightView, :rearView, :leftView, :landmark, 0, :status, SYSDATETIME(), SYSDATETIME())";

              $insert = $conn->prepare($insertQuery);
              $insert->bindParam(":user_id", $user_id, PDO::PARAM_STR);
              $insert->bindParam(":manager", $manager, PDO::PARAM_STR);
              $insert->bindParam(":branch", $branch, PDO::PARAM_STR);
              $insert->bindParam(":branch_status", $branch_status, PDO::PARAM_STR);
              $insert->bindParam(":area", $area, PDO::PARAM_STR);
              $insert->bindParam(":ownership", $ownership, PDO::PARAM_STR);
              $insert->bindParam(":mnth", $mnth, PDO::PARAM_STR);
              $insert->bindParam(":yr", $yr, PDO::PARAM_STR);
              $insert->bindParam(":regional_manager", $rm, PDO::PARAM_STR);
              $insert->bindParam(":rm_contact", $rm_contact, PDO::PARAM_STR);
              $insert->bindParam(":branch_manager", $bm, PDO::PARAM_STR);
              $insert->bindParam(":bm_contact", $bm_contact, PDO::PARAM_STR);
              $insert->bindParam(":cnc_manager", $cncm, PDO::PARAM_STR);
              $insert->bindParam(":cncm_contact", $cncm_contact, PDO::PARAM_STR);
              $insert->bindParam(":whsman", $warehouseman, PDO::PARAM_STR);
              $insert->bindParam(":whsman_contact", $warehouseman_contact, PDO::PARAM_STR);
              $insert->bindParam(":company", $company, PDO::PARAM_STR);
              $insert->bindParam(":property", $prprty, PDO::PARAM_STR);
              $insert->bindParam(":population", $population, PDO::PARAM_STR);
              $insert->bindParam(":livelihood", $livelihood, PDO::PARAM_STR);
              $insert->bindParam(":firms", $firm, PDO::PARAM_STR);
              $insert->bindParam(":street", $street, PDO::PARAM_STR);
              $insert->bindParam(":building", $building, PDO::PARAM_STR);
              $insert->bindParam(":brgy", $brgy, PDO::PARAM_STR);
              $insert->bindParam(":municipality", $mnc, PDO::PARAM_STR);
              $insert->bindParam(":province", $provi, PDO::PARAM_STR);
              $insert->bindParam(":zip_code", $zip_code, PDO::PARAM_STR);
              $insert->bindParam(":bank", $bank, PDO::PARAM_STR);
              $insert->bindParam(":distance", $distance, PDO::PARAM_STR);
              $insert->bindParam(":telcom", $telcom, PDO::PARAM_STR);
              $insert->bindParam(":remarks", $remarks, PDO::PARAM_STR);
              $insert->bindParam(":lot", $lot, PDO::PARAM_STR);
              $insert->bindParam(":frontage", $frontage, PDO::PARAM_STR);
              $insert->bindParam(":mapView", $map, PDO::PARAM_LOB);
              $insert->bindParam(":frontView", $front, PDO::PARAM_LOB);
              $insert->bindParam(":rightView", $right, PDO::PARAM_LOB);
              $insert->bindParam(":rearView", $rear, PDO::PARAM_LOB);
              $insert->bindParam(":leftView", $left, PDO::PARAM_LOB);
              $insert->bindParam(":landmark", $items, PDO::PARAM_LOB);
              $insert->bindParam(":status", $status, PDO::PARAM_STR);

              // Ensure the base directory exists, create if necessary
              $baseDir = rtrim($directory, '/'); // Ensure no trailing slash
              if (!file_exists($baseDir)) {
                if (!mkdir($baseDir, 0755, true)) {
                  die("Failed to create base directory: $baseDir");
                }
              }

              // List of subdirectories to create (for each type of file)
              $subDirs = [
                'map',
                'front',
                'right',
                'rear',
                'left',
                'landmark'
              ];

              // Create subdirectories inside the base directory
              foreach ($subDirs as $subDir) {
                $path = $baseDir . '/' . $subDir;  // Correct path concatenation
                if (!file_exists($path)) {
                  if (!mkdir($path, 0755, true)) {
                    die("Failed to create subdirectory: $path");
                  }
                }
              }

              // Function to move uploaded file
              function moveUploadedFile($tmpName, $path, $filename)
              {
                if (is_uploaded_file($tmpName)) {
                  return move_uploaded_file($tmpName, $path . '/' . $filename);
                }
                return false;  // Return false if the file is not uploaded
              }

              // List of file input names and corresponding subdirectories
              $uploads = [
                'map' => 'map',
                'front' => 'front',
                'right' => 'right',
                'rear' => 'rear',
                'left' => 'left',
                'landmark' => 'landmark',
              ];

              // Handle file uploads for each category (map, front, right, etc.)
              foreach ($uploads as $inputName => $subDir) {
                // Check if the file is uploaded
                if (isset($_FILES[$inputName])) {
                  // If the input is a single file (not an array)
                  if (!is_array($_FILES[$inputName]['name'])) {
                    // Single file upload
                    $tmpName = $_FILES[$inputName]['tmp_name'];
                    $filename = $_FILES[$inputName]['name'];

                    // Define the target directory for this subdirectory
                    $uploadPath = $baseDir . '/' . $subDir;

                    // Ensure the directory exists
                    if (!file_exists($uploadPath)) {
                      if (!mkdir($uploadPath, 0755, true)) {
                        die("Failed to create directory for $subDir: $uploadPath");
                      }
                    }

                    // Ensure the directory is writable
                    if (!is_writable($uploadPath)) {
                      die("Directory is not writable for $subDir: $uploadPath");
                    }

                    // Attempt to move the uploaded file to the appropriate subdirectory
                    $fileMoved = moveUploadedFile($tmpName, $uploadPath, $filename);

                    // Check if the file was successfully moved
                    if (!$fileMoved) {
                      die("Failed to move file for $subDir: $filename");
                    }
                  }
                  // If the input is an array (landmark[]), handle multiple files
                  elseif (is_array($_FILES[$inputName]['name'])) {
                    // Loop through the uploaded files (in case multiple files are uploaded)
                    foreach ($_FILES[$inputName]['name'] as $index => $filename) {
                      // Get the temporary file name
                      $tmpName = $_FILES[$inputName]['tmp_name'][$index];

                      // Handle file size check (5MB limit)
                      if ($_FILES[$inputName]['size'][$index] > 5000000) {
                        $_SESSION['exceed'] = "exceed";
                        if (insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br)) {
                          echo "Temporary data inserted successfully!";
                        }
                      }

                      // Define the target directory for this subdirectory (landmark specifically)
                      $uploadPath = $baseDir . '/landmark'; // Store all landmark files in 'landmark' subdir

                      // Ensure the 'landmark' directory exists
                      if (!file_exists($uploadPath)) {
                        if (!mkdir($uploadPath, 0755, true)) {
                          die("Failed to create landmark directory: $uploadPath");
                        }
                      }

                      // Ensure the directory is writable
                      if (!is_writable($uploadPath)) {
                        die("Directory is not writable for landmark: $uploadPath");
                      }

                      // Attempt to move the uploaded landmark file to the 'landmark' subdirectory
                      $fileMoved = moveUploadedFile($tmpName, $uploadPath, $filename);

                      // Check if the file was successfully moved
                      if (!$fileMoved) {
                        die("Failed to move landmark file: $filename");
                      }

                      // Optionally, store the landmark filename in an array or database
                      $landmarks[] = $filename;
                    }
                  }
                } else {
                  // Handle the case where no files are uploaded or there is an error
                  echo "Error with file upload for $subDir: " . $_FILES[$inputName]['error'] . "<br>";
                }
              }

              // If you need to insert the list of landmark files into a database
              if (!empty($landmarks)) {
                $items = implode(", ", $landmarks);
                $insert->bindParam(":landmark", $items);
                $insert->bindParam(":status", $status);
                $insert->execute();
              }

              $_SESSION['inserted'] = "inserted";
            ?>
              <script>
                localStorage.clear();
              </script>
<?php
              $truncate = $conn->prepare("DELETE FROM persist_data WHERE user_id = :user_id");
              $truncate->bindParam(":user_id", $user_id);
              $truncate->execute();

              redirect("home.php");
            }
          }
        } catch (PDOException $e) {
          errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
          backToPage();
        }
      }
    } else {
      $_SESSION['csrf'] = "csrf";
      if (insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br)) {
        echo "Temporary data inserted successfully!";
      }
    }
  } catch (PDOException $e) {
    $_SESSION['error'] = $e->getMessage();
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    backToPage();
  }
}

$municipality = isset($_SESSION['municipality']) ? $_SESSION['municipality'] : 'Select province first';
$mnc_code = isset($_SESSION['mnc_code']) ? $_SESSION['mnc_code'] : '';
$brgy = isset($_SESSION['brgy']) ? $_SESSION['brgy'] : 'Select municipality first';
$brgy_code = isset($_SESSION['brgy_code']) ? $_SESSION['brgy_code'] : '';

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Proposal</title>

  <!-- Icon -->
  <link rel="icon" href="./icons/logo.jpg" />

  <!-- User CSS -->
  <link rel="stylesheet" href="lib/css/user.css" />

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="lib/css/bootstrap.min.css" />

  <!-- Alerts -->
  <link rel="stylesheet" href="lib/sweetalert/dist/sweetalert2.min.css" />

  <!-- BOOTSTRAP ICONS -->
  <link href="lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background: #e4e9f7;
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

    /* Fade-out animation */
    @keyframes fadeOut {
      from {
        opacity: 1;
      }

      to {
        opacity: 0;
      }
    }

    .fadeOut {
      animation: fadeOut 0.5s forwards;
    }
  </style>
</head>

<body>
  <?php

  $warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
  $warehouseLists->execute();
  $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

  $placeholders = implode(',', array_fill(0, count($warehouses), '?'));

  // REJECTED BRANCH
  $rejectedBranchQuery = "SELECT branch, branch_status, province, municipality, brgy, street, building FROM form WHERE status = 'Rejected' AND (branch_status = 'New Branch' OR branch_status = 'Transfer') AND branch NOT IN ($placeholders)";
  $rejectedBranch = $conn->prepare($rejectedBranchQuery);
  $rejectedBranch->execute($warehouses);

  $fetchRejectedBranch = $rejectedBranch->fetchAll(PDO::FETCH_OBJ);

  if ($fetchRejectedBranch) {
    $rejectedBranchArray = [];
    foreach ($fetchRejectedBranch as $row) {
      $rejectedBranchArray[] = ['province' => $row->province, 'municipality' => $row->municipality, 'brgy' => $row->brgy, 'street' => $row->street, 'building' => $row->building, 'branch_status' => $row->branch_status, 'branch' => $row->branch];
    }
  } else {
    $rejectedBranchArray = 0;
  }

  $rejectedBranchValidation = '';

  if ($rejectedBranchArray !== 0) {
    $rejectedBranchData = $rejectedBranchArray;
    $rejectedBranchValidation = 'rejected';
  } else {
    $rejectedBranchData = 0;
    $rejectedBranchValidation = '';
  }

  // WAREHOUSE REJECTED
  $rejectedWarehouseQuery = "SELECT branch_status, branch, province, municipality, brgy, street, building FROM form WHERE status = 'Rejected' AND (branch_status = 'Warehouse' OR branch_status = 'Transfer' AND branch IN ($placeholders))";
  $rejectedWarehouse = $conn->prepare($rejectedWarehouseQuery);
  $rejectedWarehouse->execute($warehouses);

  $fetchRejectedWarehouse = $rejectedWarehouse->fetchAll(PDO::FETCH_OBJ);

  if ($fetchRejectedWarehouse) {
    $rejectedWarehouseArray = [];
    foreach ($fetchRejectedWarehouse as $row) {
      $rejectedWarehouseArray[] = ['province' => $row->province, 'municipality' => $row->municipality, 'brgy' => $row->brgy, 'street' => $row->street, 'building' => $row->building, 'branch_status' => $row->branch_status, 'branch' => $row->branch];
    }
  } else {
    $rejectedWarehouseArray = [];
  }

  $rejectedWarehouseValidation = '';

  if ($rejectedWarehouseArray !== 0) {
    $rejectedWarehouseData = $rejectedWarehouseArray;
    $rejectedWarehouseValidation = 'rejected';
  } else {
    $rejectedWarehouseData = 0;
    $rejectedWarehouseValidation = '';
  }

  // FOR APPROVED BRANCH OR TRANSFER BRANCH
  $approvedBranchQuery = "SELECT branch, branch_status, province, municipality, brgy FROM form WHERE status = 'Approved' AND (branch_status = 'New Branch' OR branch_status = 'Transfer') AND branch NOT IN ($placeholders) AND mapView != ''";
  $approvedBranch = $conn->prepare($approvedBranchQuery);
  $approvedBranch->execute($warehouses);

  $fetchApprovedBranch = $approvedBranch->fetchAll(PDO::FETCH_OBJ);

  if ($fetchApprovedBranch) {
    $approvedBranchArray = [];
    foreach ($fetchApprovedBranch as $row) {
      $approvedBranchArray[] = ['province' => $row->province, 'municipality' => $row->municipality, 'brgy' => $row->brgy, 'branch_status' => $row->branch_status, 'branch' => $row->branch];
    }
  } else {
    $approvedBranchArray = [];
  }

  $approvedBranchValidation = '';

  if ($approvedBranchArray !== 0) {
    $approvedBranchData = $approvedBranchArray;
    $approvedBranchValidation = 'approved';
  } else {
    $approvedBranchData = 0;
    $approvedBranchValidation = '';
  }

  $approvedWarehouseQuery = "SELECT branch, branch_status, province, municipality, brgy FROM form WHERE status = 'Approved' AND (branch_status = 'Warehouse' OR branch_status = 'Transfer') AND branch IN ($placeholders) AND mapView != ''";
  $approvedWarehouse = $conn->prepare($approvedWarehouseQuery);
  $approvedWarehouse->execute($warehouses);

  $fetchApprovedWarehouse = $approvedWarehouse->fetchAll(PDO::FETCH_OBJ);

  if ($fetchApprovedWarehouse) {
    $approvedWarehouseArray = [];
    foreach ($fetchApprovedWarehouse as $row) {
      $approvedWarehouseArray[] = ['province' => $row->province, 'municipality' => $row->municipality, 'brgy' => $row->brgy, 'branch_status' => $row->branch_status, 'branch' => $row->branch];
    }
  } else {
    $approvedWarehouseArray = [];
  }

  $approvedWarehouseValidation = '';

  if ($approvedWarehouseArray !== 0) {
    $approvedWarehouseData = $approvedWarehouseArray;
    $approvedWarehouseValidation = 'approved';
  } else {
    $approvedWarehouseData = 0;
    $approvedWarehouseValidation = '';
  }
  ?>

  <div class="d-block mx-auto py-0 py-md-5">
    <div class="d-flex">
      <a href="home.php" onclick="localStorage.clear();" class="ms-3 ms-md-5 mt-3 mt-md-0">
        <button class="btn bg-light rounded-5 px-3 fw-bold shadow-sm" style="padding: 12px;" data-bs-toggle="popover" title="Return">
          <i class="bi bi-arrow-left text-dark"></i>
        </button>
      </a>
      <?php

      try {
        // NOT A VALID QUERY
        $fetchBranch = $conn->prepare("SELECT ISNULL(U_Name,'')[BranchName], ISNULL(U_Region,'')[Region]
        FROM VIAC_PROD_NEW.dbo.OWHS WHERE LEFT(WhsCode,4) NOT IN ('8888','9999') 
        AND U_Region = :U_Region GROUP BY ISNULL(U_Name,''), ISNULL(U_Region,'')");
        $fetchBranch->bindParam(":U_Region", $region);
        $fetchBranch->execute();
      } catch (PDOException $e) {
        // Render the error
        echo '<div class="container text-start text-md-center mt-5 mt-md-0">
        <h1>Server Under Maintenance</h1>
        <p>Please come back later. Thank You!</p>
      </div>';
        exit();
      }
      ?>
    </div>
    <h1 class="fw-bold text-center mt-3 mt-md-0">
      Branch Information Sheet
    </h1>
    <form action="" id="form" class="d-block mx-auto container p-3 p-lg-5 " method="post" enctype="multipart/form-data">
      <div class="container p-4 border border-1 rounded shadow-sm" style="background-color: rgb(241 245 249);">
        <div class="px-md-5 pt-3 pt-md-5">
          <div class="d-flex mx-auto justify-content-between align-items-center">
            <h2 class="fw-bold">Branch Information</h2>
            <h5 class="fw-semibold text-end clearfix float-end"><span class="d-none d-md-block"><?php echo date("F j, Y") ?></span><span class="d-block d-md-none fs-6"><?php echo date("m-j-y") ?></span></h5>
          </div>
          <div><strong>Note:</strong><span> Kindly complete the required checkboxes marked with asterisk (*)</span></div>
        </div>
        <?php

        $selectBranch = $conn->prepare("SELECT branch, branch_status FROM persist_data WHERE user_id = :user_id");
        $selectBranch->bindParam(":user_id", $user_id, PDO::PARAM_INT);
        $selectBranch->execute();

        $fetchSelectedBranch = $selectBranch->fetchAll(PDO::FETCH_OBJ);

        if ($fetchSelectedBranch) {
          foreach ($fetchSelectedBranch as $row) {
            $branch = $row->branch;
            $branch_status = $row->branch_status;

            $_SESSION['branch'] = $branch;
            $_SESSION['branch_status'] = $branch_status;
          }
        }
        if (isset($_SESSION['inserted'])) {
          redirect("home.php");
        } elseif (isset($_SESSION['offline'])) {
          echo '<div class="alert alert-danger fade show text-center alert-dismissible fw-bold mx-0 mx-md-5 my-3">
                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      <span>You are currently offline. Please check your internet connection.</span>
                    </div>';
        } elseif (isset($_SESSION['csrf'])) {
          redirect("config.php?logout=true");
        } else {
          if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger fade show text-center alert-dismissible fw-bold mx-0 mx-md-5 my-3">
                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      <span>' . $_SESSION['error'] . '</span>
                    </div>';
          }
        }
        ?>
        <!-- BRANCH AND REGION -->
        <div class="d-block d-md-flex justify-content-center align-items-start py-4">
          <input type="hidden" name="manager" value="<?php echo $userName ?>" required>
          <input type="hidden" name="user_id" value="<?php echo $user_id ?>" required>
          <input type="hidden" name="key" value="<?php echo $key ?>" required>
          <input type="hidden" name="token" value="<?php echo $token ?>" required>
          <div class="d-block col-12 col-md-5 mx-auto">
            <div class="col">
              <div id="branchFieldContainer">
                <br />
              </div>
              </label>
              <?php
              if (isset($_SESSION['exists'])) {
                $alertTitle = "Branch name already exist!";
                $alertText = "Please try other names.";
                echo '<span class="text-danger invalidBranch fw-bold float-end">Already exists</span>';
              }
              ?>
            </div>
            <div class="d-flex col my-3 gap-3 gap-md-5 align-items-end mt-3 justify-content-between">
              <div class="d-block pt-2">
                <?php
                echo '<div class="d-flex form-check">
                  <input type="radio" checked class="form-check-input no-uppercase" name="branch_status" value="New Branch" id="new_branch" />
                  <label for="new_branch" class="fw-semibold form-check-label ms-1"> New Branch</label>
                </div>
                <div class="d-flex form-check">
                  <input type="radio" class="form-check-input no-uppercase" name="branch_status" value="Transfer" id="transfer" />
                  <label for="transfer" class="fw-semibold form-check-label ms-1"> Transfer</label>
                </div>
                <div class="d-flex form-check">
                  <input type="radio" class="form-check-input no-uppercase" name="branch_status" value="Warehouse" id="warehouseCheckbox" />
                  <label for="warehouseCheckbox" class="fw-semibold form-check-label ms-1"> Warehouse</label>
                </div>';
                ?>
              </div>
            </div>
          </div>
          <div class="d-block col-12 col-md-5 mx-auto">
            <div>
              <label for="area" class="fw-bold">Area/Region</label>
              <br />
              <input type="text" name="area" id="area" required class="form-control mt-1" value="<?php echo $region ?>" readonly />
            </div>
            <div class="d-block d-lg-flex col my-3 gap-3 gap-md-5 align-items-start mt-3 justify-content-between">
              <div class="d-block pt-2">
                <div class="d-block form-check">
                  <input type="radio" checked class="form-check-input no-uppercase" name="ownership" value="Company Owned" id="owned" />
                  <label for="owned" class="fw-semibold form-check-label">Company Owned</label>
                </div>
                <div class="d-flex form-check">
                  <input type="radio" class="form-check-input no-uppercase" name="ownership" value="Rental" id="rental" />
                  <label for="rental" class="fw-semibold form-check-label ms-2">Rental</label>
                </div>
              </div>
              <div class="mt-3 mt-md-0">
                <span class="fw-bold">Target Date <span class="text-danger">*</span> </span>
                <div class="input-group mt-1">
                  <select name="mnth" id="mnth" class="form-select dates w-auto" <?php if (isset($_SESSION['month']) || isset($_SESSION['shortMonth'])) echo 'style="border: 1px solid #dc3545; outline: 1px solid #dc3545"' ?>>
                    <?php
                    $months = [
                      'January',
                      'February',
                      'March',
                      'April',
                      'May',
                      'June',
                      'July',
                      'August',
                      'September',
                      'October',
                      'November',
                      'December'
                    ];

                    $target = $conn->prepare("SELECT target_month, region FROM target_date WHERE region = :region AND removed = 0 ORDER BY id");
                    $target->bindParam(":region", $region);
                    $target->execute();

                    $fetchTarget = $target->fetchAll(PDO::FETCH_OBJ);

                    if (count($fetchTarget) > 0) {

                      $firstRow = $fetchTarget[0];

                      $target_month = $firstRow->target_month;

                      $monthName = date("F");

                      $monthNumbers = [
                        'January' => 1,
                        'February' => 2,
                        'March' => 3,
                        'April' => 4,
                        'May' => 5,
                        'June' => 6,
                        'July' => 7,
                        'August' => 8,
                        'September' => 9,
                        'October' => 10,
                        'November' => 11,
                        'December' => 12,
                      ];

                      // Get the numeric value of the starting month
                      $currentMonthNum = $monthNumbers[$monthName];
                      // Get the numeric value of the target month
                      $targetMonthNum = $monthNumbers[$target_month];

                      $monthsToAdd = $targetMonthNum - $currentMonthNum;
                      if ($monthsToAdd <= 0) {
                        $monthsToAdd += 12;
                      }

                      $date = DateTime::createFromFormat('F', $monthName);
                      $date->modify("+$monthsToAdd months");

                      $newMonthName = $date->format("F");

                      foreach ($months as $month) {
                        if ($target_month == $month) {
                          echo '<option value="' . $target_month . '" selected>' . $target_month . '</option>';
                        } else {
                          echo '<option value="' . $month . '">' . $month . '</option>';
                        }
                      }
                    } else {
                      foreach ($months as $month) {
                        $default = date("F");
                        if ($month == $default) {
                          echo '<option value="' . $default . '" selected>' . $default . '</option>';
                        } else {
                          echo '<option value="' . $month . '">' . $month . '</option>';
                        }
                      }
                    }
                    ?>
                  </select>
                  <select name="yr" id="yr" class="form-select dates w-auto" <?php if (isset($_SESSION['year']) || isset($_SESSION['shortMonth'])) echo 'style="border: 1px solid #dc3545; outline: 1px solid #dc3545"' ?>>
                    <?php

                    $selectTargetYear = $conn->prepare("SELECT target_year FROM target_date WHERE region = :region AND removed = 0");
                    $selectTargetYear->bindParam(":region", $region);
                    $selectTargetYear->execute();

                    $fetchTargetYear = $selectTargetYear->fetchAll(PDO::FETCH_OBJ);

                    if ($fetchTargetYear) {
                      foreach ($fetchTargetYear as $target_year) {
                        $startYear = $target_year->target_year;
                      }
                    } else {
                      $startYear = date("Y");
                    }
                    $endYear = 2050;
                    $years = array();
                    $yearLists = array();

                    for ($year = $startYear; $year <= $endYear; $year++) {
                      $yearLists[] = $year;
                    }

                    foreach ($yearLists as $yr) {
                      if ($yr == $startYear) {
                        echo '<option>' . $startYear . '</option>';
                      } else {
                        echo '<option value=' . $yr . '>' . $yr . '</option>';
                      }
                    }
                    ?>
                  </select>
                </div>
                <?php

                if (isset($_SESSION['month']) || isset($_SESSION['year'])) {
                  $alertTitle = "Invalid Date";
                  $alertText = "Please enter a valid date.";
                  echo '<strong class="text-danger invalidDate">Invalid date *</strong>';
                }
                if (isset($_SESSION['shortMonth'])) {
                  $alertTitle = "Invalid Date";
                  $alertText = "Date does not met the required input.";
                  echo '<strong class="text-danger invalidDate">Invalid date input *</strong>';
                }
                ?>
              </div>
            </div>
          </div>
        </div>
        <!-- MANAGERS -->
        <div class="d-block d-md-flex justify-content-evenly align-items-end gap-5 pb-md-4 mx-auto">
          <div class="d-block col-12 col-md-3">
            <div class="mb-2">
              <h3 class="fw-bold">Managers: </h3>
              <label for="rm" class="fw-bold mb-1">Regional Manager </label>
              <br />
              <input type="text" name="rm" id="rm" class="form-control" placeholder="Enter name" value="<?php echo $userName ?>" readonly />
            </div>
            <div>
              <label for="rm_contact" class="fw-bold mb-1">Contact Number <span class="text-danger">*</span> </label>
              <br />
              <input type="tel" name="rm_contact" id="rm_contact" maxlength="11" minlength="11" required class="form-control" placeholder="Ex. 09XX-XXX-XXXX" oninput="autoFormatPhone(this)" />
            </div>
          </div>
          <!-- Branch manager -->
          <div class="d-block col-12 col-md-3 mt-3 mt-md-0">
            <div class="mb-2">
              <label for="bm" class="fw-bold mb-1" id="bm_label">Branch Manager <span class="text-danger">*</span></label>
              <br />
              <input type="text" name="bm" id="bm" class="form-control manager" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" placeholder="Enter name" maxlength="25" required oninput="checkManagers()" />
            </div>
            <div>
              <label for="bm_contact" class="fw-bold mb-1" id="bm_contact_label">Contact Number <span class="text-danger">*</span></label>
              <br />
              <input type="tel" name="bm_contact" id="bm_contact" maxlength="11" minlength="11" class="form-control" placeholder="Ex. 09XX-XXX-XXXX" required oninput="autoFormatPhone(this)" />
            </div>
          </div>
          <!-- CNC Manager -->
          <div class="d-block col-12 col-md-3 mt-3 mt-md-0">
            <div class="mb-2">
              <label for="cncm" class="fw-bold mb-1" id="cncm_label">CNC Manager <span class="text-danger">*</span></label>
              <br />
              <input type="text" name="cncm" id="cncm" class="form-control manager" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" placeholder="Enter name" maxlength="25" required oninput="checkManagers()" />
            </div>
            <div>
              <label for="cncm_contact" class="fw-bold mb-1" id="cncm_contact_label">Contact Number <span class="text-danger">*</span></label>
              <br />
              <input type="tel" name="cncm_contact" id="cncm_contact" maxlength="11" minlength="11" class="form-control" placeholder="Ex. 09XX-XXX-XXXX" required oninput="autoFormatPhone(this)" />
            </div>
          </div>
        </div>
        <!-- COMPANY AND BANKS -->
        <div class="d-block d-md-flex justify-content-between align-items-start px-md-5 py-4 gap-3 mx-auto">
          <div class="d-block col">
            <div>
              <h3 class="fw-bold">Company: </h3>
            </div>
            <div class="d-block">
              <div class="col">
                <?php
                $addedCompany = $conn->prepare("SELECT companyName FROM company WHERE removed = 0");
                $addedCompany->execute();

                $companies = $addedCompany->fetchAll(PDO::FETCH_OBJ);

                if ($companies) {
                  foreach ($companies as $comp) {
                    $company = $comp->companyName;

                    echo
                    '<div>
                          <input type="radio" name="company" class="form-check-input no-uppercase" value="' . $company . '" id="' . $company . '"/>
                          <label for="' . $company . '" class="fw-semibold">' . $company . '</label>
                        </div>';
                  }
                }
                ?>
              </div>
              <div class="col mt-4">
                <h5 class="fw-bold text-uppercase">Property name (if owned):</h5>
                <?php

                $property = $conn->prepare("SELECT name FROM property WHERE removed = 0");
                $property->execute();

                $properties = $property->fetchAll(PDO::FETCH_OBJ);

                if ($properties) {
                  foreach ($properties as $prprty) {
                    $prop = $prprty->name;

                    echo '<div class="d-flex align-items-start">
                  <input type="radio" name="prprty" class="form-check-input no-uppercase" value="' . $prop . '" id="' . $prop . '" />
                  <label for="' . $prop . '" class="fw-semibold ms-1">' . $prop . '</label>
                </div>';
                  }
                }
                ?>
              </div>
            </div>
          </div>
          <!-- PAYMENT CENTERS -->
          <div class="d-block mt-3 mt-md-0 col">
            <div class="d-flex justify-content-between align-items-baseline gap-3">
              <h3 class="fw-bold">Nearest Bank:</h3>
              <p class="text-end">Distance (Km):</p>
            </div>
            <div class="d-block">

              <?php
              $addedBank = $conn->prepare("SELECT id, bankName FROM bank WHERE removed = 0");
              $addedBank->execute();

              $banks = $addedBank->fetchAll(PDO::FETCH_OBJ);

              if ($banks) {
                foreach ($banks as $added_bank) {
                  $bankOption = $added_bank->bankName;
                  $bank_id = $added_bank->id;
                  $input_id = "input_" . $bank_id;
              ?>
                  <div class="d-flex align-items-start" id="distContainer">
                    <input type="checkbox" name="bank[]" class="form-check-input" id="<?php echo $bank_id ?>" value="<?php echo $bankOption ?>" onchange="toggleInputField('<?php echo $bank_id ?>')">
                    <label for="<?php echo $bank_id ?>" class="fw-semibold ms-1"><?php echo $bankOption ?></label>
                    <input type="number" class="form-control w-25 ms-auto my-1 invisible distance-input" style="height: 20px" name="distance[]" id="<?php echo $input_id ?>" max="10" min="1" maxlength="3" />
                  </div>
              <?php
                }
              }
              ?>
              <div class="text-end invisible" id="errorDistance">
                <strong class="text-danger">Invalid distance (Must be 1 - 10 km)</strong>
              </div>
              <script>
                // Function to toggle the input field visibility and persistence
                function toggleInputField(id) {
                  var checkbox = document.getElementById(id);
                  var input = document.getElementById("input_" + id);

                  // Check if the checkbox is checked
                  if (checkbox.checked) {
                    input.classList.remove("invisible");
                    input.required = true;
                    input.value = localStorage.getItem(id + '_value') || 1;
                  } else {
                    input.classList.add("invisible");
                    input.removeAttribute("required");
                    input.value = ""; // Clear the value
                    localStorage.removeItem(id + '_value'); // Remove the stored value
                  }

                  // Display error when distance exceeds limits
                  input.addEventListener("input", function() {
                    let errorDist = document.getElementById("errorDistance");

                    // Validate input value
                    if (input.value > 10 || input.value < 1) {
                      errorDist.classList.remove("invisible");
                      input.value = input.value.slice(0, 2);
                      input.value = "";
                    } else {
                      errorDist.classList.add("invisible");
                    }

                    localStorage.setItem(id + '_value', input.value);
                  });
                }

                // Restore input state on page load (when navigating back)
                window.addEventListener("pageshow", function() {
                  // Select all elements with the class 'distance-input'
                  const distanceInputs = document.querySelectorAll(".distance-input");

                  distanceInputs.forEach(function(distanceInput) {
                    const id = distanceInput.id.replace('input_', ''); // Extract the id from the input field
                    const checkbox = document.getElementById(id);
                    const input = document.getElementById("input_" + id);

                    // Check if the checkbox was previously checked and restore state
                    if (checkbox.checked) {
                      input.classList.remove("invisible");
                      input.required = true;
                      input.value = localStorage.getItem(id + '_value') || 1; // Use saved value or default to 1
                    }

                    input.addEventListener("input", function() {
                      let errorDist = document.getElementById("errorDistance");

                      if (input.value > 10 || input.value < 1) {
                        errorDist.classList.remove("invisible")
                        input.value = input.value.slice(0, 2)
                        input.value = ""
                      } else {
                        errorDist.classList.add("invisible")
                      }
                    })

                    // If there's a saved value, ensure the input remains visible
                    if (localStorage.getItem(id + '_value')) {
                      input.classList.remove("invisible");
                    }
                  });
                });
              </script>
            </div>
          </div>
          <!-- TELECOM -->
          <div class="d-block mt-md-0 col-md-3">
            <div class="d-block ms-md-5">
              <div>
                <h3 class="fw-bold">Telco:</h3>
              </div>
              <div class="d-block">
                <?php
                $telecom = $conn->prepare("SELECT telco FROM telco WHERE removed = 0");
                $telecom->execute();

                $telco = $telecom->fetchAll(PDO::FETCH_OBJ);

                if ($telco) {
                  foreach ($telco as $telcom) {
                    $telcom = $telcom->telco;
                    echo
                    '<div>
                          <input type="checkbox" name="telco[]" class="form-check-input" id="' . $telcom . '" value="' . $telcom . '">
                          <label for="' . $telcom . '" class="fw-semibold">' . $telcom . '</label>
                        </div>';
                  }
                }
                ?>
              </div>
            </div>
          </div>
        </div>
        <!-- POPULATION, LIVELIHOOD, COMPETITORS -->
        <div class="d-block d-md-flex justify-content-between align-items-start px-md-5 gap-3 mx-auto">
          <div class="d-block">
            <label for="population" class="fw-bold" id="population_label">Population <span class="text-danger">*</span></label>
            <input type="text" class="form-control mt-1" name="population" id="population" placeholder="Enter population" maxlength="7" required>
          </div>
          <div class="d-block mt-3 mt-md-0">
            <div class="d-block">
              <label for="livelihood" class="fw-bold" id="livelihood_label">Livelihood <span class="text-danger">*</span></label>
              <input type="text" class="form-control mt-1 manager" name="livelihood" id="livelihood" placeholder="Enter livelihood" maxlength="100" data-allow-comma="true" required oninput="checkManagers()">
            </div>
          </div>
          <div class="d-block mt-3 mt-md-0">
            <!-- COMPETITORS -->
            <div class="d-block mt-md-0">
              <div class="d-block col">
                <div>
                  <h3 class="fw-bold">Competitors:</h3>
                </div>
                <div class="d-block">
                  <?php
                  $firms = $conn->prepare("SELECT competitor FROM competitors WHERE removed = 0");
                  $firms->execute();

                  $firm = $firms->fetchAll(PDO::FETCH_OBJ);

                  if ($firm) {
                    foreach ($firm as $competitor) {
                      $competitor = $competitor->competitor;
                      echo
                      '<div>
                          <input type="checkbox" name="firms[]" class="form-check-input" id="' . $competitor . '" value="' . $competitor . '">
                          <label for="' . $competitor . '" class="fw-semibold">' . $competitor . '</label>
                        </div>';
                    }
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- ADDRESS -->
        <div class="d-block pb-3 px-md-5 mx-auto mt-3 mt-md-0">
          <div>
            <h3 class="fw-bold">Address:</h3>
          </div>
          <div class="fw-bold text-danger d-none" id="rejected">This address was previously proposed, but it may have been rejected.</div>
          <div class="fw-bold text-danger d-none" id="approved">This address is already in use, please try a different location.</div>
          <div class="pb-md-4">
            <div class="d-block d-md-flex justify-content-evenly gap-md-3 gap-lg-5">
              <div class="col form-group mb-3 mb-md-1">
                <label for="province" id="province_label" class="fw-bold form-label address-label">Province <span class="text-danger">*</span></label>
                <select name="prov_code" id="province" class="form-control address" required>
                  <option value="">Select Province</option>
                  <?php
                  $provinceTable = $server->prepare("SELECT DISTINCT Name, Code FROM PHR1 ORDER BY Name");
                  $provinceTable->execute();
                  $fetchProvinces = $provinceTable->fetchAll(PDO::FETCH_OBJ);
                  foreach ($fetchProvinces as $prn) {
                    echo '<option value="' . $prn->Code . '">' . $prn->Name . '</option>';
                  }
                  ?>
                </select>
              </div>
              <div class="col form-group mb-3 mb-md-1" id="container">
                <label for="municipality" id="municipality_label" class="fw-bold form-label address-label">Municipality <span class="text-danger">*</span></label>
                <select name="mncplty_code" id="municipality" class="form-control address" required>
                  <?php

                  $fetchMnc = $conn->prepare("SELECT prov_code FROM persist_data WHERE user_id = :user_id");
                  $fetchMnc->bindParam(":user_id", $user_id);
                  $fetchMnc->execute();

                  $fetchMncRow = $fetchMnc->fetchAll(PDO::FETCH_OBJ);

                  if ($fetchMncRow) {
                    $MncSelection = $server->prepare("SELECT Code, Name FROM PHR2 WHERE PRVCode = :PRVCode ORDER BY Name");
                    $MncSelection->bindParam(":PRVCode", $fetchMncRow[0]->prov_code);
                    $MncSelection->execute();

                    $fetchMunicipality = $MncSelection->fetchAll(PDO::FETCH_OBJ);

                    if ($fetchMunicipality) {
                      foreach ($fetchMunicipality as $m) {
                        $code_mnc = $m->Code;
                        $code_name = $m->Name;

                        echo '<option value="' . $code_mnc . '">' . $code_name . '</option>';
                      }
                    }
                  } else {
                    echo '<option value="">Select Province first</option>';
                  }
                  ?>
                </select>
              </div>
              <div class="col form-group mb-3 mb-md-1">
                <label for="zip" class="fw-bold form-label">Zip Code <span class="text-danger">*</span></label>
                <input type="tel" name="zip" id="zip" class="form-control" pattern="\d+" maxlength="4" placeholder="XXXX" required />
              </div>
            </div>
            <div class="d-block d-md-flex justify-content-evenly gap-md-3 gap-lg-5 mt-0 mt-md-3">
              <div class="col form-group mb-3 mb-md-1">
                <label for="brgy" id="brgy_label" class="fw-bold form-label address-label">Barangay <span class="text-danger">*</span></label>
                <select name="brgy_code" id="brgy" class="form-control address" required>

                  <?php

                  $fetchBrgy = $conn->prepare("SELECT mnc_code FROM persist_data WHERE user_id = :user_id");
                  $fetchBrgy->bindParam(":user_id", $user_id);
                  $fetchBrgy->execute();

                  $fetchBrgyRow = $fetchBrgy->fetchAll(PDO::FETCH_OBJ);

                  if ($fetchBrgyRow) {

                    $BrgySelection = $server->prepare("SELECT Code, Name FROM PHR3 WHERE TCCode = :TCCode ORDER BY Name");
                    $BrgySelection->bindParam(":TCCode", $fetchBrgyRow[0]->mnc_code);
                    $BrgySelection->execute();

                    $fetchBarangay = $BrgySelection->fetchAll(PDO::FETCH_OBJ);

                    if ($fetchBarangay) {
                      foreach ($fetchBarangay as $b) {
                        $code_brgy = $b->Code;
                        $brgy_name = $b->Name;

                        echo '<option value="' . $code_brgy . '">' . $brgy_name . '</option>';
                      }
                    }
                  } else {
                    echo '<option value="">Select Municipality first</option>';
                  }
                  ?>
                </select>
              </div>
              <div class="col form-group mb-3 mb-md-1">
                <label for="st" id="st_label" class="fw-bold form-label address-label">Street <span class="text-danger">*</span></label>
                <input type="text" name="st" id="st" class="form-control address" required placeholder="Ex. San Enrique St." maxlength="40" minlength="5" oninput="convertToUpper(this)" />
              </div>
              <div class="col form-group">
                <label for="bldg" id="bldg_label" class="fw-bold form-label address-label">Building <span class="text-danger">*</span></label>
                <input type="text" name="bldg" id="bldg" class="form-control address" required placeholder="Ex. XYZ Bldg." maxlength="40" minlength="5" oninput="convertToUpper(this)" />
              </div>
            </div>
          </div>
        </div>
        <!-- AREA -->
        <div class="px-md-5 d-block pb-4 mx-auto">
          <div>
            <?php

            $desiredArea = $conn->prepare("SELECT lot, frontage, region FROM area WHERE region = :region");
            $desiredArea->bindParam(":region", $region);
            $desiredArea->execute();

            $fetchDesiredArea = $desiredArea->fetchAll(PDO::FETCH_OBJ);

            if (count($fetchDesiredArea) > 0) {

              foreach ($fetchDesiredArea as $sqm) {
                $target_lot = $sqm->lot;
                $target_frontage = $sqm->frontage;
                $target_region = $sqm->region;

                if (isset($_SESSION['lot'])) {
                  $alertTitle = "Invalid Lot area";
                  $alertText = "Please refer to the required area.";
                  if ($target_region == $region) {
                    echo '<strong class="text-danger lotError">Lot area should NOT be less than ' . $target_lot . ' sqm.</strong>';
                  } else {
                    echo '<strong class="text-danger lotError">Lot area should NOT be less than 500 sqm.</strong>';
                  }
                }
                if (isset($_SESSION['frontage'])) {
                  $alertTitle = "Invalid Frontage area";
                  $alertText = "Please refer to the required area.";
                  if ($target_region == $region) {
                    echo '<strong class="text-danger frontageError">Frontage area should NOT be less than ' . $target_frontage . ' sqm.</strong>';
                  } else {
                    echo '<strong class="text-danger frontageError">Frontage area should NOT be less than 20 sqm.</strong>';
                  }
                }
              }
            } else {
              if (isset($_SESSION['lot']) == "lot") {
                $alertTitle = "Invalid Lot area";
                $alertText = "Please refer to the required area.";
                echo '<strong class="text-danger lotError">Lot area should NOT be less than 500 sqm.</strong>';
              }
              if (isset($_SESSION['frontage']) == "frontage") {
                $alertTitle = "Invalid Frontage area";
                $alertText = "Please refer to the required area.";
                echo '<strong class="text-danger frontageError">Frontage area should NOT be less than 20 sqm.</strong>';
              }
            }
            ?>
            <div class="d-flex justify-content-between align-items-center gap-3 col-12 col-md-5">
              <div class="col form-group">
                <label for="lot" class="fw-bold form-label">Lot area in sqm. <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="lot" id="lot" <?php if (isset($_SESSION['lot'])) echo 'style="border: 1px solid #dc3545; outline: 1px solid #dc3545"' ?> oninput="limitLength(this, 5)" min="0" value="<?php echo isset($target_lot) ? $target_lot : 500 ?>" required>
              </div>
              <div class="col form-group">
                <label for="frontage" class="fw-bold form-label">Frontage in sqm. <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="frontage" id="frontage" <?php if (isset($_SESSION['frontage'])) echo 'style="border: 1px solid #dc3545; outline: 1px solid #dc3545"' ?> oninput="limitLength(this, 4)" min="0" value="<?php echo isset($target_frontage) ? $target_frontage : 20 ?>" required>
              </div>
            </div>
            <script>
              function limitLength(input, maxLength) {

                let value = input.value;

                // Restrict the first character to be not zero
                if (value.length > 0 && value[0] === '0') {
                  value = value.slice(1);
                }

                // Limit the length of the input to the maxLength
                if (value.length > maxLength) {
                  value = value.slice(0, maxLength);
                }

                // Update the input value
                input.value = value;
              }
            </script>
          </div>
        </div>
        <!-- IMAGES AND REMARKS -->
        <div class="d-block pb-4 pt-2 mx-auto px-md-5" id="imagesContainer">
          <strong>Please attach picture of branch (specify landmark if any):
          </strong>
          <?php if (isset($_SESSION['invalid'])):
            $alertTitle = "Invalid File format.";
            $alertText = "Input accepts only .png, .jpg, and .jpeg format.";
          ?>
            <div class="fw-bold text-danger mt-2 invalidFileType invalidImage">Invalid file. Please upload an image with the following format (.png, .jpg, .jpeg) *</div>
          <?php endif;
          if (isset($_SESSION['exceed'])):
            $alertTitle = "Invalid file size.";
            $alertText = "Please upload an image less than 5 MB.";
          ?>
            <div class="fw-bold text-danger mt-2 invalidFileSize invalidImage">File size exceeded. Please upload an image not greater than 5MB. *</div>
          <?php endif;
          if (isset($_SESSION['quantity'])):
            $alertTitle = "Invalid quantity.";
            $alertText = "Quantity exceeded for landmark. Maximum of 3 images only.";
          ?>
            <div class="fw-bold text-danger mt-2 invalidFileQuantity invalidImage">Maximum number of items for landmark has been reached. Please upload maximum of 3 items only. *</div>
          <?php endif; ?>
          <div class="mt-3 d-block d-md-flex flex-wrap gap-3">
            <div class="mt-3 mt-md-0">
              <label for="map" class="fw-bold form-label file-label">Google Map Location <span class="text-danger">*</span></label>
              <input type="file" accept="image/*" name="map" id="map" class="file-input no-uppercase form-control pe-4" required />
              <div id="mapError" class="error-message text-danger" style="display:none;">Invalid file type. Only jpg, jpeg, or png allowed.</div>
              <div id="mapSizeError" class="error-message text-danger" style="display:none;">File size should be less than 5MB.</div>
            </div>
            <div class="mt-3 mt-md-0">
              <label for="front" class="fw-bold form-label file-label">Front View <span class="text-danger">*</span></label>
              <input type="file" accept="image/*" name="front" id="front" class="file-input no-uppercase form-control pe-4" required />
              <div id="frontError" class="error-message text-danger" style="display:none;">Invalid file type. Only jpg, jpeg, or png allowed.</div>
              <div id="frontSizeError" class="error-message text-danger" style="display:none;">File size should be less than 5MB.</div>
            </div>
            <div class="mt-3 mt-md-0">
              <label for="right" class="fw-bold form-label file-label">Right View <span class="text-danger">*</span></label>
              <input type="file" accept="image/*" name="right" id="right" class="file-input no-uppercase form-control pe-4" required />
              <div id="rightError" class="error-message text-danger" style="display:none;">Invalid file type. Only jpg, jpeg, or png allowed.</div>
              <div id="rightSizeError" class="error-message text-danger" style="display:none;">File size should be less than 5MB.</div>
            </div>
            <div class="mt-3 mt-md-0">
              <label for="rear" class="fw-bold form-label file-label">Rear View <span class="text-danger">*</span></label>
              <input type="file" accept="image/*" name="rear" id="rear" class="file-input no-uppercase form-control pe-4" required />
              <div id="rearError" class="error-message text-danger" style="display:none;">Invalid file type. Only jpg, jpeg, or png allowed.</div>
              <div id="rearSizeError" class="error-message text-danger" style="display:none;">File size should be less than 5MB.</div>
            </div>
            <div class="mt-3 mt-md-0">
              <label for="left" class="fw-bold form-label file-label">Left View <span class="text-danger">*</span></label>
              <input type="file" accept="image/*" name="left" id="left" class="file-input no-uppercase form-control pe-4" required />
              <div id="leftError" class="error-message text-danger" style="display:none;">Invalid file type. Only jpg, jpeg, or png allowed.</div>
              <div id="leftSizeError" class="error-message text-danger" style="display:none;">File size should be less than 5MB.</div>
            </div>
            <div class="mt-3 mt-md-0 file-label">
              <label for="landmark" class="fw-bold form-label">Landmark <span class="text-danger">*</span> (Maximum of 3 Images)</label>
              <input type="file" accept="image/*" name="landmark[]" id="landmark" multiple class="file-input no-uppercase form-control pe-4"
                <?php if (isset($_SESSION['quantity'])) echo 'style="border: 1px solid #dc3545; outline: 1px solid #dc3545"' ?>
                required />
              <div id="landmarkError" class="error-message text-danger" style="display:none;">Invalid file type. Only jpg, jpeg, or png allowed.</div>
              <div id="landmarkSizeError" class="error-message text-danger" style="display:none;">File size should be less than 5MB.</div>
            </div>
          </div>
          <div class="mt-3">
            <h3 class="fw-bold">Remarks:</h3>
          </div>
          <div class="form-floating">
            <textarea name="remarks" id="remarks" class="form-control" maxlength="150" placeholder="Type your remarks here..." style="height: 100px"></textarea>
            <label for="remarks" class="form-label">Type your remarks here...</label>
          </div>
          <button class="btn btn-primary mt-4 d-block mx-auto w-auto" id="submit" name="submit" type="submit">
            Submit
          </button>
        </div>
      </div>
    </form>
  </div>
  <?php include("layout/footer.php"); ?>
  <script>
    window.onload = function() {
      const submitBtn = document.getElementById("submit");
      submitBtn.disabled = false;

      // SCROLL TO THE TOP WHERE ERROR OCCUR
      const errorElement = document.querySelector(".invalidDate");
      const dateElement = document.querySelectorAll(".dates");
      const branchElement = document.getElementById("branch")
      const branchErrorElement = document.querySelector(".invalidBranch");
      const addressElement = document.querySelectorAll(".address");
      const addressErrorElement = document.querySelector(".errorAddress")
      const addresses = document.querySelectorAll(".address-label")
      const lotError = document.querySelectorAll(".lotError");
      const frontageError = document.querySelectorAll(".frontageError");
      const lotElement = document.getElementById("lot");
      const frontageElement = document.getElementById("frontage");
      const imagesElement = document.getElementById("imagesContainer")
      const errorImage = document.querySelectorAll(".invalidImage")
      const errorFileSize = document.querySelector(".invalidFileSize");
      const landmark = document.getElementById("landmark");
      const landmarkErrorQuantity = document.querySelector(".invalidFileQuantity");
      // const otherErrors = document.querySelectorAll(".existingFirm");
      // const isExistingFirm = <?php echo isset($_SESSION['existingFirm']) ? 'true' : 'false' ?>
      // DATE ERROR
      if (errorElement) {
        errorElement.scrollIntoView({
          behavior: "smooth",
          block: "center",
          inline: "center"
        });
        dateElement.forEach(function(element) {
          element.addEventListener("click", function() {
            dateElement.forEach(function(el) {
              el.style.border = '';
              el.style.outline = '';
              errorElement.classList.add("d-none");
            })
          })
        })
      }
      // BRANCH ERROR
      if (branchErrorElement) {
        branchErrorElement.scrollIntoView({
          behavior: "smooth",
          block: "center",
          inline: "center"
        });
      }
      // DEPRECATED
      // if (otherErrors && isExistingFirm) {
      //   otherErrors.forEach(function(otherExistingFirms) {
      //     otherExistingFirms.scrollIntoView({
      //       behavior: "smooth",
      //       block: "center",
      //       inline: "center"
      //     });
      //     otherErrors.forEach(function(otherElement) {
      //       otherElement.addEventListener('focus', function() {
      //         this.style.border = '';
      //         this.style.outline = '';
      //       })
      //     })
      //   })
      // }
      // ADDRESS ERROR
      if (addressErrorElement) {
        addressErrorElement.scrollIntoView({
          behavior: "smooth",
          block: "center",
          inline: "center"
        });
        // Loop through each of them and add the event listener
        addressElement.forEach(function(element) {
          element.addEventListener("focus", function() {
            // Hide the error message when any of the elements change
            addressErrorElement.classList.add("d-none");

            // Remove the 'text-danger' class from all addresses or other elements
            addresses.forEach(function(address) {
              address.classList.remove("text-danger");
            });
            this.style.border = "";
            this.style.outline = "";
          });
        });
      }
      // LOT ERROR
      if (lotError.length > 0) {
        lotError.forEach(element => {
          element.scrollIntoView({
            behavior: "smooth",
            block: "center",
            inline: "center"
          });
        })
        lotElement.addEventListener("focus", function() {
          lotError.forEach(function(lot_error) {
            lot_error.classList.add("d-none");
          });
          this.style.border = '';
          this.style.outline = '';
        });
      }
      // FRONTAGE ERROR
      if (frontageError.length > 0) {
        frontageError.forEach(element => {
          element.scrollIntoView({
            behavior: "smooth",
            block: "center",
            inline: "center"
          });
        })
        frontageElement.addEventListener("focus", function() {
          frontageError.forEach(function(frontage_error) {
            frontage_error.classList.add("d-none");
          });
          this.style.border = '';
          this.style.outline = '';
        });
      }
      // INVALID FILE SIZE
      if (errorFileSize) {
        imagesElement.scrollIntoView({
          behavior: "smooth",
          block: "center",
          inline: "center"
        })
        errorFileSize.classList.add("d-none")
      }
      // FOR LANDMARK QUANTITY
      if (landmarkErrorQuantity) {
        imagesElement.scrollIntoView({
          behavior: "smooth",
          block: "center",
          inline: "center"
        })
        landmark.addEventListener("focus", function() {
          errorImage.forEach(function(err) {
            err.classList.add("d-none");
          })
          this.style.border = '';
          this.style.outline = '';
        })
      }

      ['bm_contact', 'cncm_contact', 'rm_contact'].forEach(function(contactId) {
        const contact = document.getElementById(contactId)
        contact.addEventListener("focusout", function() {
          contact.style.border = "";
          contact.style.outline = "";

          if (contact.value.length !== 11 && contact.value.length > 0) {
            contact.focus();
            contact.style.border = "1px solid #dc3545";
            contact.style.outline = "1px solid #dc3545";
          }
        })
      })
    }

    window.addEventListener('pageshow', function() {
      const rental = document.getElementById("rental");
      const prprties = document.querySelectorAll('input[type="radio"][name="prprty"]')
      if (rental.checked) {
        for (let i = 0; i < prprties.length; i++) {
          prprties[i].disabled = true
        }
      }
    })

    document.getElementById("submit").addEventListener("click", function(e) {
      const requiredFields = document.querySelectorAll("input[required], select[required]");
      let formIsValid = true;
      let firstEmptyField = null;

      requiredFields.forEach(field => {
        if (!field.value.trim()) {
          field.style.border = "1px solid #dc3545";
          field.style.outline = "1px solid #dc3545";

          if (!firstEmptyField) {
            firstEmptyField = field;
          }
          formIsValid = false;

        } else {
          field.style.border = "";
          field.style.outline = "";
        }
        field.addEventListener("focus", function() {
          field.style.border = ""
          field.style.outline = ""
        })
      })
      if (!formIsValid) {
        event.preventDefault();

        if (firstEmptyField) {
          firstEmptyField.scrollIntoView({
            behavior: "smooth",
            block: "center",
            inline: "center"
          })
        }
        // document.getElementById("submit").disabled = true
      }
    })

    // PERSIST THE ADDRESS DATA WHEN ERROR OCCURRED
    // IF TRANSFERRED

    // ORIGINAL: Function to load stored values and handle transfer branch logic
    function loadStoredValues() {
      const currentUrl = window.location.href;
      const previousUrl = sessionStorage.getItem('previousUrl');

      // Save the current URL as the previous URL
      sessionStorage.setItem('previousUrl', currentUrl);
    }

    // Fetch municipalities based on selected province
    function fetchMunicipalities(provinceCode) {
      const municipalityDropdown = document.getElementById("municipality");
      municipalityDropdown.innerHTML = '<option value="" selected>Select Municipality</option>'; // Ensure it starts empty

      if (provinceCode) {
        fetch('fetch_municipalities.php?provinceCode=' + provinceCode)
          .then(response => response.json())
          .then(data => {
            data.forEach(mnc => {
              municipalityDropdown.innerHTML += `<option value="${mnc.Code}">${mnc.Name}</option>`;
            });
          });
      }
    }

    // Fetch barangays based on selected municipality
    function fetchBarangays(municipalityCode) {
      const brgyDropdown = document.getElementById("brgy");
      brgyDropdown.innerHTML = '<option value="" selected>Select Barangay</option>'; // Ensure it starts empty

      if (municipalityCode) {
        fetch('fetch_barangays.php?municipalityCode=' + municipalityCode)
          .then(response => response.json())
          .then(data => {
            data.forEach(brgy => {
              brgyDropdown.innerHTML += `<option value="${brgy.Code}">${brgy.Name}</option>`;
            });
          });
      }
    }

    // Event listener for Province Change
    document.getElementById("province").addEventListener("change", function() {
      const provinceCode = this.value;
      const municipalityDropdown = document.getElementById("municipality");
      const brgyDropdown = document.getElementById("brgy");

      // Clear the other dropdowns
      municipalityDropdown.innerHTML = '<option value="" selected>Select Municipality</option>';
      brgyDropdown.innerHTML = '<option value="" selected>Select Municipality first</option>';

      if (provinceCode) {
        // Fetch municipalities for the selected province via AJAX
        fetchMunicipalities(provinceCode);
      }
    });

    // Event listener for Municipality Change
    document.getElementById("municipality").addEventListener("change", function() {
      const municipalityCode = this.value;
      const brgyDropdown = document.getElementById("brgy");

      // Clear the Barangay dropdown
      brgyDropdown.innerHTML = '<option value="" selected>Select Barangay</option>';

      if (municipalityCode) {
        // Fetch barangays for the selected municipality via AJAX
        fetchBarangays(municipalityCode);
      }
    });

    // Event listener for Barangay Change
    document.getElementById("brgy").addEventListener("change", function() {
      const brgyCode = this.value;
    });

    // Load stored values when the page loads
    window.addEventListener('load', loadStoredValues);

    // END OF PERSISTING DATA FOR ADDRESS

    // AUTO FORMAT CONTACT NUMBER
    function autoFormatPhone(input) {
      let value = input.value.replace(/\D/g, ''); // Remove all non-numeric characters

      // If the input is empty (after backspacing), allow it to remain empty
      if (value.length === 0) {
        input.value = '';
        input.style.border = '';
        input.style.outline = '';
        return;
      }

      // Enforce '09' at the start only if it's not already there and there are digits entered
      if (value.length > 0 && value.substring(0, 2) !== '09') {
        // If the user deletes digits, don't apply '09' until they start typing again
        if (value.length > 1) {
          value = '09' + value.substring(2); // Enforce '09' as the starting digits
        }
      }

      if (value.length !== 11) {
        input.focus();
        input.style.border = "1px solid #dc3545";
        input.style.outline = "1px solid #dc3545";
      } else {
        input.style.border = '';
        input.style.outline = '';
      }
      // Update the value
      input.value = value;
    }
    // END OF AUTOFORMAT CONTACT

    // ORIGINAL
    const branchField = document.getElementById("branch");
    const branchFieldContainer = document.getElementById("branchFieldContainer");
    const new_branch = document.getElementById("new_branch");
    const transferBranch = document.getElementById("transferBranch");

    // ALLOW ONLY NUMBERS FOR CONTACTS
    function allowOnlyNumbers(event) {
      // Replace any non-digit characters or spaces with an empty string
      event.target.value = event.target.value.replace(/[^0-9]/g, '');
    }
    // Apply the functionality to each input field
    document.getElementById('bm_contact').addEventListener('input', allowOnlyNumbers);
    document.getElementById('cncm_contact').addEventListener('input', allowOnlyNumbers);
    document.getElementById('rm_contact').addEventListener('input', allowOnlyNumbers);

    // ELIMINATE NUMBERS IN MANAGERS INPUT FIELD
    function checkManagers() {
      var inputManager = document.querySelectorAll(".manager");

      inputManager.forEach(input => {
        input.addEventListener("input", function() {
          if (this.hasAttribute('data-allow-comma') && this.dataset.allowComma === "true") {
            this.value = this.value.replace(/[^A-Za-z,\s]/g, '');
          } else {
            this.value = this.value.replace(/[^A-Za-z\s]/g, '');
          }
        })
      })
    }

    function validateFileInput(event) {
      const inputElement = event.target;
      const files = inputElement.files
      let valid = true

      for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const fileType = file.type

        if (!fileType.startsWith('image/')) {
          valid = false;
          break;
        }
      }

      if (!valid) {
        inputElement.value = '';
      }
    }

    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
      input.addEventListener('change', validateFileInput);
    })
  </script>
  <!-- CHECK INTERNET CONNECTION -->
  <script src="script/checkInternetConnection.js"></script>
  <!-- BOOTSTRAP -->
  <script src="lib/js/bootstrap.bundle.min.js"></script>
  <!-- JQUERY -->
  <script src="lib/jquery/jquery-3.7.1.min.js"></script>
  <!-- ALERTS -->
  <script src="lib/sweetalert/dist/sweetalert2.all.min.js"></script>
  <!-- AUTO LOGOUT -->
  <script src="script/autoLogout.js"></script>
  <script>
    const formField = document.getElementById('form');

    // FUNCTION TO AUTO UPPERCASE INPUTS
    function convertToUpperCase(event) {

      // Check if the event target is an input and does not have the 'no-uppercase' class
      if (event.target.tagName === "INPUT" && !event.target.classList.contains('no-uppercase') && event.target.id !== 'st' && event.target.id !== 'bldg') {
        event.target.value = event.target.value.toUpperCase();
      }
    }

    // Listen for input events on the form or specific input field
    formField.addEventListener('input', convertToUpperCase);

    function convertToUpper(inputElement) {
      if (inputElement && inputElement.value !== undefined) {
        inputElement.value = inputElement.value.replace(/[^a-zA-Z0-9\s,\.]/g, '').toUpperCase();
      } else {
        console.error("Input element is undefined.");
      }
    }

    $(document).ready(function() {

      // DISABLE ENABLE INPUTS
      function toggleInputs(disable) {

        localStorage.setItem("formStateDisabled", disable);

        const cncm = document.getElementById("cncm_label");
        const cncm_label = document.getElementById("cncm_contact_label");

        const requiredMark = document.createElement("span");
        requiredMark.textContent = " *"
        requiredMark.classList.add("text-danger")

        document.querySelectorAll('input[name="firms[]"], input[name="bank[]"]').forEach(function(checkbox) {
          if (disable) {
            if (checkbox.checked) {
              checkbox.checked = false

              const distanceInput = document.querySelectorAll(".distance-input");
              if (distanceInput) {
                distanceInput.forEach(function(distance) {
                  distance.value = "";
                  distance.classList.add("invisible")

                  distance.removeAttribute("required")
                })
              }
            }
          }

          checkbox.disabled = disable;
        });

        if (disable) {
          ['bm', 'bm_contact', 'population', 'livelihood'].forEach(function(id) {
            document.getElementById(id).value = "";
            document.getElementById(id).disabled = disable;
            document.getElementById(id).required = !disable;
          });
        } else {
          ['bm', 'bm_contact', 'population', 'livelihood'].forEach(function(id) {
            document.getElementById(id).disabled = disable;
            document.getElementById(id).required = !disable;
          });
        }

        ['population_label', 'livelihood_label', 'bm_label', 'bm_contact_label'].forEach(function(id) {
          const label = document.getElementById(id);
          const span = label.querySelector('span'); // Get the current span inside the label

          if (disable) {
            if (span) {
              label.removeChild(span);
            }
          } else {
            if (!span) {
              const requiredMark = document.createElement("span");
              requiredMark.textContent = " *";
              requiredMark.classList.add("text-danger");
              label.appendChild(requiredMark);
            }
          }
        });

        const bm = document.getElementById("bm");
        const bm_contact = document.getElementById("bm_contact");
        const cnc = document.getElementById("cncm");
        const cncm_contact = document.getElementById("cncm_contact");
        const population = document.getElementById("population")
        const livelihood = document.getElementById("livelihood")
        bm.required = true;
        bm_contact.required = true
        cnc.required = true
        cncm_contact.required = true
        if (disable) {
          bm.removeAttribute("required");
          bm_contact.removeAttribute("required")
          // console.log("Required has been removed for bm");

          cncm.textContent = "Warehouseman"
          cncm_label.textContent = "Contact Number"
        } else {
          bm.required = true;
          bm_contact.required = true
          // console.log("Required has been set for bm");

          bm.disable = false;
          bm_contact.disable = false
          population.disable = false
          livelihood.disable = false

          cncm.textContent = "CNC Manager"
          cncm_label.textContent = "Contact Number"
        }

        if (!cncm.contains(requiredMark)) {
          cncm_label.appendChild(requiredMark)
          cncm.appendChild(requiredMark.cloneNode(true))
        }
      }

      // On page load, check if there are saved states in localStorage
      window.addEventListener('load', function() {
        const savedState = localStorage.getItem("formStateDisabled");

        if (savedState !== null) {
          // Apply the stored state (true or false) to the form
          toggleInputs(savedState === "true");
        }
      });

      let storedBranchValue = '<?php echo isset($_SESSION['branch']) ? $_SESSION['branch'] : ''; ?>';
      let storedBranchStatus = '<?php echo isset($_SESSION['branch_status']) ? $_SESSION['branch_status'] : ""; ?>';

      const branchFieldContainer = document.getElementById("branchFieldContainer");
      const newBranchRadio = document.getElementById("new_branch");
      const transferRadio = document.getElementById("transfer");
      const warehouseRadio = document.getElementById("warehouseCheckbox");

      // Function to create the select element with the form-select class
      function createSelectElement(options) {
        const isSessionExists = <?php echo isset($_SESSION['exists']) ? 'true' : 'false'; ?>;
        const select = document.createElement('select');
        select.className = 'form-control form-select mt-1'; // Added form-select class
        select.id = 'transferBranch';
        select.name = 'transferBranch';

        options.forEach(option => {
          const optionElement = document.createElement('option');
          optionElement.value = option;
          optionElement.textContent = option;

          if (storedBranchValue && storedBranchStatus == "Transfer" && storedBranchValue === option) {
            optionElement.selected = true;
          }

          if (isSessionExists && storedBranchStatus === 'New Branch') {
            select.style.border = '1px solid #dc3545';
            select.style.outline = '1px solid #dc3545';
          }

          select.appendChild(optionElement);
        });

        const optionsToDisable = <?php echo json_encode($warehouses); ?>;

        select.addEventListener('change', function() {
          if (optionsToDisable.includes(select.value)) {
            toggleInputs(true);
          } else {
            toggleInputs(false);
          }
        })

        // Add event listeners to change border color on focus/blur
        select.addEventListener('focus', function() {
          this.style.border = '';
          this.style.outline = '';
        });

        select.addEventListener('blur', function() {
          // If the session exists and there was an error, apply regular (default) colors
          if (storedBranchStatus === 'Transfer') {
            this.style.border = '';
            this.style.outline = '';
          }
        });

        return select;
      }

      // Function to show the appropriate input fields based on radio selection
      function handleBranchStatusChange() {
        // Clear the container first (to prevent multiple elements being appended)
        branchFieldContainer.innerHTML = '';

        // Check if session exists and set error state
        const isSessionExists = <?php echo isset($_SESSION['exists']) ? 'true' : 'false'; ?>;
        var existingBranchWarning = document.querySelector(".invalidBranch");

        if (newBranchRadio.checked || warehouseRadio.checked) {
          // Render only one input field depending on selection (branch or warehouse)
          let label, input;
          if (newBranchRadio.checked) {
            label = document.createElement('label');
            label.setAttribute('for', 'branch');
            label.className = 'fw-bold';
            label.innerHTML = 'Branch <span class="text-danger">*</span>';
            input = document.createElement('input');
            input.type = 'text';
            input.name = 'branch';
            input.id = 'branch';
            input.required = true;
            input.setAttribute('maxlength', '20');
            input.addEventListener('input', function(e) {
              // Replace any non-letter (A-Z, a-z) and non-space character with an empty string
              this.value = this.value.replace(/[^A-Za-z\s]/g, '');
            });
            input.className = 'form-control mt-1';
            input.placeholder = 'Name of Branch';

            // Check if session exists and apply error style (red border) if necessary
            if (isSessionExists && storedBranchStatus === 'New Branch') {
              input.style.border = '1px solid #dc3545';
              input.style.outline = '1px solid #dc3545';
              input.addEventListener("click", function() {
                if (existingBranchWarning) {
                  existingBranchWarning.classList.add("d-none")
                }
              })
            } else {
              if (existingBranchWarning) {
                existingBranchWarning.classList.add("d-none")
              }
            }

            // Reset to default (regular) border color on focus
            input.addEventListener('focus', function() {
              this.style.border = '';
              this.style.outline = '';

              const warehouse = document.getElementById("warehouse");
              if (warehouse) {
                warehouse.style.border = '';
                warehouse.style.outline = '';
              }
            });

            input.addEventListener('blur', function() {
              if (isSessionExists && storedBranchStatus === 'New Branch') {
                this.style.border = '';
                this.style.outline = '';
              }
            });

            branchFieldContainer.appendChild(label);
            if (storedBranchValue && storedBranchStatus === 'New Branch') {
              input.value = storedBranchValue;
            }
            branchFieldContainer.appendChild(input);
            toggleInputs(false);
          } else {
            if (storedBranchValue && storedBranchStatus === 'New Branch') {
              storedBranchValue = '';
              storedBranchStatus = '';
            }
          }

          if (isSessionExists) {
            newBranchRadio.addEventListener("change", function() {
              const branchInput = document.getElementById("branch");
              if (branchInput) {
                branchInput.value = ''
                branchInput.style.border = ''
                branchInput.style.outline = ''
              }
            })
          }

          if (warehouseRadio.checked) {
            label = document.createElement('label');
            label.setAttribute('for', 'warehouse');
            label.className = 'fw-bold';
            label.innerHTML = 'Warehouse <span class="text-danger">*</span>';
            input = document.createElement('input');
            input.type = 'text';
            input.name = 'warehouse';
            input.id = 'warehouse';
            input.required = true;
            input.setAttribute('maxlength', '20');
            input.addEventListener('input', function(e) {
              // Replace any non-letter (A-Z, a-z) and non-space character with an empty string
              this.value = this.value.replace(/[^A-Za-z\s]/g, '');
            });
            input.className = 'form-control mt-1';
            input.placeholder = 'Name of Warehouse';

            // Check if session exists and apply error style (red border) if necessary
            if (isSessionExists && storedBranchStatus === 'Warehouse') {
              input.style.border = '1px solid #dc3545';
              input.style.outline = '1px solid #dc3545';
              // console.log(isSessionExists)
              // console.log(storedBranchStatus)
              input.addEventListener("click", function() {
                if (existingBranchWarning) {
                  existingBranchWarning.classList.add("d-none")
                }
              })
            } else {
              if (existingBranchWarning) {
                existingBranchWarning.classList.add("d-none")
              }
            }

            // Reset to default (regular) border color on focus
            input.addEventListener('focus', function() {
              this.style.border = ''; // Use the default border color
              this.style.outline = ''; // Use the default outline color

              const branch = document.getElementById("branch");
              if (branch) {
                branch.style.border = '';
                branch.style.outline = '';
              }
            });

            // When user blurs (focus out), reset border and outline to regular color
            input.addEventListener('blur', function() {
              if (isSessionExists && storedBranchStatus === 'Warehouse') {
                this.style.border = '';
                this.style.outline = '';
              }
            });

            branchFieldContainer.appendChild(label);
            if (storedBranchValue && storedBranchStatus === 'Warehouse') {
              input.value = storedBranchValue;
            }
            branchFieldContainer.appendChild(input);
            toggleInputs(true);

          } else {
            if (storedBranchValue && storedBranchStatus === 'Warehouse') {
              storedBranchValue = '';
              storedBranchStatus = '';
            }
          }

          if (isSessionExists) {
            warehouseRadio.addEventListener("change", function() {
              const warehouseInput = document.getElementById("warehouse");
              if (warehouseInput) {
                warehouseInput.value = '';
                warehouseInput.style.border = '';
                warehouseInput.style.outline = '';
              }
            })
          }
        }

        if (transferRadio.checked) {
          // Fetch branch options from the API
          let region = '<?php echo $region ?>';

          fetch(`api/transferBranch.php?region=${encodeURIComponent(region)}`)
            .then(res => res.json())
            .then(data => {
              // If options are available, create and display select element
              if (data.options && data.options.length > 0) {
                const select = createSelectElement(data.options);

                const optionsToDisable = <?php echo json_encode($warehouses); ?>;
                if (optionsToDisable.includes(select.value)) {
                  toggleInputs(true);
                } else {
                  toggleInputs(false);
                }

                const label = document.createElement('label');
                label.setAttribute('for', 'transferBranch');
                label.className = 'fw-bold';
                label.innerHTML = 'Select Branch to Transfer <span class="text-danger">*</span>';
                branchFieldContainer.appendChild(label);
                branchFieldContainer.appendChild(select);

                // Check if session exists and apply error style (red border) if necessary
                if (isSessionExists && storedBranchStatus === 'Transfer') {
                  select.style.border = '1px solid #dc3545';
                  select.style.outline = '1px solid #dc3545';
                  select.addEventListener("click", function() {
                    if (existingBranchWarning) {
                      existingBranchWarning.classList.add("d-none")
                    }
                  })
                } else {
                  select.style.border = '';
                  select.style.outline = '';
                  if (existingBranchWarning) {
                    existingBranchWarning.classList.add("d-none")
                  }
                }
              } else {
                // If no options, fallback to input fields
                document.getElementById("branch").style.display = 'block';
                document.getElementById("warehouse").style.display = 'block';
              }
            })
            .catch(error => {

              // Show an "Under Maintenance" message
              const maintenanceMessage = document.createElement('div');
              maintenanceMessage.className = 'alert alert-warning'; // Bootstrap class for styling
              maintenanceMessage.innerHTML = 'The branch selection is currently under maintenance. Please try again later.';
              branchFieldContainer.appendChild(maintenanceMessage);

              // console.log(error)
              return;
            });
        } else {
          // If the radio button is not checked, clear the session
          if (storedBranchValue && storedBranchStatus === 'Transfer') {
            storedBranchValue = '';
            storedBranchStatus = '';
          }
        }
      }

      // Add event listeners to radio buttons
      newBranchRadio.addEventListener("change", handleBranchStatusChange);
      transferRadio.addEventListener("change", handleBranchStatusChange);
      warehouseRadio.addEventListener("change", handleBranchStatusChange);

      // Initial call to set the correct input field on page load
      handleBranchStatusChange();

      // END OF REPLACING A BRANCH

      // CHECK IF THE ADDED  FIRM EXISTS

      document.getElementById('population').addEventListener('input', function(e) {
        let value = e.target.value.replace(/,/g, ''); // Remove existing commas

        // Check if the input is a valid number before proceeding
        if (!isNaN(value) && value !== '') {
          // Add commas using the `toLocaleString` method
          e.target.value = Number(value).toLocaleString();
        } else {
          e.target.value = ''; // Reset if the input is invalid
        }
      });


      <?php
      if (isset($alertTitle)) {
        $alertTitle = $alertTitle;
      } else {
        $alertTitle = "";
      }

      if (isset($alertText)) {
        $alertText = $alertText;
      } else {
        $alertText = "";
      }
      ?>

      function showErrorAlert() {

        const alertTitle = <?php echo json_encode($alertTitle) ?>;
        const alertText = <?php echo json_encode($alertText) ?>

        Swal.fire({
          toast: true,
          position: 'bottom-start',
          icon: 'error',
          title: alertTitle,
          text: alertText,
          showConfirmButton: false,
          timer: 10000,
          timerProgressBar: true,
          background: '#c76b6e',
          color: '#fff',
          toast: true,
          showClass: {
            popup: 'swal2-noanimation',
          },
          hideClass: {
            popup: 'fadeOut',
          },
          willClose: () => {}
        });
      }
      <?php if (isset($_SESSION['month']) || isset($_SESSION['year']) || isset($_SESSION['exists']) || isset($_SESSION['lot']) || isset($_SESSION['frontage']) || isset($_SESSION['invalid']) || isset($_SESSION['exceed']) || isset($_SESSION['quantity']) || isset($_SESSION['shortMonth']) || isset($_SESSION['existingFirm'])) : ?>
        showErrorAlert();
      <?php endif; ?>
    })
  </script>
  <script>
    const owned = document.getElementById("owned");
    const rental = document.getElementById("rental");
    const companies = document.querySelectorAll('input[type="radio"][name="company"]')
    const prprties = document.querySelectorAll('input[type="radio"][name="prprty"]')

    if (owned.checked == true) {
      for (i = 0; i < companies.length; i++) {
        companies[0].checked = true;
        prprties[0].checked = true;
      }
    } else {
      for (m = 0; m < prprties.length; m++) {
        prprties[m].checked = false;
        prprties[m].disabled = false;
      }
    }

    rental.addEventListener("change", () => {
      for (j = 0; j < prprties.length; j++) {
        prprties[j].checked = false;
        prprties[j].disabled = true;
      }
      for (k = 0; k < companies.length; k++) {
        companies[k].disabled = false;
        companies[0].checked = true;
      }
    })

    owned.addEventListener("change", () => {
      for (j = 0; j < prprties.length; j++) {
        prprties[0].checked = true;
        prprties[j].disabled = false;
      }
      for (k = 0; k < companies.length; k++) {
        companies[0].checked = true;
      }
    })

    // CLEAR THE LOCAL STORAGE WHENEVER THE USER REFRESHES THE PAGE
    window.addEventListener('keydown', function(event) {
      // Check if F5 key (keyCode 116) or Ctrl+R (keyCode 82 with Ctrl pressed) is pressed
      if ((event.ctrlKey && event.keyCode === 82)) {
        // Clear the localStorage
        localStorage.clear();
        <?php

        $clearAddress = $conn->prepare("DELETE FROM persist_data WHERE user_id = :user_id");
        $clearAddress->bindParam(":user_id", $user_id);
        $clearAddress->execute();

        ?>
      }
    });

    // document.addEventListener("contextmenu", function(e) {
    //   e.preventDefault();
    // });

    // document.onkeydown = function(e) {
    //   if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && e.keyCode == 73)) { // F12 or Ctrl+Shift+I
    //     return false;
    //   }
    // };

    // document.addEventListener("DOMContentLoaded", function() {

    let rejectedBranchData = <?php echo json_encode($rejectedBranchData ?: []); ?>;
    let branchWarning = <?php echo json_encode($rejectedBranchValidation ?: ''); ?>;

    let rejectedWarehouseData = <?php echo json_encode($rejectedWarehouseData ?: []); ?>;
    let warehouseWarning = <?php echo json_encode($rejectedWarehouseValidation ?: ''); ?>;

    let approvedBranchData = <?php echo json_encode($approvedBranchData); ?>;
    let approvedBranchWarning = <?php echo json_encode($approvedBranchValidation); ?>;

    let approvedWarehouseData = <?php echo json_encode($approvedWarehouseData); ?>;
    let approvedWarehouseWarning = <?php echo json_encode($approvedWarehouseValidation); ?>;

    var submitBtn = document.getElementById('submit');
    var optionsToDisable = <?php echo json_encode($warehouses); ?>;

    console.log("Rejected Branches: ", JSON.stringify(rejectedBranchData, null, 2));
    console.log("Rejected Warehouses: ", JSON.stringify(rejectedWarehouseData, null, 2));
    console.log("Approved Branches: ", JSON.stringify(approvedBranchData, null, 2));
    console.log("Approved Warehouses: ", JSON.stringify(approvedWarehouseData, null, 2));

    function checkBranch(submitBtn, rejectedBranchData, rejectedWarehouseData, approvedBranchData, approvedBranchWarning) {

      const rejected = document.getElementById("rejected");
      const approved = document.getElementById("approved");

      const branchStatusIds = ['new_branch', 'transfer', 'warehouseCheckbox'];
      const toCompareArea = document.getElementById('province');
      const toCompareMunicipality = document.getElementById("municipality");
      const toCompareBrgy = document.getElementById("brgy");
      const toCompareStreet = document.getElementById("st");
      const toCompareBuilding = document.getElementById("bldg");
      const optionsToDisable = <?php echo json_encode($warehouses); ?>;

      function getSelectedBranchStatus() {
        const selectedRadio = branchStatusIds
          .map(id => document.getElementById(id))
          .find(radio => radio && radio.checked);
        return selectedRadio ? selectedRadio.value : "";
      }

      function checkAddress() {

        const selectedProvince = toCompareArea.options[toCompareArea.selectedIndex].text;
        const selectedMunicipality = toCompareMunicipality.options[toCompareMunicipality.selectedIndex].text;
        const selectedBrgy = toCompareBrgy.options[toCompareBrgy.selectedIndex].text;
        const selectedStreet = toCompareStreet.value.trim();
        const selectedBuilding = toCompareBuilding.value.trim();

        const selectedBranchStatus = getSelectedBranchStatus();
        const addressLabels = document.querySelectorAll('.address-label');
        const inputBorders = ['province', 'municipality', 'brgy', 'st', 'bldg'];
        const approvedInputs = ['province', 'municipality', 'brgy'];
        const approvedLabels = ['province_label', 'municipality_label', 'brgy_label'];

        function callRejected() {
          def()
          rejected.classList.remove('d-none');

          inputBorders.forEach(function(borders) {
            const element = document.getElementById(borders);
            if (element) {
              element.style.border = '1px solid #dc3545';
              element.style.outline = '1px solid #dc3545';
            }
          });
          addressLabels.forEach(function(label) {
            label.classList.add("text-danger");
          })

          submitBtn.disabled = true
        }

        function callApproved() {
          def();
          approved.classList.remove("d-none");

          ['province', 'municipality', 'brgy'].forEach(function(inputBorder) {
            const inputWarning = document.getElementById(inputBorder);
            if (inputWarning) {
              inputWarning.style.border = '1px solid #dc3545';
              inputWarning.style.outline = '1px solid #dc3545';
            }
          });
          ['province_label', 'municipality_label', 'brgy_label'].forEach(function(label) {
            const element = document.getElementById(label);
            if (element) {
              element.classList.add("text-danger")
            } else {
              console.log(`Element with ID ${label} not found`);
            }
          })

          submitBtn.disabled = true
        }

        function def() {
          rejected.classList.add('d-none');
          approved.classList.add("d-none")

          inputBorders.forEach(function(borders) {
            const element = document.getElementById(borders);
            if (element) {
              element.style.border = '';
              element.style.outline = '';
            }
          });
          addressLabels.forEach(function(label) {
            label.classList.remove("text-danger")
          })
          submitBtn.disabled = false
          // console.log("You're good to go")
        }

        let matchedRejectedBranch = null
        let matchedRejectedWarehouse = null
        let matchedApprovedBranch = null
        let matchedApprovedWarehouse = null

        function updateTransferInput(callback) {
          setTimeout(() => {
            const transferValue = document.getElementById("transferBranch");

            if (transferValue) {
              function getSelectedOption() {
                let transferInput = transferValue.options[transferValue.selectedIndex]?.text || "";
                // console.log("Selected Transfer Input:", transferInput);
                if (callback) callback(transferInput);
              }

              getSelectedOption();

              transferValue.addEventListener("change", getSelectedOption);
            } else {
              console.log("Select element missing.");
            }
          }, 200);
        }

        // BRANCHES
        const branch = document.getElementById("branch");
        const transferBranch = document.getElementById("transferBranch");
        const warehouseBranch = document.getElementById("warehouseInput");

        // APPROVED
        if (selectedBranchStatus === "Warehouse") {
          matchedApprovedWarehouse = approvedWarehouseData.find(item => {
            return item.province === selectedProvince &&
              item.municipality === selectedMunicipality &&
              item.brgy === selectedBrgy
          })
          matchedRejectedWarehouse = rejectedWarehouseData.find(item => {
            return item.province === selectedProvince &&
              item.municipality === selectedMunicipality &&
              item.brgy === selectedBrgy &&
              item.street.trim() === selectedStreet &&
              item.building.trim() === selectedBuilding
          })
        } else {
          def();
        }

        if (selectedBranchStatus === "New Branch") {
          matchedApprovedBranch = approvedBranchData.find(item => {
            return item.province === selectedProvince &&
              item.municipality === selectedMunicipality &&
              item.brgy === selectedBrgy
          })
          matchedRejectedBranch = rejectedBranchData.find(item => {
            return item.province === selectedProvince &&
              item.municipality === selectedMunicipality &&
              item.brgy === selectedBrgy &&
              item.street.trim() === selectedStreet &&
              item.building.trim() === selectedBuilding
          })
        } else {
          def();
        }
        // END OF APPROVED

        if (selectedBranchStatus === "New Branch") {
          matchedRejectedBranch = rejectedBranchData.find(item => {
            return item.province === selectedProvince &&
              item.municipality === selectedMunicipality &&
              item.brgy === selectedBrgy &&
              item.street.trim() === selectedStreet &&
              item.building.trim() === selectedBuilding
          });
        } else if (selectedBranchStatus === "Transfer") {
          updateTransferInput((input) => {
            if (!optionsToDisable.includes(input)) {
              matchedRejectedBranch = rejectedBranchData.find(item => {
                return item.province === selectedProvince &&
                  item.municipality === selectedMunicipality &&
                  item.brgy === selectedBrgy &&
                  item.street.trim() === selectedStreet &&
                  item.building.trim() === selectedBuilding
              })

              if (matchedRejectedBranch) {
                callRejected();
                return;
              } else {
                def();
              }

              matchedApprovedBranch = approvedBranchData.find(item => {
                return item.province === selectedProvince &&
                  item.municipality === selectedMunicipality &&
                  item.brgy === selectedBrgy &&
                  item.branch !== input
              })

              if (matchedApprovedBranch) {
                callApproved();
                return
              } else {
                def();
              }
            } else if (optionsToDisable.includes(input)) {
              console.log(input, " is a warehouse!")
              matchedRejectedWarehouse = rejectedWarehouseData.find(item => {
                return item.province === selectedProvince &&
                  item.municipality === selectedMunicipality &&
                  item.brgy === selectedBrgy &&
                  item.street.trim() === selectedStreet &&
                  item.building.trim() === selectedBuilding
              })

              if (matchedRejectedWarehouse) {
                callRejected();
                return
              } else {
                def();
              }

              matchedApprovedWarehouse = approvedWarehouseData.find(item => {
                return item.province === selectedProvince &&
                  item.municipality === selectedMunicipality &&
                  item.brgy === selectedBrgy &&
                  item.branch !== input
              })

              if (matchedApprovedWarehouse) {
                callApproved();
                return
              } else {
                def();
              }

            } else {
              def()
            }
          });
          return;
        }

        if (matchedRejectedBranch || matchedRejectedWarehouse) {
          callRejected();
        } else if (matchedApprovedBranch || matchedApprovedWarehouse) {
          callApproved();
        } else {
          def();
        }
      }

      function enableSubmitButton() {
        checkAddress();
      }

      branchStatusIds.forEach(id => {
        const radioButton = document.getElementById(id);
        if (radioButton) {
          radioButton.addEventListener('change', () => enableSubmitButton());
        }
      });

      toCompareArea.addEventListener('change', enableSubmitButton);
      toCompareMunicipality.addEventListener('change', enableSubmitButton);
      toCompareBrgy.addEventListener('change', enableSubmitButton);
      toCompareStreet.addEventListener('input', enableSubmitButton);
      toCompareBuilding.addEventListener('input', enableSubmitButton);
    }

    document.querySelectorAll('input[type="file"]').forEach(function(fileInput) {
      fileInput.addEventListener('change', function() {
        checkFile(fileInput);
      });
    });

    // MONITORING OF FILE SIZE AND EXTENSION
    function checkFile(fileInput) {

      // Get the files from the input and its ID
      var files = fileInput.files;
      var inputId = fileInput.id;
      var submit = document.getElementById("submit");

      // Construct the error message IDs dynamically based on the file input's ID
      var errorMessageId = inputId + 'Error';
      var sizeErrorMessageId = inputId + 'SizeError';

      // Get the error message elements for the current input field
      var errorMessageElement = document.getElementById(errorMessageId);
      var sizeErrorMessageElement = document.getElementById(sizeErrorMessageId);

      // Reset the error states for this specific file input field
      if (errorMessageElement) {
        errorMessageElement.style.display = 'none'; // Hide file type error message
      }

      if (sizeErrorMessageElement) {
        sizeErrorMessageElement.style.display = 'none'; // Hide size error message
      }

      // Remove invalid class from the current file input field
      fileInput.classList.remove('is-invalid');

      // Variable to track if there are any invalid inputs
      var isInvalid = false;

      // If there are files selected
      if (files.length > 0) {
        var maxSize = 5000000; // 5MB max size
        var invalidFiles = []; // Array to track invalid files

        // Loop through each selected file and check for errors
        for (var i = 0; i < files.length; i++) {
          var file = files[i];
          var ext = file.name.split('.').pop().toLowerCase();

          // Check file type (extension)
          if (['jpg', 'jpeg', 'png'].indexOf(ext) === -1) {
            invalidFiles.push('type');
          }

          // Check file size
          if (file.size > maxSize) {
            invalidFiles.push('size');
          }
        }

        // If there are invalid files, display the appropriate error messages
        if (invalidFiles.length > 0) {
          if (invalidFiles.includes('type')) {
            if (errorMessageElement) {
              errorMessageElement.style.display = 'block';
            }
          }

          if (invalidFiles.includes('size')) {
            if (sizeErrorMessageElement) {
              sizeErrorMessageElement.style.display = 'block';
            }
          }

          // Add invalid class to the input field
          fileInput.classList.add('is-invalid');
          isInvalid = true;
        } else {
          // Hide the error messages if all files are valid
          if (errorMessageElement) {
            errorMessageElement.style.display = 'none';
          }

          if (sizeErrorMessageElement) {
            sizeErrorMessageElement.style.display = 'none';
          }
        }
      }
    }

    checkBranch(submitBtn, rejectedBranchData, rejectedWarehouseData, approvedBranchData, approvedBranchWarning);
    // })
  </script>

  <?php

  // UNSET ALL THE ERROR SESSION
  $session_vars = [
    'month',
    'year',
    'exists',
    'inserted',
    'offline',
    'error',
    'address',
    'processingAddress',
    'approvedAddress',
    'lot',
    'frontage',
    'invalid',
    'exceed',
    'quantity',
    'shortMonth',
    'branch',
    'branch_status',
    'existingFirm'
  ];
  foreach ($session_vars as $var) {
    unset($_SESSION[$var]);
  }
  ?>
</body>

</html>