<?php

function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
    echo json_encode(['success' => 'failed', 'message' => $errstr]);
}

set_error_handler("errorHandler");

$servername = "192.168.101.68";
$db = "BPHUB_TEST";
$username = "sa";
$password = "SB1Admin";

function server($prv, $mncplty, $brgy)
{
    $serverName = "192.168.101.75";
    $server_password = "SB1Admin";
    $server_options =
        array(
            PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        );

    try {
        $server = new PDO("sqlsrv:server=$serverName;database=IAP_System;TrustServerCertificate=true", "sa", $server_password, $server_options);
        $server->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        die("Connection failed: " . $e->getMessage());
    }

    if ($brgy == NULL) {
        $barangay = NULL;
    } else {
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

    if ($mncplty == NULL) {
        $municipality = NULL;
    } else {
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

    if ($prv == NULL) {
        $province = NULL;
    } else {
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
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $manager = $_POST['manager'];
    $user_id = $_POST['user_id'];
    $branch = isset($_POST['warehouse']) ? $_POST['warehouse'] : (isset($_POST['transferBranch']) ? $_POST['transferBranch'] : (isset($_POST['branch']) ? $_POST['branch'] : ''));
    $warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
    $warehouseLists->execute();
    $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

    // VALIDATE BRANCH
    $checkBranch = $conn->prepare("SELECT branch FROM form WHERE branch = :branch AND status != 'Rejected'");
    $checkBranch->bindParam(":branch", $branch);
    $checkBranch->execute();

    $countBranch = $checkBranch->fetchAll(PDO::FETCH_OBJ);

    foreach ($countBranch as $doubleBranch) {
        $existingBranch = $doubleBranch->branch;

        if ($branch == $existingBranch) {
            echo json_encode(['success' => 'exists', 'message' => 'Branch name already exists']);
            return;
        }
    }

    $checkDraft = $conn->prepare("SELECT branch FROM drafts WHERE branch = :branch AND user_id = :user_id AND removed = 0");
    $checkDraft->bindParam(":branch", $branch);
    $checkDraft->bindParam(":user_id", $user_id);
    $checkDraft->execute();

    $fetchDraft = $checkDraft->fetchColumn();

    if ($fetchDraft) {
        echo json_encode(['success' => 'exists', 'message' => $fetchDraft . ' already exists.']);
        return;
    }

    $branch_status = isset($_POST['branch_status']) ? $_POST['branch_status'] : NULL;
    $region = $_POST['area'];
    $ownership = isset($_POST['ownership']) ? $_POST['ownership'] : NULL;
    $mnth = isset($_POST['mnth']) ? $_POST['mnth'] : NULL;
    $yr = isset($_POST['yr']) ? $_POST['yr'] : NULL;
    $rm = isset($_POST['rm']) ? $_POST['rm'] : NULL;
    $rm_contact = isset($_POST['rm_contact']) && trim($_POST['rm_contact']) != '' ? $_POST['rm_contact'] : NULL;
    $bm = isset($_POST['bm']) && trim($_POST['bm']) != '' ? $_POST['bm'] : NULL;
    $bm_contact = isset($_POST['bm_contact']) && trim($_POST['bm_contact']) ? $_POST['bm_contact'] : NULL;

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
    $population = isset($_POST['population']) && $_POST['population'] !== NULL ? $_POST['population'] : NULL;
    $livelihood = isset($_POST['livelihood']) && $_POST['livelihood'] !== NULL ? $_POST['livelihood'] : NULL;


    if (isset($_POST['firms'])) {
        if (!empty($_POST['firms'])) {
            $firms = $_POST['firms'];
            $firms = implode(", ", $firms);
        } else {
            $firms = NULL;
        }
    } else {
        $distance = NULL;
    }

    // if (isset($_POST['others'])) {
    //     $firms[] = $_POST['others'];
    // }
    $street = empty(trim($_POST['st'])) ? NULL : $_POST['st'];
    $bldg = isset($_POST['bldg']) && !empty($_POST['bldg']) ? $_POST['bldg'] : NULL;

    $barangay = isset($_POST['brgy_code']) && !empty($_POST['brgy_code']) ? $_POST['brgy_code'] : NULL;
    $municipality = isset($_POST['mncplty_code']) && !empty($_POST['mncplty_code']) ? $_POST['mncplty_code'] : NULL;
    $province = isset($_POST['prov_code']) && !empty($_POST['prov_code']) ? $_POST['prov_code'] : NULL;

    $address = server($province, $municipality, $barangay);
    $zip_code = isset($_POST['zip']) && !empty($_POST['zip']) ? $_POST['zip'] : NULL;

    if (isset($_POST['bank'])) {
        if (!empty($_POST['bank'])) {
            $bank = implode(", ", $_POST['bank']);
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
                $distance = implode(", ", $distance);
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
            $telco = implode(", ", $_POST['telco']);
        } else {
            $telco = NULL;
        }
    } else {
        $telco = NULL;
    }

    $remarks = isset($_POST['remarks']) && !empty($_POST['remarks']) ? $_POST['remarks'] : NULL;
    $lot = $_POST['lot'];
    $frontage = $_POST['frontage'];
    $map = isset($_FILES['map']) && !empty($_FILES['map']) ? $_FILES['map'] : NULL;
    $mapName = isset($map) && !empty($map['name']) ? $map['name'] : NULL;
    $front = isset($_FILES['front']) && !empty($_FILES['front']) ? $_FILES['front'] : NULL;
    $frontName = isset($front) && !empty($front['name']) ? $front['name'] : NULL;
    $right = isset($_FILES['right']) && !empty($_FILES['right']) ? $_FILES['right'] : NULL;
    $rightName = isset($right) && !empty($right['name']) ? $right['name'] : NULL;
    $rear = isset($_FILES['rear']) && !empty($_FILES['rear']) ? $_FILES['rear'] : NULL;
    $rearName = isset($rear) && !empty($rear['name']) ? $rear['name'] : NULL;
    $left = isset($_FILES['left']) && !empty($_FILES['left']) ? $_FILES['left'] : NULL;
    $leftName = isset($left) && !empty($left['name']) ? $left['name'] : NULL;

    // Check if 'landmark' files are uploaded
    if (isset($_FILES['landmark']) && !empty($_FILES['landmark']['name'][0])) {
        $landmarkNames = [];

        // Loop through all the uploaded files
        foreach ($_FILES['landmark']['name'] as $key => $landmarkName) {
            if ($_FILES['landmark']['error'][$key] == 0) {
                // Add file name to the array
                $landmarkNames[] = $landmarkName;
            }
        }

        if (!empty($landmarkNames)) {
            $landmark = implode(", ", $landmarkNames);
        } else {
            $landmark = NULL;
        }
    } else {
        $landmark = NULL;
    }

    try {
        $draft = $conn->prepare("
            INSERT INTO drafts (user_id, manager, branch, branch_status, 
            area, ownership, mnth, yr, regional_manager, rm_contact, branch_manager, 
            bm_contact, cnc_manager, cncm_contact, whsman, whsman_contact, company, property, population, livelihood, firms, street, 
            bldg, brgy, municipality, province, zip_code, bank, distance, telcom, remarks, lot, 
            frontage, mapView, frontView, rightView, rearView, leftView, landmark, removed, created, modified) 
            VALUES 
            (:user_id, :manager, :branch, :branch_status, :area, :ownership, :mnth, :yr, :regional_manager, :rm_contact, :branch_manager, 
            :bm_contact, :cnc_manager, :cncm_contact, :whsman, :whsman_contact, :company, :property, :population, :livelihood, :firms, :street, 
            :bldg, :brgy, :municipality, :province, :zip_code, :bank, :distance, :telcom, :remarks, :lot, 
            :frontage, :mapView, :frontView, :rightView, :rearView, :leftView, :landmark, 0, SYSDATETIME(), SYSDATETIME())");

        $draft->bindParam(":user_id", $user_id);
        $draft->bindParam(":manager", $manager);
        $draft->bindParam(":branch", $branch);
        $draft->bindParam(":branch_status", $branch_status);
        $draft->bindParam(":area", $region);
        $draft->bindParam(":ownership", $ownership);
        $draft->bindParam(":mnth", $mnth);
        $draft->bindParam(":yr", $yr);
        $draft->bindParam(":regional_manager", $rm);
        $draft->bindParam(":rm_contact", $rm_contact);
        $draft->bindParam(":branch_manager", $bm);
        $draft->bindParam(":bm_contact", $bm_contact);
        $draft->bindParam(":cnc_manager", $cncm);
        $draft->bindParam(":cncm_contact", $cncm_contact);
        $draft->bindParam(":whsman", $warehouseman);
        $draft->bindParam(":whsman_contact", $whsman_contact);
        $draft->bindParam(":company", $company);
        $draft->bindParam(":property", $prprty);
        $draft->bindParam(":population", $population);
        $draft->bindParam(":livelihood", $livelihood);
        $draft->bindParam(":firms", $firms);
        $draft->bindParam(":street", $street);
        $draft->bindParam(":bldg", $bldg);
        $draft->bindParam(":brgy", $address->barangay);
        $draft->bindParam(":municipality", $address->municipality);
        $draft->bindParam(":province", $address->province);
        $draft->bindParam(":zip_code", $zip_code);
        $draft->bindParam(":bank", $bank);
        $draft->bindParam(":distance", $distance);
        $draft->bindParam(":telcom", $telco);
        $draft->bindParam(":remarks", $remarks);
        $draft->bindParam(":lot", $lot);
        $draft->bindParam(":frontage", $frontage);
        $draft->bindParam(":mapView", $mapName);
        $draft->bindParam(":frontView", $frontName);
        $draft->bindParam(":rightView", $rightName);
        $draft->bindParam(":rearView", $rearName);
        $draft->bindParam(":leftView", $leftName);
        $draft->bindParam(":landmark", $landmark);

        header("Cache-Control: no-cache, no-store, must-revalidate");
        header("Pragma: no-cache");
        header("Expires: 0");

        header('Content-Type: application/json');

        if ($draft->execute()) {

            $root = '../users/';
            $dir = $root . $user_id . ' - ' . $manager . '/' . $user_id . ' - ' . $branch . '/';
            $mainDir = rtrim($dir, '/');
            if (!file_exists($mainDir)) {
                if ($mapName || $frontName || $rightName || $rearName || $leftName) {
                    mkdir($mainDir, 0755, true);
                }
            }

            try {
                // FILE HANDLER
                if ($mapName) {
                    $mapSubDir = $mainDir . '/map/';
                    if (!file_exists($mapSubDir)) {
                        mkdir($mapSubDir);
                    }
                    $mapPath = $mapSubDir . '/' . basename($map['name']);
                    move_uploaded_file($map['tmp_name'], $mapPath);
                }
                if ($frontName) {
                    $frontSubDir = $mainDir . '/front/';
                    if (!file_exists($frontSubDir)) {
                        mkdir($frontSubDir);
                    }
                    $frontPath = $frontSubDir . '/' . basename($front['name']);
                    move_uploaded_file($front['tmp_name'], $frontPath);
                }
                if ($rightName) {
                    $rightSubDir = $mainDir . '/right/';
                    if (!file_exists($rightSubDir)) {
                        mkdir($rightSubDir);
                    }
                    $rightPath = $rightSubDir . '/' . basename($right['name']);
                    move_uploaded_file($right['tmp_name'], $rightPath);
                }
                if ($rearName) {
                    $rearSubDir = $mainDir . '/rear/';
                    if (!file_exists($rearSubDir)) {
                        mkdir($rearSubDir);
                    }
                    $rearPath = $rearSubDir . '/' . basename($rear['name']);
                    move_uploaded_file($rear['tmp_name'], $rearPath);
                }
                if ($leftName) {
                    $leftSubDir = $mainDir . '/left/';
                    if (!file_exists($leftSubDir)) {
                        mkdir($leftSubDir);
                    }
                    $leftPath = $leftSubDir . '/' . basename($left['name']);
                    move_uploaded_file($left['tmp_name'], $leftPath);
                }
                if (!empty($landmarkNames)) {
                    $landmarkSubDir = $mainDir . '/landmark/';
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

            echo json_encode(['success' => 'saved', 'message' => 'Draft saved successfully!']);
        } else {
            echo json_encode(['success' => 'failed', 'message' => 'Failed to execute!']);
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
