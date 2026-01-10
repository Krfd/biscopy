<?php

include("../config/conn.php");
include("../functions/activityLog.php");
$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
$deviceInfo = $hostname;

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

header('Content-Type: application/json');

function server($prv, $mncplty, $brgy)
{
    $serverName = "192.168.101.75";
    $server_password = "SB1Admin";

    try {
        $server = new PDO("sqlsrv:server=$serverName;database=IAP_System;TrustServerCertificate=true", "sa", $server_password);
        $server->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        die("Connection failed: " . $e->getMessage());
    }

    $barangay = NULL;
    $municipality = NULL;
    $province = NULL;

    $defaultProvince = 'Select Province';
    $defaultBrgy = ['Select Barangay', 'Select Municipality first'];
    $defaultMunicipality = ['Select Municipality', 'Select Province first'];


    if (!empty($brgy) && !in_array($brgy, $defaultBrgy)) {
        $barangay = $server->prepare("SELECT Code, Name FROM PHR3 WHERE Code = :code");
        $barangay->bindParam(":code", $brgy);
        $barangay->execute();

        $fetchBarangay = $barangay->fetchAll(PDO::FETCH_OBJ);

        if ($fetchBarangay) {
            foreach ($fetchBarangay as $brow) {
                $barangay = $brow->Name;
            }
        }
    }

    if (!empty($mncplty) && !in_array($mncplty, $defaultMunicipality)) {
        $municipality = $server->prepare("SELECT Code, Name FROM PHR2 WHERE Code = :code");
        $municipality->bindParam(":code", $mncplty);
        $municipality->execute();

        $fetchMunicipality = $municipality->fetchAll(PDO::FETCH_OBJ);

        if ($fetchMunicipality) {
            foreach ($fetchMunicipality as $mrow) {
                $municipality = $mrow->Name;
            }
        }
    }

    if (!empty($prv) && $prv != $defaultProvince) {
        $province = $server->prepare("SELECT Code, Name FROM PHR1 WHERE Code = :code");
        $province->bindParam(":code", $prv);
        $province->execute();

        $fetchProvince = $province->fetchAll(PDO::FETCH_OBJ);

        if ($fetchProvince) {
            foreach ($fetchProvince as $prow) {
                $province = $prow->Name;
            }
        }
    }

    return (object) [
        'barangay' => $barangay,
        'municipality' => $municipality,
        'province' => $province,
    ];
}

try {
    $form_id = isset($_POST['formId']) ? $_POST['formId'] : NULL;
    $manager = $_POST['manager'];
    $user_id = $_POST['user_id'];

    $countDraft = $conn->prepare("SELECT COUNT(id) AS count FROM drafts WHERE user_id = :user_id AND removed = 0");
    $countDraft->bindParam(":user_id", $user_id, PDO::PARAM_INT);
    $countDraft->execute();

    $totalDrafts = $countDraft->fetch(PDO::FETCH_OBJ);

    if ($totalDrafts->count >= 10) {
        echo json_encode(['success' => 'limit', 'message' => 'You have reached the maximum limit of 10 drafts. Please delete some drafts to create new ones.']);
        exit();
    }

    $branch = isset($_POST['warehouse']) ? $_POST['warehouse'] : (isset($_POST['transferBranch']) ? $_POST['transferBranch'] : (isset($_POST['branch']) ? $_POST['branch'] : ''));

    $warehouseLists = $conn->prepare("SELECT [branch]
            FROM [WH_SEQUENCE].[dbo].WH_INFO
            WHERE WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1')");
    $warehouseLists->execute();
    $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

    $branch_status = isset($_POST['branch_status']) ? $_POST['branch_status'] : NULL;

    // $logFile = 'execution_log.txt';

    $branchQuery = "SELECT branch FROM form WHERE branch = :branch";
    if ($branch_status === "Transfer") {
        $branchQuery .= " AND branch_status = 'Transfer' AND status = 'Processing'";
    }
    $checkBranchProposals = $conn->prepare($branchQuery);
    $checkBranchProposals->bindParam(":branch", $branch);
    $checkBranchProposals->execute();
    $fetchCheckBranchProposals = $checkBranchProposals->fetch(PDO::FETCH_OBJ);
    if ($fetchCheckBranchProposals) {
        // file_put_contents($logFile, "Block: Form block\n", FILE_APPEND);
        echo json_encode(['success' => 'exists', 'message' => 'Branch name already exists in proposals']);
        exit();
    }

    $checkBranchName = $conn->prepare("SELECT branch FROM drafts WHERE branch = :branch AND removed = 0 AND id != :id");
    $checkBranchName->bindParam(":branch", $branch);
    $checkBranchName->bindParam(":id", $form_id);
    $checkBranchName->execute();

    $fetchCheckBranch = $checkBranchName->fetch(PDO::FETCH_OBJ);

    if ($fetchCheckBranch) {
        // file_put_contents($logFile, "Block: Drafts block\n", FILE_APPEND);
        echo json_encode(['success' => 'exists', 'message' => 'Branch name already exists']);
        exit();
    }

    $region = $_POST['area'];
    $ownership = isset($_POST['ownership']) ? $_POST['ownership'] : NULL;
    $mnth = isset($_POST['mnth']) ? $_POST['mnth'] : NULL;
    $yr = isset($_POST['yr']) ? $_POST['yr'] : NULL;
    $rm = isset($_POST['rm']) ? $_POST['rm'] : NULL;
    $rm_contact = isset($_POST['rm_contact']) && !empty($_POST['rm_contact']) ? $_POST['rm_contact'] : NULL;
    $bm = isset($_POST['bm']) && trim($_POST['bm']) != '' ? $_POST['bm'] : NULL;
    $bm_contact = isset($_POST['bm_contact']) && !empty($_POST['bm_contact']) ? $_POST['bm_contact'] : NULL;

    if (isset($_POST['cncm']) && !empty($_POST['cncm'])) {
        if ($branch_status == "Warehouse") {
            $warehouseman = $_POST['cncm'];
            $cncm = NULL;
        } elseif ($branch_status == "Transfer" && in_array($branch, $warehouses)) {
            $warehouseman = $_POST['cncm'];
            $cncm = NULL;
        } else {
            $cncm = $_POST['cncm'];
            $warehouseman = NULL;
        }
    } else {
        $cncm = NULL;
        $warehouseman = NULL;
    }

    if (isset($_POST['cncm_contact']) && !empty($_POST['cncm_contact'])) {
        if ($branch_status == "Warehouse") {
            $whsman_contact = $_POST['cncm_contact'];
            $cncm_contact = NULL;
        } elseif ($branch_status == "Transfer" && in_array($branch, $warehouses)) {
            $whsman_contact = $_POST['cncm_contact'];
            $cncm_contact = NULL;
        } else {
            $cncm_contact = $_POST['cncm_contact'];
            $whsman_contact = NULL;
        }
    } else {
        $cncm_contact = NULL;
        $whsman_contact = NULL;
    }

    $company = $_POST['company'];
    $prprty = isset($_POST['prprty']) ? $_POST['prprty'] : NULL;

    $population = isset($_POST['population']) && ($_POST['population'] !== '') ? $_POST['population'] : NULL;
    $household = isset($_POST['household']) && ($_POST['household'] !== '') ? $_POST['household'] : NULL;
    $livelihood = isset($_POST['livelihood']) && ($_POST['livelihood'] !== '') ? $_POST['livelihood'] : NULL;

    $firms = isset($_POST['firms']) ? implode(",", $_POST['firms']) : NULL;

    $street = empty(trim($_POST['st'])) ? NULL : $_POST['st'];
    $bldg = isset($_POST['bldg']) && !empty($_POST['bldg']) ? $_POST['bldg'] : NULL;

    $barangay = isset($_POST['brgy_code']) && !empty($_POST['brgy_code']) ? $_POST['brgy_code'] : NULL;
    $municipality = isset($_POST['mncplty_code']) && !empty($_POST['mncplty_code']) ? $_POST['mncplty_code'] : NULL;
    $province = isset($_POST['prov_code']) && !empty($_POST['prov_code']) ? $_POST['prov_code'] : NULL;

    $address = server($province, $municipality, $barangay);
    $zip_code = isset($_POST['zip']) && !empty($_POST['zip']) ? $_POST['zip'] : NULL;

    if (isset($_POST['bank'])) {
        if (!empty($_POST['bank'])) {
            $bank = implode(",", $_POST['bank']);
        } else {
            $bank = NULL;
        }
    } else {
        $bank = NULL;
    }

    if (isset($_POST['distance'])) {
        if (!empty($_POST['distance'])) {

            $distance = array_filter($_POST['distance'], function ($value) {
                return !empty($value);  // Only keep non-empty values
            });
            if (!empty($distance)) {
                $distance = implode(",", $distance);
            } else {
                $distance = NULL;
            }
        } else {
            $distance = NULL;
        }
    } else {
        $distance = NULL;
    }

    if (isset($_POST['telco'])) {
        if (!empty($_POST['telco'])) {
            $telco = implode(",", $_POST['telco']);
        } else {
            $telco = NULL;
        }
    } else {
        $telco = NULL;
    }

    $remarks = isset($_POST['remarks']) && !empty($_POST['remarks']) ? $_POST['remarks'] : NULL;
    $lot = $_POST['lot'];
    $frontage = $_POST['frontage'];

    $validExtensions = ['jpg', 'jpeg', 'png'];

    $counterQuery = "SELECT COUNT(branch) FROM form WHERE branch = :branch";
    $counterQuery = $conn->prepare($counterQuery);
    $counterQuery->execute([':branch' => $branch]);

    $branchCount = $counterQuery->fetchColumn();

    $newCounter = $branchCount + 1;

    $dir = '../users/' . $user_id . ' - ' . $manager . '/' . $branch . '/' . $branch . '_' . $newCounter . '/';
    $directory = 'users/' . $user_id . ' - ' . $manager . '/' . $branch . '/' . $branch . '_' . $newCounter . '/';

    $map = isset($_FILES['map']) ? $_FILES['map'] : NULL;
    $mapName = isset($map) && !empty($map['name']) ? $map['name'] : NULL;
    if ($mapName && $mapName != NULL) {
        $mapExtension = pathinfo($mapName, PATHINFO_EXTENSION);
        if (!in_array(strtolower($mapExtension), $validExtensions)) {
            echo json_encode(['success' => 'mapExtension', 'message' => 'Invalid file extension for map image']);
            exit();
        }

        if ($map['error'] !== UPLOAD_ERR_OK) {;
            echo json_encode(['success' => 'mapError', 'message' => 'File upload failed with error code ' . $map['error']]);
            exit();
        }

        $mapTmpName = $map['tmp_name'];
        if (!is_dir($dir . 'map/')) {
            mkdir($dir . 'map/', 0755, true);
        }
        $mapPath = $dir . 'map/' . $map['name'];
        $mapFolder = $dir . 'map/';
        $mapFiles = glob($mapFolder . '*');
        if (count($mapFiles) > 0) {
            $mapFile = $mapFiles[0];

            if (is_file($mapFile)) {
                unlink($mapFile);
            }
        }
        move_uploaded_file($mapTmpName, $mapPath);
    } else {
        if (!isset($_POST['mapCopy'])) {
            $mapName = NULL;
        } else {
            $mapName = $_POST['mapCopy'];
        }
    }
    $front = isset($_FILES['front']) ? $_FILES['front'] : NULL;
    $frontName = isset($front) && !empty($front['name']) ? $front['name'] : NULL;


    if ($frontName && $frontName != NULL) {
        $frontExtension = pathinfo($frontName, PATHINFO_EXTENSION);
        if (!in_array(strtolower($frontExtension), $validExtensions)) {
            echo json_encode(['success' => 'frontExtension', 'message' => 'Invalid file extension for front image']);
            exit();
        }

        if ($front['error'] !== UPLOAD_ERR_OK) {;
            echo json_encode(['success' => 'frontError', 'message' => 'File upload failed with error code ' . $front['error']]);
            exit();
        }

        $frontTmpName = $front['tmp_name'];
        if (!is_dir($dir . 'front/')) {
            mkdir($dir . 'front/', 0755, true);
        }
        $frontPath = $dir . 'front/' . $front['name'];
        $frontFolder = $dir . 'front/';
        $frontFiles = glob($frontFolder . '*');
        if (count($frontFiles) > 0) {
            $frontFile = $frontFiles[0];

            if (is_file($frontFile)) {
                unlink($frontFile);
            }
        }
        move_uploaded_file($frontTmpName, $frontPath);
    } else {
        if (!isset($_POST['frontCopy'])) {
            $frontName = NULL;
        } else {
            $frontName = $_POST['frontCopy'];
        }
    }

    $right = isset($_FILES['right']) ? $_FILES['right'] : NULL;
    $rightName = isset($right) && !empty($right['name']) ? $right['name'] : NULL;
    if ($rightName && $rightName != NULL) {
        $rightExtension = pathinfo($rightName, PATHINFO_EXTENSION);
        if (!in_array(strtolower($rightExtension), $validExtensions)) {
            echo json_encode(['success' => 'rightExtension', 'message' => 'Invalid file extension for right image']);
            exit();
        }

        if ($right['error'] !== UPLOAD_ERR_OK) {;
            echo json_encode(['success' => 'rightError', 'message' => 'File upload failed with error code ' . $right['error']]);
            exit();
        }

        $rightTmpName = $right['tmp_name'];
        if (!is_dir($dir . 'right/')) {
            mkdir($dir . 'right/', 0755, true);
        }
        $rightPath = $dir . 'right/' . $right['name'];
        $rightFolder = $dir . 'right/';
        $rightFiles = glob($rightFolder . '*');
        if (count($rightFiles) > 0) {
            $rightFile = $rightFiles[0];

            if (is_file($rightFile)) {
                unlink($rightFile);
            }
        }
        move_uploaded_file($rightTmpName, $rightPath);
    } else {
        if (!isset($_POST['rightCopy'])) {
            $rightName = NULL;
        } else {
            $rightName = $_POST['rightCopy'];
        }
    }

    $rear = isset($_FILES['rear']) ? $_FILES['rear'] : NULL;
    $rearName = isset($rear) && !empty($rear['name']) ? $rear['name'] : NULL;
    if ($rearName && $rearName != NULL) {
        $rearExtension = pathinfo($rearName, PATHINFO_EXTENSION);
        if (!in_array(strtolower($rearExtension), $validExtensions)) {
            echo json_encode(['success' => 'rearExtension', 'message' => 'Invalid file extension for rear image']);
            exit();
        }

        if ($rear['error'] !== UPLOAD_ERR_OK) {;
            echo json_encode(['success' => 'rearError', 'message' => 'File upload failed with error code ' . $rear['error']]);
            exit();
        }

        $rearTmpName = $rear['tmp_name'];
        if (!is_dir($dir . 'rear/')) {
            mkdir($dir . 'rear/', 0755, true);
        }
        $rearPath = $dir . 'rear/' . $rear['name'];
        $rearFolder = $dir . 'rear/';
        $rearFiles = glob($rearFolder . '*');
        if (count($rearFiles) > 0) {
            $rearFile = $rearFiles[0];

            if (is_file($rearFile)) {
                unlink($rearFile);
            }
        }
        move_uploaded_file($rearTmpName, $rearPath);
    } else {
        if (!isset($_POST['rearCopy'])) {
            $rearName = NULL;
        } else {
            $rearName = $_POST['rearCopy'];
        }
    }

    $left = isset($_FILES['left']) ? $_FILES['left'] : NULL;
    $leftName = isset($left) && !empty($left['name']) ? $left['name'] : NULL;
    if ($leftName && $leftName != NULL) {
        $leftExtension = pathinfo($leftName, PATHINFO_EXTENSION);
        if (!in_array(strtolower($leftExtension), $validExtensions)) {
            echo json_encode(['success' => 'leftExtension', 'message' => 'Invalid file extension for left image']);
            exit();
        }

        if ($left['error'] !== UPLOAD_ERR_OK) {;
            echo json_encode(['success' => 'leftError', 'message' => 'File upload failed with error code ' . $left['error']]);
            exit();
        }

        $leftTmpName = $left['tmp_name'];
        if (!is_dir($dir . 'left/')) {
            mkdir($dir . 'left/', 0755, true);
        }
        $leftPath = $dir . 'left/' . $left['name'];
        $leftFolder = $dir . 'left/';
        $leftFiles = glob($leftFolder . '*');
        if (count($leftFiles) > 0) {
            $leftFile = $leftFiles[0];

            if (is_file($leftFile)) {
                unlink($leftFile);
            }
        }
        move_uploaded_file($leftTmpName, $leftPath);
    } else {
        if (!isset($_POST['leftCopy'])) {
            $leftName = NULL;
        } else {
            $leftName = $_POST['leftCopy'];
        }
    }

    $landmark = NULL;
    if (isset($_FILES['landmark']) && !empty($_FILES['landmark']['name'][0])) {
        $landmarkNames = [];

        if (!is_dir($dir . 'landmark/')) {
            mkdir($dir . 'landmark/', 0755, true);
        }

        $landmarkFolder = $dir . 'landmark/';
        $landmarkFiles = glob($landmarkFolder . '*');

        foreach ($landmarkFiles as $landmarkFile) {
            if (is_file($landmarkFile)) {
                unlink($landmarkFile);
            }
        }

        foreach ($_FILES['landmark']['name'] as $key => $landmarkName) {
            if ($_FILES['landmark']['error'][$key] === UPLOAD_ERR_OK) {
                $landmarkTmpName = $_FILES['landmark']['tmp_name'][$key];  // Use $_FILES, not $landmark
                $landmarkExtension = pathinfo($landmarkName, PATHINFO_EXTENSION);

                if (!in_array(strtolower($landmarkExtension), $validExtensions)) {
                    echo json_encode(['success' => 'landmarkExtension', 'message' => 'Invalid file extension for landmark']);
                    exit();
                }

                $landmarkNames[] = $directory . 'landmark/' . $landmarkName;
                $landmarkPath = $dir . 'landmark/' . $landmarkName;
                move_uploaded_file($landmarkTmpName, $landmarkPath);
            } else {
                echo json_encode(['success' => 'landmarkError', 'message' => 'Error uploading landmark file: ' . $_FILES['landmark']['name'][$key]]);
                exit();
            }
        }

        if (!empty($landmarkNames)) {
            $landmark = implode(", ", $landmarkNames);
        }
    } else {
        if (!isset($_POST['landmarkCopy'])) {
            $landmark = NULL;
        } else {
            if (empty($_FILES['landmark']['name'][0])) {
                $landmark = $_POST['landmarkCopy'];
            }
        }
    }

    try {
        if (!empty($form_id)) {
            $getOldBranch = $conn->prepare("SELECT branch FROM drafts WHERE id = :id");
            $getOldBranch->bindParam(":id", $form_id);
            $getOldBranch->execute();

            $newSubDir = '';

            $oldBranch = $getOldBranch->fetch(PDO::FETCH_OBJ);
            if ($oldBranch) {
                if ($branch !== $oldBranch->branch) {

                    $newCounter = 1;

                    $oldSubDir = '..\\users\\' . $user_id . ' - ' . $manager . '\\' . $oldBranch->branch . '\\' . $oldBranch->branch . '_' . $newCounter . '\\';
                    $tempSubDir = '..\\users\\' . $user_id . ' - ' . $manager . '\\' . $oldBranch->branch . '\\temp_' . $oldBranch->branch . '_' . $newCounter . '\\';
                    $newSubDir = '..\\users\\' . $user_id . ' - ' . $manager . '\\' . $branch . '\\' . $branch . '_' . $newCounter . '\\';

                    if (!file_exists($oldSubDir)) {
                        file_put_contents('error_log.txt', "Error: Source directory does not exist: $oldSubDir\n", FILE_APPEND);
                    } else {
                        // Step 1: Rename to temporary name
                        if (!file_exists($tempSubDir)) {
                            rename($oldSubDir, $tempSubDir);
                        }

                        // Step 2: Ensure the destination parent directory exists but **do not create the final destination directory itself** if we're renaming
                        if (!file_exists(dirname($newSubDir))) {
                            // Only create the parent folder (not the actual directory to rename)
                            mkdir(dirname($newSubDir), 0755, true);  // This ensures the parent folder exists for the final rename
                        }

                        // Step 3: Rename the temp directory to the final directory
                        if (file_exists($tempSubDir)) {
                            sleep(1);

                            if (rename($tempSubDir, $newSubDir)) {

                                $parentDir = dirname($oldSubDir);  // This is the parent directory we might want to remove

                                if (is_dir($parentDir) && count(scandir($parentDir)) == 2) {  // Only '.' and '..' present, so it's empty
                                    rmdir($parentDir);
                                }
                            } else {
                                file_put_contents('error_log.txt', "Failed to rename temporary directory: '$tempSubDir' to '$newSubDir'\n", FILE_APPEND);
                            }
                        } else {
                            file_put_contents('error_log.txt', "Error: Temporary directory does not exist: $tempSubDir\n", FILE_APPEND);
                        }
                    }
                }
            }

            $query = "UPDATE drafts SET ";
            $bindings = [];
            $query .= "branch = :branch, ";
            $bindings[':branch'] = $branch;
            $query .= "branch_status = :branch_status, ";
            $bindings[':branch_status'] = $branch_status;
            $query .= "ownership = :ownership, ";
            $bindings[':ownership'] = $ownership;
            $query .= "mnth = :mnth, ";
            $bindings[':mnth'] = $mnth;
            $query .= "yr = :yr, ";
            $bindings[':yr'] = $yr;
            $query .= "rm_contact = :rm_contact, ";
            $bindings[':rm_contact'] = $rm_contact;
            $query .= "branch_manager = :branch_manager, ";
            $bindings[':branch_manager'] = $bm;
            $query .= "bm_contact = :bm_contact, ";
            $bindings[':bm_contact'] = $bm_contact;
            $query .= "cnc_manager = :cnc_manager, ";
            $bindings[':cnc_manager'] = !empty($cncm) ? $cncm : NULL;
            $query .= "cncm_contact = :cncm_contact, ";
            $bindings[':cncm_contact'] = $cncm_contact;
            if (!empty($warehouseman)) {
                $query .= "whsman = :whsman, ";
                $bindings[':whsman'] = $warehouseman;
            }
            $query .= "whsman_contact = :whsman_contact, ";
            $bindings[':whsman_contact'] = $whsman_contact;
            $query .= "company = :company, ";
            $bindings[':company'] = $company;
            if (!empty($prprty)) {
                $query .= "property = :property, ";
                $bindings[':property'] = $prprty;
            }
            $query .= "population = :population, ";
            $bindings[':population'] = !empty($population) ? $population : NULL;
            $query .= "household = :household, ";
            $bindings[':household'] = !empty($household) ? $household : NULL;
            $query .= "livelihood = :livelihood, ";
            $bindings[':livelihood'] = !empty($livelihood) ? $livelihood : NULL;
            $query .= "firms = :firms, ";
            $bindings[':firms'] = !empty($firms) ? $firms : NULL;
            $query .= "street = :street, ";
            $bindings[':street'] = !empty($street) ? $street : NULL;
            $query .= "bldg = :bldg, ";
            $bindings[':bldg'] = !empty($bldg) ? $bldg : NULL;
            $query .= "brgy = :brgy, ";
            $bindings[':brgy'] = !isset($_POST['brgy_code']) || empty($_POST['brgy_code']) ? NULL : $address->barangay;
            $query .= "municipality = :municipality, ";
            $bindings[':municipality'] = !isset($_POST['mncplty_code']) || empty($_POST['mncplty_code']) ? NULL :  $address->municipality;
            $query .= "province = :province, ";
            $bindings[':province'] = !isset($_POST['prov_code']) || empty($_POST['prov_code']) ? NULL : $address->province;
            $query .= "zip_code = :zip_code, ";
            $bindings[':zip_code'] = !empty($zip_code) ? $zip_code : NULL;
            $query .= "bank = :bank, ";
            $bindings[':bank'] = !empty($bank) ? $bank : NULL;
            if (!empty($distance)) {
                $query .= "distance = :distance, ";
                $bindings[':distance'] = $distance;
            }
            $query .= "telcom = :telcom, ";
            $bindings[':telcom'] = !empty($telco) ? $telco : NULL;
            $query .= "remarks = :remarks, ";
            $bindings[':remarks'] = $remarks;

            if (!empty($lot)) {
                $query .= "lot = :lot, ";
                $bindings[':lot'] = $lot;
            }
            if (!empty($frontage)) {
                $query .= "frontage = :frontage, ";
                $bindings[':frontage'] = $frontage;
            }

            if (!empty($mapName)) {
                $query .= "mapView = :mapView, ";
                if ($newSubDir) {
                    $bindings[':mapView'] = $newSubDir . 'map/' . $mapName;
                } else {
                    $bindings[':mapView'] = $directory . 'map/' . $mapName;
                }
                $bindings[':mapView'] = $directory . 'map/' . $mapName;
            }

            if (!empty($frontName)) {
                $query .= "frontView = :frontView, ";
                if ($newSubDir) {
                    $bindings[':frontView'] = $newSubDir . 'front/' . $frontName;
                } else {
                    $bindings[':frontView'] = $directory . 'front/' . $frontName;
                }
            }

            if (!empty($rightName)) {
                $query .= "rightView = :rightView, ";
                if ($newSubDir) {
                    $bindings[':rightView'] = $newSubDir . 'right/' . $rightName;
                } else {
                    $bindings[':rightView'] = $directory . 'right/' . $rightName;
                }
            }
            if (!empty($rearName)) {
                $query .= "rearView = :rearView, ";
                if ($newSubDir) {
                    $bindings[':rearView'] = $newSubDir . 'rear/' . $rearName;
                } else {
                    $bindings[':rearView'] = $directory . 'rear/' . $rearName;
                }
            }
            if (!empty($leftName)) {
                $query .= "leftView = :leftView, ";
                if ($newSubDir) {
                    $bindings[':leftView'] = $newSubDir . 'left/' . $leftName;
                } else {
                    $bindings[':leftView'] = $directory . 'left/' . $leftName;
                }
            }

            if ($newSubDir) {
                if (!empty($landmark)) {
                    $query .= "landmark = :landmark, ";
                    $bindings[':landmark'] = $newSubDir . 'landmark/' . $landmark;
                } else {
                    $query .= "landmark = :landmark, ";
                    $bindings[':landmark'] = $newSubDir . 'landmark/' . $landmark;
                }
            } else {
                if (!empty($landmark)) {
                    $query .= "landmark = :landmark, ";
                    $bindings[':landmark'] = $landmark;
                } else {
                    $query .= "landmark = :landmark, ";
                    $bindings[':landmark'] = isset($_POST['landmarkCopy']) && !empty($_POST['landmarkCopy']) ? $directory . 'landmark/' . $landmark : $landmark;
                }
            }

            $query .= "modified = SYSDATETIME() ";
            $query = rtrim($query, ", ");
            $query .= " WHERE id = :id AND user_id = :user_id";

            $bindings[':id'] = $form_id;
            $bindings[':user_id'] = $user_id;
            try {
                $update = $conn->prepare($query);
                $result = $update->execute($bindings);

                if ($result) {
                    actLog($deviceInfo, $manager, 'UPDATED A DRAFT (' . $branch . ')');
                    echo json_encode(['success' => 'saved', 'message' => 'Draft saved successfully!']);
                } else {
                    echo json_encode(['error' => 'Database update failed']);
                }
            } catch (PDOException $e) {
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
                errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
            }
            exit();
        } else {

            $draft = $conn->prepare("
                INSERT INTO drafts (user_id, manager, branch, branch_status, 
                area, ownership, mnth, yr, regional_manager, rm_contact, branch_manager, 
                bm_contact, cnc_manager, cncm_contact, whsman, whsman_contact, company, property, population, household, livelihood, firms, street, 
                bldg, brgy, municipality, province, zip_code, bank, distance, telcom, remarks, lot, 
                frontage, mapView, frontView, rightView, rearView, leftView, landmark, removed, isProposal, created, modified) 
                VALUES 
                (:user_id, :manager, :branch, :branch_status, :area, :ownership, :mnth, :yr, :regional_manager, :rm_contact, :branch_manager, 
                :bm_contact, :cnc_manager, :cncm_contact, :whsman, :whsman_contact, :company, :property, :population, :household, :livelihood, :firms, :street, 
                :bldg, :brgy, :municipality, :province, :zip_code, :bank, :distance, :telcom, :remarks, :lot, 
                :frontage, :mapView, :frontView, :rightView, :rearView, :leftView, :landmark, 0, 0, SYSDATETIME(), SYSDATETIME())");

            $draft->bindParam(":user_id", $user_id, PDO::PARAM_INT);
            $draft->bindParam(":manager", $manager, PDO::PARAM_STR);
            $draft->bindParam(":branch", $branch, PDO::PARAM_STR);
            $draft->bindParam(":branch_status", $branch_status, PDO::PARAM_STR);
            $draft->bindParam(":area", $region, PDO::PARAM_STR);
            $draft->bindParam(":ownership", $ownership, PDO::PARAM_STR);
            $draft->bindParam(":mnth", $mnth, PDO::PARAM_STR);
            $draft->bindParam(":yr", $yr, PDO::PARAM_STR);
            $draft->bindParam(":regional_manager", $rm, PDO::PARAM_STR);
            $draft->bindParam(":rm_contact", $rm_contact, PDO::PARAM_STR);
            $draft->bindParam(":branch_manager", $bm, PDO::PARAM_STR);
            $draft->bindParam(":bm_contact", $bm_contact, PDO::PARAM_STR);
            $draft->bindParam(":cnc_manager", $cncm, PDO::PARAM_STR);
            $draft->bindParam(":cncm_contact", $cncm_contact, PDO::PARAM_STR);
            $draft->bindParam(":whsman", $warehouseman, PDO::PARAM_STR);
            $draft->bindParam(":whsman_contact", $whsman_contact, PDO::PARAM_STR);
            $draft->bindParam(":company", $company, PDO::PARAM_STR);
            $draft->bindParam(":property", $prprty, PDO::PARAM_STR);
            $draft->bindParam(":population", $population, PDO::PARAM_STR);
            $draft->bindParam(":household", $household, PDO::PARAM_STR);
            $draft->bindParam(":livelihood", $livelihood, PDO::PARAM_STR);
            $draft->bindParam(":firms", $firms, PDO::PARAM_STR);
            $draft->bindParam(":street", $street, PDO::PARAM_STR);
            $draft->bindParam(":bldg", $bldg, PDO::PARAM_STR);
            $draft->bindParam(":brgy", $address->barangay, PDO::PARAM_STR);
            $draft->bindParam(":municipality", $address->municipality, PDO::PARAM_STR);
            $draft->bindParam(":province", $address->province, PDO::PARAM_STR);
            $draft->bindParam(":zip_code", $zip_code, PDO::PARAM_STR);
            $draft->bindParam(":bank", $bank, PDO::PARAM_STR);
            $draft->bindParam(":distance", $distance, PDO::PARAM_INT);
            $draft->bindParam(":telcom", $telco, PDO::PARAM_STR);
            $draft->bindParam(":remarks", $remarks, PDO::PARAM_STR);
            $draft->bindParam(":lot", $lot, PDO::PARAM_STR);
            $draft->bindParam(":frontage", $frontage, PDO::PARAM_STR);
            $draft->bindValue(":mapView", isset($mapName) ? $directory . 'map/' . $mapName : null, PDO::PARAM_STR);
            $draft->bindValue(":frontView", isset($frontName) ? $directory . 'front/' . $frontName : null, PDO::PARAM_STR);
            $draft->bindValue(":rightView", isset($rightName) ? $directory . 'right/' . $rightName : null, PDO::PARAM_STR);
            $draft->bindValue(":rearView", isset($rearName) ? $directory . 'rear/' . $rearName : null, PDO::PARAM_STR);
            $draft->bindValue(":leftView", isset($leftName) ? $directory . 'left/' . $leftName : null, PDO::PARAM_STR);
            $draft->bindValue(":landmark", isset($landmark) ? $landmark : null, PDO::PARAM_STR);

            if ($draft->execute()) {
                try {
                    if ($mapName) {
                        $mapSubDir = $dir . '/map/';
                        if (!file_exists($mapSubDir)) {
                            mkdir($mapSubDir);
                        }
                        $mapPath = $mapSubDir . '/' . basename($map['name']);
                        move_uploaded_file($map['tmp_name'], $mapPath);
                    }
                    if ($frontName) {
                        $frontSubDir = $dir . '/front/';
                        if (!file_exists($frontSubDir)) {
                            mkdir($frontSubDir);
                        }
                        $frontPath = $frontSubDir . '/' . basename($front['name']);
                        move_uploaded_file($front['tmp_name'], $frontPath);
                    }
                    if ($rightName) {
                        $rightSubDir = $dir . '/right/';
                        if (!file_exists($rightSubDir)) {
                            mkdir($rightSubDir);
                        }
                        $rightPath = $rightSubDir . '/' . basename($right['name']);
                        move_uploaded_file($right['tmp_name'], $rightPath);
                    }
                    if ($rearName) {
                        $rearSubDir = $dir . '/rear/';
                        if (!file_exists($rearSubDir)) {
                            mkdir($rearSubDir);
                        }
                        $rearPath = $rearSubDir . '/' . basename($rear['name']);
                        move_uploaded_file($rear['tmp_name'], $rearPath);
                    }
                    if ($leftName) {
                        $leftSubDir = $dir . '/left/';
                        if (!file_exists($leftSubDir)) {
                            mkdir($leftSubDir);
                        }
                        $leftPath = $leftSubDir . '/' . basename($left['name']);
                        move_uploaded_file($left['tmp_name'], $leftPath);
                    }
                    if (!empty($landmarkNames)) {
                        $landmarkSubDir = $dir . '/landmark/';
                        if (!file_exists($landmarkSubDir)) {
                            mkdir($landmarkSubDir, 0777, true);
                        }
                        if (is_array($_FILES['landmark']['name'])) {
                            for ($i = 0; $i < count($_FILES['landmark']['name']); $i++) {
                                $landmarkPath = $landmarkSubDir . '/' . basename($_FILES['landmark']['name'][$i]);
                                $tmpLandmark = $_FILES['landmark']['tmp_name'][$i];
                                move_uploaded_file($tmpLandmark, $landmarkPath);
                            }
                        }
                    }
                } catch (PDOException $e) {
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                    exit();
                }

                actLog($deviceInfo, $manager, 'CREATED A DRAFT (' . $branch . ')');
                echo json_encode(['success' => 'saved', 'message' => 'Draft saved successfully']);
            } else {
                echo json_encode(['success' => 'failed', 'message' => 'Failed to execute!']);
            }
        }
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        echo json_encode(["success" => "failed", "message" => $e->getMessage()]);
        exit();
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}
