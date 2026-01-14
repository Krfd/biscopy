<?php

include("config.php");
include("servers/server.php");

$key = bin2hex(random_bytes(128));
$token = hash_hmac('sha256', 'For updating form', $key);

function backToPage()
{
?>
    <script>
        history.back();
    </script>
    <?php
    exit();
}

function persistBanks($conn, $user_id, $bank, $distance)
{
    $tempBanks = $conn->prepare("SELECT temp_banks, temp_distance FROM temp_payment WHERE user_id = :user_id");
    $tempBanks->bindParam(":user_id", $user_id);
    $tempBanks->execute();

    $fetchTempBanks = $tempBanks->fetchAll(PDO::FETCH_OBJ);

    if (count($fetchTempBanks) >= 1) {
        $updateTmpBanks = $conn->prepare("UPDATE temp_payment SET temp_banks = :temp_banks, temp_distance = :temp_distance WHERE user_id = :user_id");
        $updateTmpBanks->bindParam(":temp_banks", $bank);
        $updateTmpBanks->bindParam(":temp_distance", $distance);
        $updateTmpBanks->bindParam(":user_id", $user_id);
        $updateTmpBanks->execute();
    } else {
        $insertTmpBanks = $conn->prepare("INSERT INTO temp_payment (user_id, temp_banks, temp_distance) VALUES (:user_id, :temp_banks, :temp_distance)");
        $insertTmpBanks->bindParam(":user_id", $user_id);
        $insertTmpBanks->bindParam(":temp_banks", $bank);
        $insertTmpBanks->bindParam(":temp_distance", $distance);
        $insertTmpBanks->execute();
    }

    backToPage();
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
$form_processing = false;
// UPDATE FORM
if (isset($_POST['updateForm'])) {
    $currentFormId = $_POST['id'];
    $manager = htmlspecialchars($_POST['username']);
    $user_id = htmlspecialchars($_POST['user_id']);
    $branch = isset($_POST['warehouse']) ? htmlspecialchars($_POST['warehouse']) : (isset($_POST['transferBranch']) ? $_POST['transferBranch'] : $_POST['branch']);
    $branch_status = htmlspecialchars($_POST['branch_status']);
    $area = $_POST['area'];
    $ownership = htmlspecialchars($_POST['ownership']);
    $mnth = htmlspecialchars($_POST['mnth']);
    $yr = htmlspecialchars($_POST['yr']);

    if (isset($_POST['population'])) {
        $population = htmlspecialchars($_POST['population']);
    } else {
        $population = "";
    }

    if (isset($_POST['household'])) {
        $household = $_POST['household'];
    } else {
        $household = "";
    }

    if (isset($_POST['livelihood'])) {
        $livelihood = htmlspecialchars($_POST['livelihood']);
    } else {
        $livelihood = "";
    }

    if (isset($_POST['firms']) && !empty($_POST['firms'])) {
        $firms = $_POST['firms'];
        $countFirms = count($firms);

        for ($i = 0; $i < $countFirms; $i++) {
            if (empty($firms[$i])) {
                continue;
            }
            $selectedFirms[] = $firms[$i];
        }
        if (isset($selectedFirms)) {
            $firm = implode(",", $selectedFirms);
        } else {
            $firm = "";
        }
    } else {
        $firm = "";
    }

    try {
        $prov = $_POST['prov_code'];
        $mun = $_POST['mncplty_code'];
        $br = $_POST['brgy_code'];

        if (isset($_POST['bank']) && !empty($_POST['bank'])) {
            $stat_bank = $_POST['bank'];
            $countBank = count($stat_bank);

            for ($j = 0; $j < $countBank; $j++) {
                if (isset($stat_bank[$j]) && ($stat_bank[$j] == "" || empty($stat_bank[$j]))) {
                    continue;
                }
            }
            $bank = implode(",", $stat_bank);
        } else {
            $bank = '';
        }

        if (isset($_POST['distance'])) {
            $dist = [];
            if (empty($_POST['distance'])) {
                $distance = '';
            } else {
                $selectedDistance = $_POST['distance'];
                $countDistance = count($selectedDistance);
                for ($k = 0; $k < $countDistance; $k++) {
                    if ($selectedDistance[$k] == "" || empty($selectedDistance[$k])) {
                        continue;
                    }
                    $dist[] = $selectedDistance[$k];
                }
                $distance = implode(",", $dist);
            }
        } else {
            $distance = '';
        }

        if ($branch_status == "New Branch") {
            // $query = $conn->prepare("SELECT DISTINCT branch FROM branches WHERE isWarehouse = 0");
            $query = $conn->prepare("SELECT [branch] FROM [WH_SEQUENCE].dbo.WH_INFO WHERE LEN(HUB) >= 4 AND ((WHTYPE <> 'M' OR WHTYPE IS NULL) OR (WHTYPE = 'M' AND LEN(HUB) = 4 AND HUB != 'NWC1')) AND branch != 'OTON'");
            $query->execute();
            $fetchBranchLists = $query->fetchAll(PDO::FETCH_OBJ);

            if ($fetchBranchLists) {
                foreach ($fetchBranchLists as $branchName) {
                    if ($branch == $branchName->branch) {
                        $_SESSION['exists'] = "exists";
                        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                    }
                }
            }
        }

        if ($branch_status == "Warehouse") {
            $query = $conn->prepare("SELECT [branch] FROM [WH_SEQUENCE].dbo.WH_INFO WHERE WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1')");
            $query->execute();
            $fetchBranchLists = $query->fetchAll(PDO::FETCH_OBJ);

            if ($fetchBranchLists) {
                foreach ($fetchBranchLists as $branchName) {
                    if ($branch == $branchName->branch) {
                        $_SESSION['exists'] = "exists";
                        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                    }
                }
            }
        }

        $checkMonth = $conn->prepare("SELECT month_num, target_year FROM target_date WHERE region = :region AND removed = 0");
        $checkMonth->bindParam(":region", $area, PDO::PARAM_STR);
        $checkMonth->execute();

        $fetchTargets = $checkMonth->fetchAll(PDO::FETCH_OBJ);
        if ($fetchTargets) {
            $target_Month = (int)$fetchTargets[0]->month_num;
            $targetYear = (int)$fetchTargets[0]->target_year;

            $currentDate = new DateTime(date('Y-m-01'));
            $currentDate->modify("+$target_Month months");

            $targetMonth = (int)$currentDate->format('n');
            $targetYear = (int)$currentDate->format('Y');

            $inputDate = DateTime::createFromFormat('F Y', $mnth . ' ' . $yr);

            if ($inputDate <= $currentDate) {
                $_SESSION['shortMonth'] = "invalid month";
                insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
            }
        } else {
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

            $currentMonth = date("F");

            $monthNumber = monthToNumber($mnth);
            $currentMonthNumber = monthToNumber($currentMonth);

            if ($yr < date('Y')) {
                $_SESSION['year'] = "year";
                insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
            } else {
                if ($monthNumber < $currentMonthNumber && $yr < date('Y')) {
                    $_SESSION['month'] = "month";
                    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                }
            }
        }

        $checkBranchName = $conn->prepare("SELECT branch FROM drafts WHERE branch = :branch AND branch_status = :branch_status AND isProposal = 1 AND user_id != :user_id");
        $checkBranchName->bindParam(":branch", $branch);
        $checkBranchName->bindParam(":branch_status", $branch_status);
        $checkBranchName->bindParam(":user_id", $user_id);
        $checkBranchName->execute();

        $fetchCheckBranchName = $checkBranchName->fetchAll(PDO::FETCH_OBJ);

        if (count($fetchCheckBranchName) >= 1) {
            $_SESSION['exists'] = "exists";
            insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
        }

        $rm = htmlspecialchars($_POST['rm']);
        $rm_contact = htmlspecialchars($_POST['rm_contact']);
        if (isset($_POST['bm'])) {
            $bm = htmlspecialchars($_POST['bm']);
        } else {
            $bm = "";
        }
        if (isset($_POST['bm_contact'])) {
            $bm_contact = htmlspecialchars($_POST['bm_contact']);
        } else {
            $bm_contact = "";
        }

        $warehouseLists = $conn->prepare("SELECT [branch], region FROM [WH_SEQUENCE].dbo.WH_INFO WHERE WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1')");
        $warehouseLists->execute();
        $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

        if (isset($_POST['cncm'])) {
            if ($branch_status == "Warehouse") {
                $cncm = "";
                $warehouseman = htmlspecialchars($_POST['cncm']);
            } elseif ($branch_status == "Transfer" && in_array($branch, $warehouses)) {
                $cncm = "";
                $warehouseman = htmlspecialchars($_POST['cncm']);
            } else {
                $cncm = htmlspecialchars($_POST['cncm']);
                $warehouseman = "";
            }
        } else {
            $cncm = "";
            $warehouseman = "";
        }

        $cncm_contact = htmlspecialchars($_POST['cncm_contact']);

        if (isset($_POST['cncm_contact'])) {
            if ($branch_status == "Warehouse") {
                $cncm_contact = "";
                $warehouseman_contact = htmlspecialchars($_POST['cncm_contact']);
            } elseif ($branch_status == "Transfer" && in_array($branch, $warehouses)) {
                $cncm_contact = "";
                $warehouseman_contact = htmlspecialchars($_POST['cncm_contact']);
            } else {
                $warehouseman_contact = "";
                $cncm_contact = htmlspecialchars($_POST['cncm_contact']);
            }
        } else {
            $cncm_contact = "";
            $warehouseman_contact = "";
        }

        if (isset($_POST['company'])) {
            $company = $_POST['company'];
            if ($company == '' || empty($company)) {
                $company = "";
            }
        }
        if (isset($_POST['prprty'])) {
            $prprty = $_POST['prprty'];
            if ($prprty == '' || empty($prprty)) {
                $prprty = "";
            }
        }
        $st = htmlspecialchars($_POST['st']);
        $bldg = htmlspecialchars($_POST['bldg']);

        $prv = htmlspecialchars($_POST['prov_code']);
        $mncplty = htmlspecialchars($_POST['mncplty_code']);
        $brgy = htmlspecialchars($_POST['brgy_code']);

        $chooseProvince = $server->prepare("SELECT Name FROM PHR1 WHERE Code = :code");
        $chooseProvince->bindParam(":code", $prv);
        $chooseProvince->execute();

        $fetchPrv = $chooseProvince->fetchAll(PDO::FETCH_OBJ);

        if ($fetchPrv) {
            foreach ($fetchPrv as $provi) {
                $provi = $provi->Name;
            }
        }

        $chooseMncplty = $server->prepare("SELECT Code, Name FROM PHR2 WHERE Code = :code");
        $chooseMncplty->bindParam(":code", $mncplty);
        $chooseMncplty->execute();

        $fetchMnc = $chooseMncplty->fetchAll(PDO::FETCH_OBJ);

        if ($fetchMnc) {
            foreach ($fetchMnc as $chosenMnc) {
                $mncpl = $chosenMnc->Name;
                $mncpl_code = $chosenMnc->Code;

                $_SESSION['municipality'] = $mncpl;
                $_SESSION['mnc_code'] = $mncpl_code;
            }
        }

        $chooseBrgy = $server->prepare("SELECT Code, Name FROM PHR3 WHERE Code = :code");
        $chooseBrgy->bindParam(":code", $brgy);
        $chooseBrgy->execute();

        $fetchBrgy = $chooseBrgy->fetchAll(PDO::FETCH_OBJ);

        if ($fetchBrgy) {
            foreach ($fetchBrgy as $chosenBrgy) {
                $barngy = $chosenBrgy->Name;
                $barngy_code = $chosenBrgy->Code;
                $_SESSION['brgy'] = $barngy;
                $_SESSION['brgy_code'] = $barngy_code;
            }
        }

        $zip = htmlspecialchars($_POST['zip']);

        $telecommunication = [];

        if (isset($_POST['telco']) && !empty($_POST['telco'])) {
            $selectedTelco = $_POST['telco'];
            $countTelco = count($selectedTelco);

            for ($l = 0; $l < $countTelco; $l++) {
                if (empty($selectedTelco[$l])) {
                    continue;
                }
                $telecommunication[] = $selectedTelco[$l];
            }

            $telcom = implode(",", $telecommunication);
        } else {
            $telcom = '';
        }

        $remarks = $_POST['remarks'];
        $lot = htmlspecialchars($_POST['lot']);
        $frontage = htmlspecialchars($_POST['frontage']);

        $checkArea = $conn->prepare("SELECT lot, frontage, region FROM area WHERE region = :region");
        $checkArea->bindParam(":region", $area);
        $checkArea->execute();

        $fetchArea = $checkArea->fetchAll(PDO::FETCH_OBJ);

        if ($ownership == 'Company Owned') {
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
            } else {
                if ($lot < 500) {
                    $_SESSION['lot'] = "lot";
                    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                }
                if ($frontage < 20) {
                    $_SESSION['frontage'] = "frontage";
                    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                }
            }
        }

        if (isset($_FILES['landmark']['name'])) {
            $counterLandmark = count($_FILES['landmark']['name']);

            if ($counterLandmark > 3) {
                $_SESSION['quantity'] = "quantity";
                insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
            }
        }

        $query = $conn->prepare("SELECT branch, mapView, frontView, rightView, rearView, leftView, landmark FROM drafts WHERE id = :id AND removed = 0");
        $query->bindParam(":id", $currentFormId);
        $query->execute();

        $rows = $query->fetchAll(PDO::FETCH_OBJ);

        // CONTAINER OF EACH UPDATED IMAGES
        $container = array();

        // FILE FORMAT
        $allowed = array('jpg', 'jpeg', 'png');

        if (is_string($_FILES['map']) && $_FILES['map']['size'] > 0) {
            if (isset($_FILES['map']['name'])) {
                if ($_FILES['map']['name'] != "") {
                    $map = $_FILES['map']['name'];
                    $mapTmpName = $_FILES['map']['tmp_name'];
                    $mapExt = pathinfo($map, PATHINFO_EXTENSION);

                    if (!in_array($mapExt, $allowed)) {
                        $_SESSION['invalid'] = "invalid";
                        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                    }
                }
            }
        }
        if (is_string($_FILES['front']) && $_FILES['front']['size'] > 0) {
            if (isset($_FILES['front']['name'])) {
                if ($_FILES['front']['name'] != "") {
                    $front = $_FILES['front']['name'];
                    $frontTmpName = $_FILES['front']['tmp_name'];
                    $frontExt = pathinfo($front, PATHINFO_EXTENSION);

                    if (!in_array($frontExt, $allowed)) {
                        $_SESSION['invalid'] = "invalid";
                        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                    }
                }
            }
        }
        if (is_string($_FILES['right']) && $_FILES['right']['size'] > 0) {
            if (isset($_FILES['right']['name'])) {
                if ($_FILES['right']['name'] != "") {
                    $right = $_FILES['right']['name'];
                    $rightTmpName = $_FILES['right']['tmp_name'];
                    $rightExt = pathinfo($right, PATHINFO_EXTENSION);

                    if (!in_array($rightExt, $allowed)) {
                        $_SESSION['invalid'] = "invalid";
                        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                    }
                }
            }
        }
        if (is_string($_FILES['rear']) && $_FILES['rear']['size'] > 0) {
            if (isset($_FILES['rear']['name'])) {
                if ($_FILES['rear']['name'] != "") {
                    $rear = $_FILES['rear']['name'];
                    $rearTmpName = $_FILES['rear']['tmp_name'];
                    $rearExt = pathinfo($rear, PATHINFO_EXTENSION);

                    if (!in_array($rearExt, $allowed)) {
                        $_SESSION['invalid'] = "invalid";
                        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                    }
                }
            }
        }

        if (is_string($_FILES['left']) && $_FILES['left']['size'] > 0) {

            if (isset($_FILES['left']['name'])) {
                if ($_FILES['left']['name'] != "") {
                    $left = $_FILES['left']['name'];
                    $leftTmpName = $_FILES['left']['tmp_name'];
                    $leftExt = pathinfo($left, PATHINFO_EXTENSION);

                    if (!in_array($leftExt, $allowed)) {
                        $_SESSION['invalid'] = "invalid";
                        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                    }
                }
            }
        }

        if (isset($_FILES['landmark']['name'][0])) {
            if ($_FILES['landmark']['name'][0] != "") {
                for ($j = 0; $j < count($_FILES['landmark']['tmp_name']); $j++) {
                    $landmark = $_FILES['landmark']['name'][$j];
                    $marks = pathinfo($landmark, PATHINFO_EXTENSION);
                    if (!in_array($marks, $allowed)) {
                        $_SESSION['invalid'] = "invalid";
                        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                    }
                }
            }
        }
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }

    $userBranches = $conn->prepare("SELECT branch FROM drafts WHERE user_id = :user_id AND removed = 0");
    $userBranches->bindParam(":user_id", $user_id);
    $userBranches->execute();

    $branches = $userBranches->fetchAll(PDO::FETCH_OBJ);

    // CHECK BRANCH
    $checkBranchCount = $conn->prepare("SELECT COUNT(branch) FROM drafts WHERE branch = :branch AND user_id = :user_id AND id != :id AND removed = 0");
    $checkBranchCount->bindParam(":branch", $branch);
    $checkBranchCount->bindParam(":user_id", $user_id);
    $checkBranchCount->bindParam(":id", $currentFormId);
    $checkBranchCount->execute();
    $doubleBranch = $checkBranchCount->fetchColumn();

    if ($doubleBranch > 1) {
        $_SESSION['exists'] = "exists";
        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
    }

    $checkBranchForDuplicates = $conn->prepare("SELECT COUNT(branch) FROM drafts WHERE branch = :branch AND user_id != :user_id AND removed = 0");
    $checkBranchForDuplicates->bindParam(":branch", $branch);
    $checkBranchForDuplicates->bindParam(":user_id", $user_id);
    $checkBranchForDuplicates->execute();
    $duplicateBranch = $checkBranchForDuplicates->fetchColumn();

    if ($duplicateBranch > 0) {
        $_SESSION['exists'] = "exists";
        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
    }

    try {
        $counterQuery = "SELECT COUNT(branch) FROM form WHERE branch = :branch";
        $counterQuery = $conn->prepare($counterQuery);
        $counterQuery->execute([':branch' => $branch]);

        $branchCount = $counterQuery->fetchColumn();

        if ($branchCount === false) {
            $branchCount = 0;
        }

        $newCounter = $branchCount + 1;
        foreach ($rows as $row) {
            $dir = 'users/' . $user_id . ' - ' . $manager . '/' . $row->branch . '/' . $row->branch . '_' . $newCounter . '/';
            if ($branch != $row->branch) {
                // RENAMING A BRANCH DIRECTORY

                // CHECK FOR DUPLICATE BRANCH NAME IN THE TABLE
                foreach ($branches as $brnch) {
                    $brnch = $brnch->branch;

                    if ($branch === $brnch) {
                        $_SESSION['exists'] = "exists";
                        insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                    } else {
                        if (!empty($row->mapView) || $row->mapView != NULL) {
                            if (!empty($_FILES['map']['name'])) {
                                $map = $_FILES['map']['name'];
                                $mapTmpName = $_FILES['map']['tmp_name'];

                                $mapPath = $dir . 'map/' . basename($row->mapView);
                                if (file_exists($mapPath)) {
                                    unlink($mapPath);
                                }

                                $mapStorage = $dir . 'map/' . $map;
                                move_uploaded_file($mapTmpName, $mapStorage);
                            } else {
                                $map = $row->mapView;
                            }
                        } else {
                            $map = $_FILES['map']['name'];
                            $mapTmpName = $_FILES['map']['tmp_name'];

                            $mapSubDir = $dir . 'map\\';

                            if (!is_dir($mapSubDir)) {
                                mkdir($mapSubDir, 0755, true);
                            }
                            $mapStorage = $mapSubDir . $map;
                            move_uploaded_file($mapTmpName, $mapStorage);
                        }

                        if (!empty($row->frontView) || $row->frontView != NULL) {
                            if (!empty($_FILES['front']['name'])) {
                                $front = $_FILES['front']['name'];
                                $frontTmpName = $_FILES['front']['tmp_name'];

                                $frontPath = $dir . 'front/' . basename($row->frontView);
                                if (file_exists($frontPath)) {
                                    unlink($frontPath);
                                }

                                $frontStorage = $dir . 'front/' . $front;
                                move_uploaded_file($frontTmpName, $frontStorage);
                            } else {
                                $front = $row->frontView;
                            }
                        } else {
                            $front = $_FILES['front']['name'];
                            $frontTmpName = $_FILES['front']['tmp_name'];

                            $frontSubDir = $dir . 'front\\';

                            if (!is_dir($frontSubDir)) {
                                mkdir($frontSubDir, 0755, true);
                            }
                            $frontStorage = $frontSubDir . $front;
                            move_uploaded_file($frontTmpName, $frontStorage);
                        }

                        if (!empty($row->rightView) || $row->rightView != NULL) {
                            if (!empty($_FILES['right']['name'])) {
                                $right = $_FILES['right']['name'];
                                $rightTmpName = $_FILES['right']['tmp_name'];

                                $rightPath = $dir . 'right/' . basename($row->rightView);
                                if (file_exists($rightPath)) {
                                    unlink($rightPath);
                                }

                                $rightStorage = $dir . 'right/' . $right;
                                move_uploaded_file($rightTmpName, $rightStorage);
                            } else {
                                $right = $row->rightView;
                            }
                        } else {
                            $right = $_FILES['right']['name'];
                            $rightTmpName = $_FILES['right']['tmp_name'];

                            $rightSubDir = $dir . 'right\\';

                            if (!is_dir($rightSubDir)) {
                                mkdir($rightSubDir, 0755, true);
                            }
                            $rightStorage = $rightSubDir . $right;
                            move_uploaded_file($rightTmpName, $rightStorage);
                        }

                        if (!empty($row->rearView) || $row->rearView != NULL) {
                            if (!empty($_FILES['rear']['name'])) {
                                $rear = $_FILES['rear']['name'];
                                $rearTmpName = $_FILES['rear']['tmp_name'];

                                $rearPath = $dir . 'rear/' . basename($row->rearView);
                                if (file_exists($rearPath)) {
                                    unlink($rearPath);
                                }

                                $rearStorage = $dir . 'rear/' . $rear;
                                move_uploaded_file($rearTmpName, $rearStorage);
                            } else {
                                $rear = $row->rearView;
                            }
                        } else {
                            $rear = $_FILES['rear']['name'];
                            $rearTmpName = $_FILES['rear']['tmp_name'];

                            $rearSubDir = $dir . 'rear\\';

                            if (!is_dir($rearSubDir)) {
                                mkdir($rearSubDir, 0755, true);
                            }
                            $rearStorage = $rearSubDir . $rear;
                            move_uploaded_file($rearTmpName, $rearStorage);
                        }

                        if (!empty($row->leftView) || $row->leftView != NULL) {
                            if (!empty($_FILES['left']['name'])) {
                                $left = $_FILES['left']['name'];
                                $leftTmpName = $_FILES['left']['tmp_name'];

                                $leftPath = $dir . 'left/' . basename($row->leftView);
                                if (file_exists($leftPath)) {
                                    unlink($leftPath);
                                }

                                $leftStorage = $dir . 'left/' . $left;
                                move_uploaded_file($leftTmpName, $leftStorage);
                            } else {
                                $left = $row->leftView;
                            }
                        } else {
                            $left = $_FILES['left']['name'];
                            $leftTmpName = $_FILES['left']['tmp_name'];

                            $leftSubDir = $dir . 'left\\';

                            if (!is_dir($leftSubDir)) {
                                mkdir($leftSubDir, 0755, true);
                            }
                            $leftStorage = $leftSubDir . $left;
                            move_uploaded_file($leftTmpName, $leftStorage);
                        }

                        $arrayLandmark = $row->landmark;

                        if (!empty($arrayLandmark) || $arrayLandmark != NULL) {
                            $separate = explode(", ", $arrayLandmark);
                            if (!empty($_FILES['landmark']['name'][0])) {
                                foreach ($separate as $removeImg) {
                                    $landmarkPath = $dir . 'landmark/' . $removeImg;
                                    if (file_exists($landmarkPath)) {
                                        unlink($landmarkPath);
                                    }
                                }
                                for ($i = 0; $i < count($_FILES['landmark']['tmp_name']); $i++) {
                                    $landmark = $_FILES['landmark']['name'][$i];
                                    $landmarkTmpName = $_FILES['landmark']['tmp_name'][$i];

                                    $lndmrkStorage = $dir . 'landmark/' . $landmark;
                                    array_push($container, $landmark);
                                    $items = implode(", ", $container);
                                    move_uploaded_file($landmarkTmpName, $lndmrkStorage);
                                }
                                $landmark = $items;
                            } else {
                                $landmark = $row->landmark;
                            }
                        } else {
                            for ($i = 0; $i < count($_FILES['landmark']['tmp_name']); $i++) {
                                $landmark = $_FILES['landmark']['name'][$i];
                                $landmarkTmpName = $_FILES['landmark']['tmp_name'][$i];

                                $landmarkSubDir = $dir . 'landmark\\';
                                if (!is_dir($landmarkSubDir)) {
                                    mkdir($landmarkSubDir, 0755, true);
                                }

                                $lndmrkStorage = $landmarkSubDir . $landmark;
                                array_push($container, $landmark);
                                $items = implode(", ", $container);

                                move_uploaded_file($landmarkTmpName, $lndmrkStorage);
                            }
                            $landmark = $items;
                        }
                    }
                }
            }
            // NO RENAMING OF DIRECTORY
            else {

                if (!empty($row->mapView) && $row->mapView != NULL) {
                    if (!empty($_FILES['map']['name'])) {
                        $map = trim($_FILES['map']['name']);
                        $mapTmpName = $_FILES['map']['tmp_name'];

                        $mapPath = $dir . 'map/' . basename($row->mapView);

                        if (!is_dir($dir . 'map/')) {
                            mkdir($dir . 'map/', 0755, true);
                        }

                        if (file_exists($mapPath)) {
                            unlink($mapPath);
                        }

                        $mapStorage = $dir . 'map/' . $map;
                        move_uploaded_file($mapTmpName, $mapStorage);
                    } else {
                        $map = $row->mapView;
                    }
                } else {
                    $map = $_FILES['map']['name'];
                    $mapTmpName = $_FILES['map']['tmp_name'];

                    $mapSubDir = $dir . 'map/';

                    if (!is_dir($mapSubDir)) {
                        mkdir($mapSubDir, 0755, true);
                    }
                    $mapStorage = $mapSubDir . $map;
                    move_uploaded_file($mapTmpName, $mapStorage);
                }

                if (!empty($row->frontView) || $row->frontView != NULL) {
                    if (!empty($_FILES['front']['name'])) {
                        $front = $_FILES['front']['name'];
                        $frontTmpName = $_FILES['front']['tmp_name'];

                        $frontPath = $dir . 'front/' . basename($row->frontView);
                        if (file_exists($frontPath)) {
                            unlink($frontPath);
                        }

                        $frontStorage = $dir . 'front/' . $front;
                        move_uploaded_file($frontTmpName, $frontStorage);
                    } else {
                        $front = $row->frontView;
                    }
                } else {
                    $front = $_FILES['front']['name'];
                    $frontTmpName = $_FILES['front']['tmp_name'];

                    $frontSubDir = $dir . 'front/';

                    if (!is_dir($frontSubDir)) {
                        mkdir($frontSubDir, 0755, true);
                    }
                    $frontStorage = $frontSubDir . $front;
                    move_uploaded_file($frontTmpName, $frontStorage);
                }

                if (!empty($row->rightView) || $row->rightView != NULL) {
                    if (!empty($_FILES['right']['name'])) {
                        $right = $_FILES['right']['name'];
                        $rightTmpName = $_FILES['right']['tmp_name'];

                        $rightPath = $dir . 'right/' . basename($row->rightView);
                        if (file_exists($rightPath)) {
                            unlink($rightPath);
                        }

                        $rightStorage = $dir . 'right/' . $right;
                        move_uploaded_file($rightTmpName, $rightStorage);
                    } else {
                        $right = $row->rightView;
                    }
                } else {
                    $right = $_FILES['right']['name'];
                    $rightTmpName = $_FILES['right']['tmp_name'];

                    $rightSubDir = $dir . 'right/';

                    if (!is_dir($rightSubDir)) {
                        mkdir($rightSubDir, 0755, true);
                    }
                    $rightStorage = $rightSubDir . $right;
                    move_uploaded_file($rightTmpName, $rightStorage);
                }

                if (!empty($row->rearView) || $row->rearView != NULL) {
                    if (!empty($_FILES['rear']['name'])) {
                        $rear = $_FILES['rear']['name'];
                        $rearTmpName = $_FILES['rear']['tmp_name'];

                        $rearPath = $dir . 'rear/' . basename($row->rearView);
                        if (file_exists($rearPath)) {
                            unlink($rearPath);
                        }

                        $rearStorage = $dir . 'rear/' . $rear;
                        move_uploaded_file($rearTmpName, $rearStorage);
                    } else {
                        $rear = $row->rearView;
                    }
                } else {
                    $rear = $_FILES['rear']['name'];
                    $rearTmpName = $_FILES['rear']['tmp_name'];

                    $rearSubDir = $dir . 'rear/';

                    if (!is_dir($rearSubDir)) {
                        mkdir($rearSubDir, 0755, true);
                    }
                    $rearStorage = $rearSubDir . $rear;
                    move_uploaded_file($rearTmpName, $rearStorage);
                }

                if (!empty($row->leftView) || $row->leftView != NULL) {
                    if (!empty($_FILES['left']['name'])) {
                        $left = $_FILES['left']['name'];
                        $leftTmpName = $_FILES['left']['tmp_name'];

                        $leftPath = $dir . 'left/' . basename($row->leftView);
                        if (file_exists($leftPath)) {
                            unlink($leftPath);
                        }

                        $leftStorage = $dir . 'left/' . $left;

                        move_uploaded_file($leftTmpName, $leftStorage);
                    } else {
                        $left = $row->leftView;
                    }
                } else {
                    $left = $_FILES['left']['name'];
                    $leftTmpName = $_FILES['left']['tmp_name'];

                    $leftSubDir = $dir . 'left/';

                    if (!is_dir($leftSubDir)) {
                        mkdir($leftSubDir, 0755, true);
                    }
                    $leftStorage = $leftSubDir . $left;
                    move_uploaded_file($leftTmpName, $leftStorage);
                }

                $arrayLandmark = $row->landmark;

                if (!empty($arrayLandmark) || $arrayLandmark != NULL) {
                    $separate = explode(", ", $arrayLandmark);
                    if (!empty($_FILES['landmark']['name'][0])) {
                        foreach ($separate as $removeImg) {
                            $landmarkPath = $dir . 'landmark/' . $removeImg;
                            if (file_exists($landmarkPath)) {
                                unlink($landmarkPath);
                            }
                        }
                        for ($i = 0; $i < count($_FILES['landmark']['tmp_name']); $i++) {
                            $landmark = $_FILES['landmark']['name'][$i];
                            $landmarkTmpName = $_FILES['landmark']['tmp_name'][$i];

                            $lndmrkStorage = $dir . 'landmark/' . $landmark;
                            array_push($container, $landmark);
                            $items = implode(", ", $container);
                            move_uploaded_file($landmarkTmpName, $lndmrkStorage);
                        }
                        $landmark = $items;
                    } else {
                        $landmark = $row->landmark;
                    }
                } else {
                    for ($i = 0; $i < count($_FILES['landmark']['tmp_name']); $i++) {
                        $landmark = $_FILES['landmark']['name'][$i];
                        $landmarkTmpName = $_FILES['landmark']['tmp_name'][$i];

                        $landmarkSubDir = $dir . 'landmark/';
                        if (!is_dir($landmarkSubDir)) {
                            mkdir($landmarkSubDir, 0755, true);
                        }

                        $lndmrkStorage = $landmarkSubDir . $landmark;

                        array_push($container, $landmark);

                        move_uploaded_file($landmarkTmpName, $lndmrkStorage);
                    }
                    $items = implode(", ", $container);
                    $landmark = $items;
                }
            }
        }
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }

    $updateKey = htmlspecialchars($_POST['updateKey']);
    $updateToken = hash_hmac('sha256', 'For updating form', $updateKey);

    $status = "Processing";

    $landmark = '';

    try {
        if (hash_equals($updateToken, $_POST['updateToken'])) {
            for ($j = 0; $j < count($_FILES['landmark']['tmp_name']); $j++) {
                if (isset($_FILES['map']) && $_FILES['map']['size'] > 5000000 || isset($_FILES['front']) && $_FILES['front']['size'] > 5000000 || isset($_FILES['right']) && $_FILES['right']['size'] > 5000000 || isset($_FILES['rear']) && $_FILES['rear']['size'] > 5000000 || $_FILES['left']['size'] > 5000000 || $_FILES['landmark']['size'][$j] > 5000000) {
                    $_SESSION['exceed'] = "exceed";
                    insertTempData($conn, $user_id, $branch, $branch_status, $prov, $mun, $br);
                } else {
                    try {
                        $countLandmark = isset($_FILES['landmark']) && !empty($_FILES['landmark']) ? count($_FILES['landmark']['tmp_name']) : count($row->landmark);

                        if ($countLandmark == 1) {
                            try {
                                $insert = $conn->prepare("INSERT INTO form 
                                        (user_id, manager, branch, branch_status, area, ownership, 
                                        mnth, yr, regional_manager, rm_contact, branch_manager, bm_contact, cnc_manager, cncm_contact, whsman, whsman_contact,
                                        company, property, population, household, livelihood, firms, street, building, brgy, municipality, province, zip_code, bank, distance, telcom, remarks, lot, frontage, 
                                        mapView, frontView, rightView, rearView, leftView, landmark, cancelled, status, created, modified, mintarget, tagged) 
                                        VALUES (:user_id, :manager, :branch, :branch_status, 
                                        :area, :ownership, :mnth, :yr, :regional_manager, :rm_contact, :branch_manager, 
                                        :bm_contact, :cnc_manager, :cncm_contact, :whsman, :whsman_contact, :company, :property, :population, :household, :livelihood, :firms, :street, :building, :brgy, :municipality, :province, :zip_code, :bank, :distance, :telcom, 
                                        :remarks, :lot, :frontage, :mapView, :frontView, :rightView, :rearView, :leftView, :landmark, 0, :status, SYSDATETIME(), SYSDATETIME(), SYSDATETIME(), 0)");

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
                                $insert->bindParam(":household", $household, PDO::PARAM_STR);
                                $insert->bindParam(":livelihood", $livelihood, PDO::PARAM_STR);
                                $insert->bindParam(":firms", $firm, PDO::PARAM_STR);
                                $insert->bindParam(":street", $st, PDO::PARAM_STR);
                                $insert->bindParam(":building", $bldg, PDO::PARAM_STR);
                                $insert->bindParam(":brgy", $barngy, PDO::PARAM_STR);
                                $insert->bindParam(":municipality", $mncpl, PDO::PARAM_STR);
                                $insert->bindParam(":province", $provi, PDO::PARAM_STR);
                                $insert->bindParam(":zip_code", $zip, PDO::PARAM_STR);
                                $insert->bindParam(":bank", $bank, PDO::PARAM_STR);
                                $insert->bindParam(":distance", $distance, PDO::PARAM_STR);
                                $insert->bindParam(":telcom", $telcom, PDO::PARAM_STR);
                                $insert->bindParam(":remarks", $remarks, PDO::PARAM_STR);
                                $insert->bindParam(":lot", $lot, PDO::PARAM_STR);
                                $insert->bindParam(":frontage", $frontage, PDO::PARAM_STR);
                                $insert->bindValue(":mapView", !empty($_FILES['map']['name']) ? $dir . "map/" . $map : $row->mapView, PDO::PARAM_STR);
                                $insert->bindValue(":frontView", !empty($_FILES['front']['name']) ? $dir . "front/" . $front : $row->frontView, PDO::PARAM_STR);
                                $insert->bindValue(":rightView", !empty($_FILES['right']['name']) ? $dir . "right/" . $right : $row->rightView, PDO::PARAM_STR);
                                $insert->bindValue(":rearView", !empty($_FILES['rear']['name']) ? $dir . "rear/" . $rear : $row->rearView, PDO::PARAM_STR);
                                $insert->bindValue(":leftView", !empty($_FILES['left']['name']) ? $dir . "left/" . $left : $row->leftView, PDO::PARAM_STR);
                                if (!empty($_FILES['landmark']['name'][0])) {
                                    $landmarkPaths = [];
                                    foreach ($_FILES['landmark']['name'] as $landmarkFile) {
                                        $landmarkPaths[] = $dir . "landmark/" . $landmarkFile;
                                    }
                                    $landmark = implode(", ", $landmarkPaths);
                                } else {
                                    $landmark = $row->landmark;
                                }
                                $insert->bindValue(":landmark", $landmark, PDO::PARAM_STR);
                                $insert->bindParam(":status", $status, PDO::PARAM_STR);
                                $insert->execute();

                                $submitDraft = $conn->prepare("UPDATE drafts SET removed = 1, isProposal = 1 WHERE id = :id");
                                $submitDraft->bindParam(":id", $currentFormId);
                                $submitDraft->execute();
    ?>
                                <script>
                                    localStorage.clear();
                                </script>
                            <?php

                                $truncate = $conn->prepare("DELETE FROM persist_data WHERE user_id = :user_id");
                                $truncate->bindParam(":user_id", $user_id);
                                $truncate->execute();

                                $form_processing = true;
                                $_SESSION['submitted'] = "submitted";
                                redirect("home.php");
                            } catch (PDOException $e) {
                                $_SESSION['error'] = $e->getMessage();
                                errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                backToPage();
                            }
                        } else {
                            // LANDMARK IS MORE THAN 1
                            try {
                                $insert = $conn->prepare("INSERT INTO form 
                                    (user_id, manager, branch, branch_status, area, ownership, mnth, yr, regional_manager, 
                                    rm_contact, branch_manager, bm_contact, cnc_manager, cncm_contact, whsman, whsman_contact, 
                                    company, property, population, household, livelihood, firms, street, building, brgy, municipality, province, zip_code,
                                    bank, distance, telcom, remarks, lot, frontage, mapView, frontView, 
                                    rightView, rearView, leftView, landmark, cancelled, status, created, modified, mintarget, tagged)
                                    VALUES (:user_id, :manager, :branch, :branch_status, :area, :ownership, :mnth, :yr, :regional_manager, :rm_contact, :branch_manager, 
                                    :bm_contact, :cnc_manager, :cncm_contact, :whsman, :whsman_contact, :company, :property, :population, :household, :livelihood, 
                                    :firms, :street, :building, :brgy, :municipality, :province, :zip_code, :bank, :distance, :telcom, :remarks, :lot, 
                                    :frontage, :mapView, :frontView, :rightView, :rearView, :leftView, :landmark, 
                                    0, :status, SYSDATETIME(), SYSDATETIME(), SYSDATETIME(), 0)");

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
                                $insert->bindParam(":cncm_contact", $cncm_contact, PDO::PARAM_STR);
                                $insert->bindParam(":whsman", $warehouseman, PDO::PARAM_STR);
                                $insert->bindParam(":whsman_contact", $warehouseman_contact, PDO::PARAM_STR);
                                $insert->bindParam(":company", $company, PDO::PARAM_STR);
                                $insert->bindParam(":property", $prprty, PDO::PARAM_STR);
                                $insert->bindParam(":population", $population, PDO::PARAM_STR);
                                $insert->bindParam(":household", $household, PDO::PARAM_STR);
                                $insert->bindParam(":livelihood", $livelihood, PDO::PARAM_STR);
                                $insert->bindParam(":firms", $firm, PDO::PARAM_STR);
                                $insert->bindParam(":street", $st, PDO::PARAM_STR);
                                $insert->bindParam(":building", $bldg, PDO::PARAM_STR);
                                $insert->bindParam(":brgy", $barngy, PDO::PARAM_STR);
                                $insert->bindParam(":municipality", $mncpl, PDO::PARAM_STR);
                                $insert->bindParam(":province", $provi, PDO::PARAM_STR);
                                $insert->bindParam(":zip_code", $zip, PDO::PARAM_INT);
                                $insert->bindParam(":bank", $bank, PDO::PARAM_STR);
                                $insert->bindParam(":distance", $distance, PDO::PARAM_STR);
                                $insert->bindParam(":telcom", $telcom, PDO::PARAM_STR);
                                $insert->bindParam(":remarks", $remarks, PDO::PARAM_STR);
                                $insert->bindParam(":lot", $lot, PDO::PARAM_STR);
                                $insert->bindParam(":frontage", $frontage, PDO::PARAM_STR);
                                $insert->bindValue(":mapView", !empty($_FILES['map']['name']) ? $dir . "map/" . $map : $row->mapView, PDO::PARAM_STR);
                                $insert->bindValue(":frontView", !empty($_FILES['front']['name']) ? $dir . "front/" . $front : $row->frontView, PDO::PARAM_STR);
                                $insert->bindValue(":rightView", !empty($_FILES['right']['name']) ? $dir . "right/" . $right : $row->rightView, PDO::PARAM_STR);
                                $insert->bindValue(":rearView", !empty($_FILES['rear']['name']) ? $dir . "rear/" . $rear : $row->rearView, PDO::PARAM_STR);
                                $insert->bindValue(":leftView", !empty($_FILES['left']['name']) ? $dir . "left/" . $left : $row->leftView, PDO::PARAM_STR);
                                if (!empty($_FILES['landmark']['name'][0])) {
                                    $landmarkPaths = [];
                                    foreach ($_FILES['landmark']['name'] as $landmarkFile) {
                                        $landmarkPaths[] = $dir . "landmark/" . $landmarkFile;
                                    }
                                    $landmark = implode(", ", $landmarkPaths);
                                } else {
                                    $landmark = $row->landmark;
                                }
                                $insert->bindValue(":landmark", $landmark, PDO::PARAM_STR);
                                $insert->bindParam(":status", $status, PDO::PARAM_STR);
                                $insert->execute();

                                $submitDraft = $conn->prepare("UPDATE drafts SET isProposal = 1 WHERE id = :id");
                                $submitDraft->bindParam(":id", $currentFormId);
                                $submitDraft->execute();
                            ?>
                                <script>
                                    localStorage.clear();
                                </script>
<?php
                                $form_processing = true;
                                $_SESSION['submitted'] = "submitted";
                                redirect("home.php");
                            } catch (PDOException $e) {
                                $_SESSION['error'] = $e->getMessage();
                                errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                backToPage();
                            }
                        }
                    } catch (PDOException $e) {
                        $_SESSION['error'] = $e->getMessage();
                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                        backToPage();
                    }
                }
            }
        } else {
            $_SESSION['csrf'] = "csrf";
            header("location: config.php?logout=true");
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = $e->getMessage();
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        backToPage();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Update Proposal</title>
    <link rel="icon" href="./icons/logo.jpg" />
    <link rel="stylesheet" href="lib/css/user.css" />
    <link rel="stylesheet" href="lib/css/bootstrap.min.css" />
    <link rel="stylesheet" href="lib/sweetalert/dist/sweetalert2.min.css" />
    <link href="lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        .form-control,
        .form-select,
        .form-check-input,
        .file-input {
            border: 0px solid transparent;
            outline: 0.3px solid grey;
            box-shadow: 5px 5px transparent;
        }

        .form-control:focus,
        .form-select:focus,
        .file-input:focus {
            border: 0px solid #333333;
            outline: 0.3px solid #333333;
            box-shadow: 5px 5px #333333;
        }

        body {
            background: #e4e9f7;
        }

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


        .readonly-select {
            pointer-events: none;
            background-color: #e9ecef;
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
    </style>
</head>

<body>
    <?php

    $id = isset($_GET['draft_id']) ? htmlspecialchars($_GET['draft_id']) : '';
    $user_id = isset($_GET['user-id']) ? htmlspecialchars($_GET['user-id']) : '';

    $uri = $_SERVER['REQUEST_URI'];

    checkUrl($id, $user_id, $uri, $conn);

    function checkUrl($id, $user_id, $uri, $conn)
    {
        $parsedUrl = parse_url($uri);
        if (isset($parsedUrl['query'])) {
            parse_str($parsedUrl['query'], $queryParams);

            $formId = $conn->prepare("SELECT id, user_id FROM drafts WHERE id = :id AND user_id = :user_id");
            $formId->bindParam(":id", $id);
            $formId->bindParam(":user_id", $_SESSION['id']);
            $formId->execute();

            $params = array();

            foreach ($formId as $form_id) {
                $params[0] = $form_id['id'];
                $params[1] = $form_id['user_id'];
            }

            if ($id != $params[0] || $user_id != $params[1]) {
                header(("Location: config.php?logout=true"));
                exit();
            }
        }
    }

    $form = $conn->prepare("SELECT * FROM drafts WHERE id = :id AND user_id = :user_id");
    $form->bindParam(":id", $id);
    $form->bindParam(":user_id", $user_id);
    $form->execute();

    $fetchQuery = $form->fetchAll(PDO::FETCH_OBJ);

    if ($fetchQuery) {
        foreach ($fetchQuery as $data) : {

                $id = $data->id;
                $user_id = $data->user_id;
                $manager = $data->manager;
                $actualBranch = $data->branch;
                $originalBranch = $data->branch;
                $branch_status = $data->branch_status;
                $area = $data->area;
                $ownership = $data->ownership;
                $mnth = $data->mnth;
                $yr = $data->yr;
                $regional_manager = $data->regional_manager;
                $rm_contact = $data->rm_contact;
                $branch_manager = $data->branch_manager;
                $bm_contact = $data->bm_contact;
                $cnc_manager = $data->cnc_manager;
                $cncm_contact = $data->cncm_contact;
                $whsman = $data->whsman;
                $whsman_contact = $data->whsman_contact;
                $company = $data->company;
                $property = $data->property;
                $population = $data->population;
                $household = $data->household;
                $livelihood = $data->livelihood;
                $firms = $data->firms;
                $province = $data->province;

                if ($province != NULL || !empty($prvnName)) {
                    $prov = $server->prepare("SELECT Code, Name FROM PHR1 WHERE Name = :name");
                    $prov->bindParam(":name", $province);
                    $prov->execute();

                    $selectPrv = $prov->fetchAll(PDO::FETCH_OBJ);

                    if ($selectPrv) {
                        foreach ($selectPrv as $prov) {
                            $prvncode = $prov->Code;
                            $prvnName = $prov->Name;
                        }
                    }
                } else {
                    $prvnName = '';
                }

                $municipality = $data->municipality;

                $mncpl = $server->prepare("SELECT Code, Name FROM PHR2 WHERE Name = :name AND PRVCode = :prvncode");
                $mncpl->bindParam(":name", $municipality);
                $mncpl->bindParam(":prvncode", $prvncode);
                $mncpl->execute();

                $fetch_mnc = $mncpl->fetchAll(PDO::FETCH_OBJ);

                if ($fetch_mnc) {
                    foreach ($fetch_mnc as $mn) : {
                            $mncplty_name = $mn->Name;
                            $mncplty_code = $mn->Code;
                        }
                    endforeach;
                }

                $zip_code = $data->zip_code;
                $brgy = $data->brgy;

                $bgy = $server->prepare("SELECT Code, Name FROM PHR3 WHERE Name = :name AND TCCode = :tccode");
                $bgy->bindParam(":name", $brgy);
                $bgy->bindParam(":tccode", $mncplty_code);
                $bgy->execute();

                $fetchQueryBrgy = $bgy->fetchAll(PDO::FETCH_OBJ);

                if ($fetchQueryBrgy) {
                    foreach ($fetchQueryBrgy as $by) : {
                            $brgy_name = $by->Name;
                            $brgy_code = $by->Code;
                        }
                    endforeach;
                }

                $street = $data->street;
                $building = $data->bldg;

                $bank = $data->bank;
                $distance = $data->distance;
                $bank = $bank ?? '';
                $distance = $distance ?? '';
                $telcom = $data->telcom;
                $remarks = $data->remarks;
                $lot = $data->lot;
                $frontage = $data->frontage;
                $mapView = $data->mapView;
                $frontView = $data->frontView;
                $rightView = $data->rightView;
                $rearView = $data->rearView;
                $leftView = $data->leftView;
                $landmarkView = $data->landmark;

                if ($landmarkView != NULL || !empty($landmarkView)) {
                    // $dissect = explode(", ", $landmarkView);
                    $dissect = preg_split('/,\s*(?=users\/)/', $landmarkView);
                }

                $town = isset($mncplty_name) ? $mncplty_name : '';
                $townCode = isset($mncplty_code) ? $mncplty_code : '';
                $Brgy = isset($brgy_name) ? $brgy_name : '';
                $brgyCode = isset($brgy_code) ? $brgy_code : '';

                $warehouseLists = $conn->prepare("SELECT [branch], region FROM [WH_SEQUENCE].dbo.WH_INFO WHERE WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1')");
                $warehouseLists->execute();
                $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);
            }
        endforeach;
    }

    $warehouseLists = $conn->prepare("SELECT [branch], region FROM [WH_SEQUENCE].dbo.WH_INFO WHERE WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1')");
    $warehouseLists->execute();
    $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

    $placeholders = implode(',', array_fill(0, count($warehouses), '?'));

    // REJECTED BRANCH
    $rejectedBranchQuery = "SELECT branch_status, province, municipality, brgy, street, building FROM form WHERE status = 'Rejected' AND (branch_status = 'New Branch' OR branch_status = 'Transfer') AND branch IN (SELECT branch FROM rejectedProposals WHERE isWarehouse = 0)";
    $rejectedBranch = $conn->prepare($rejectedBranchQuery);
    $rejectedBranch->execute($warehouses);

    $fetchRejectedBranch = $rejectedBranch->fetchAll(PDO::FETCH_OBJ);

    if ($fetchRejectedBranch) {
        $rejectedBranchArray = [];
        foreach ($fetchRejectedBranch as $row) {
            $rejectedBranchArray[] = ['province' => $row->province, 'municipality' => $row->municipality, 'brgy' => $row->brgy, 'street' => $row->street, 'building' => $row->building, 'branch_status' => $row->branch_status];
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

    // REJECTED WAREHOUSE
    $rejectedWarehouseQuery = "SELECT branch_status, branch, province, municipality, brgy, street, building FROM form WHERE status = 'Rejected' AND (branch_status = 'Warehouse' OR branch_status = 'Transfer') AND branch IN (SELECT branch FROM rejectedProposals WHERE isWarehouse = 1)";
    $rejectedWarehouse = $conn->prepare($rejectedWarehouseQuery);
    $rejectedWarehouse->execute($warehouses);

    $fetchRejectedWarehouse = $rejectedWarehouse->fetchAll(PDO::FETCH_OBJ);

    if ($fetchRejectedWarehouse) {
        $rejectedWarehouseArray = [];
        foreach ($fetchRejectedWarehouse as $row) {
            $rejectedWarehouseArray[] = ['province' => $row->province, 'municipality' => $row->municipality, 'brgy' => $row->brgy, 'street' => $row->street, 'building' => $row->building, 'branch_status' => $row->branch_status];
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
    // END OF REJECTED WAREHOUSE

    // APPROVED BRANCH
    $approvedBranchQuery = "SELECT branch_status, province, municipality, brgy, street FROM form WHERE status = 'Approved' AND (branch_status = 'New Branch' OR branch_status = 'Transfer') AND branch NOT IN ($placeholders) AND mapView != ''";
    $approvedBranch = $conn->prepare($approvedBranchQuery);
    $approvedBranch->execute($warehouses);

    $fetchApprovedBranch = $approvedBranch->fetchAll(PDO::FETCH_OBJ);

    if ($fetchApprovedBranch) {
        $approvedBranchArray = [];
        foreach ($fetchApprovedBranch as $row) {
            $approvedBranchArray[] = ['province' => $row->province, 'municipality' => $row->municipality, 'brgy' => $row->brgy, 'street' => $row->street, 'branch_status' => $row->branch_status];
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
    // END OF APPROVED BRANCH

    // APPROVED WAREHOUSE
    $approvedWarehouseQuery = "SELECT branch_status, province, municipality, brgy, street FROM form WHERE status = 'Approved' AND (branch_status = 'Warehouse' OR branch_status = 'Transfer') AND branch IN ($placeholders) AND mapView != ''";
    $approvedWarehouse = $conn->prepare($approvedWarehouseQuery);
    $approvedWarehouse->execute($warehouses);

    $fetchApprovedWarehouse = $approvedWarehouse->fetchAll(PDO::FETCH_OBJ);

    if ($fetchApprovedWarehouse) {
        $approvedWarehouseArray = [];
        foreach ($fetchApprovedWarehouse as $row) {
            $approvedWarehouseArray[] = ['province' => $row->province, 'municipality' => $row->municipality, 'brgy' => $row->brgy, 'branch_status' => $row->branch_status];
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
    // END OF APPROVED WAREHOUSE
    ?>

    <!-- LIVELIHOOD -->
    <div
        class="modal p-4 py-md-5 fade"
        tabindex="-1"
        role="dialog"
        id="livelihoodModal">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-0 fw-semibold">Livelihood</h5>
                    <p>Please check the livelihood that applies</p>
                </div>
                <form id="livelihoodForm" method="post">
                    <div class="container px-lg-3">
                        <div class="d-block overflow-auto px-3 overall-progress" style="max-height: 500px">
                            <div class="row mb-3">
                                <?php

                                $livelihoodsArray = $livelihood !== null ? explode(", ", $livelihood) : [];

                                $livelihoods = $conn->prepare("SELECT id, livelihood FROM livelihood ORDER BY livelihood");
                                $livelihoods->execute();

                                $getLivelihoods = $livelihoods->fetchAll(PDO::FETCH_OBJ);

                                foreach ($getLivelihoods as $income) {
                                    $livelihood_id = $income->id;
                                    $livelihood_ = $income->livelihood;

                                    $isChecked = in_array($livelihood_, $livelihoodsArray) ? 'checked' : '';

                                    echo '<div class="col-md-6">
                                            <div class="mb-1">
                                                <div class="form-check d-flex align-items-start mb-1">
                                                    <input type="checkbox" name="livelihoodSelection[]" id="' . $livelihood_ . '" class="form-check-input mt-1 me-2" value="' . $livelihood_ . '" ' . $isChecked . '>
                                                    <label for="' . $livelihood_ . '" class="form-check-label lh-sm">' . $livelihood_ . '</label>
                                                </div>
                                            </div>
                                        </div>';
                                }

                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-nowrap p-0">
                        <button
                            type="button"
                            id="saveLivelihood"
                            class="btn btn-lg btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end">
                            <strong>Save</strong>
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
    <div class="d-block mx-auto py-0 py-md-5">
        <div class="d-flex align-items-center justify-content-between py-3 py-md-0">
            <a href="drafts.php" onclick="localStorage.clear()" class="ms-3 ms-md-5">
                <button class="btn bg-light rounded-5 px-3 fw-bold shadow-sm" style="padding: 12px;" data-bs-toggle="popover" title="Return" onclick="undoChanges(<?php echo $user_id ?>)">
                    <i class="bi bi-arrow-left text-dark"></i>
                </button>
            </a>
            <button class="btn btn-primary me-3 me-md-5" id="undo" disabled onclick="undoChanges(<?php echo $user_id ?>)"><i class="bi bi-arrow-90deg-right d-block d-md-none"></i><span class="d-none d-md-block">Undo Changes</span></button>
        </div>
        <h1 class="fw-bold text-center mt-md-3 mt-lg-0">
            Branch Information Sheet - Update <?php echo $actualBranch ?>
        </h1>
        <form id="form" class="container d-block mx-auto p-3 p-lg-5" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="formId" value="<?php echo $id ?>">
            <input type="hidden" name="manager" value="<?php echo $manager ?>">
            <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
            <div class="container p-4 border border-1 rounded shadow-sm" style="background-color: rgb(241 245 249);">
                <div>
                    <div class="px-md-4 px-lg-5 pt-3 pt-md-5">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="fw-bold">Branch Information</h2>
                            <h5 class="fw-semibold text-end clearfix float-end"><span class="d-none d-md-block"><?php echo date("F j, Y") ?></span><span class="d-block d-md-none fs-6"><?php echo date("m-j-y") ?></span></h5>
                        </div>
                        <div><strong>Note:</strong><span> Kindly complete the required checkboxes marked with asterisk (<span class="text-danger fw-bold">*</span>)</span></div>
                    </div>
                    <?php
                    if (isset($_SESSION['offline'])) {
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
                    <div class="d-block d-md-flex justify-content-center align-items-start pt-4 pb-2">
                        <input type="hidden" name="id" value="<?php echo $id ?>" required>
                        <input type="hidden" name="username" value="<?php echo $userName ?>" required>
                        <input type="hidden" name="user_id" value="<?php echo $user_id ?>" required>
                        <input type="hidden" name="updateKey" value="<?php echo $key ?>" required>
                        <input type="hidden" name="updateToken" value="<?php echo $token ?>" required>
                        <div class="d-block col-12 col-md-5 mx-auto">
                            <div class="col">
                                <div id="branchFieldContainer">
                                    <label for="branch" class="fw-bold mb-1">Branch <span class="text-danger">*</span>
                                        <?php

                                        // TEMPORARY DATA
                                        $selectBranch = $conn->prepare("SELECT branch, branch_status FROM persist_data WHERE user_id = :user_id");
                                        $selectBranch->bindParam(":user_id", $user_id, PDO::PARAM_INT);
                                        $selectBranch->execute();

                                        $fetchSelectedBranch = $selectBranch->fetchAll(PDO::FETCH_OBJ);

                                        if ($fetchSelectedBranch) {
                                            foreach ($fetchSelectedBranch as $row) {
                                                $actualBranch = $row->branch;
                                                $branch_status = $row->branch_status;

                                                $_SESSION['branch'] = $actualBranch;
                                                $_SESSION['branch_status'] = $branch_status;
                                            }
                                        }
                                        ?>
                                    </label>
                                    <br />
                                    <?php

                                    try {
                                        // $fetchBranch = $conn->prepare("SELECT DISTINCT branch, area FROM branches WHERE area = :area OR area = NULL");
                                        // $fetchBranch->bindParam(":area", $region);
                                        // $fetchBranch->execute();

                                        $fetchBranch = $conn->prepare("SELECT DISTINCT [branch], region FROM [WH_SEQUENCE].dbo.WH_INFO WHERE region = :region");
                                        $fetchBranch->bindParam(":region", $region);
                                        $fetchBranch->execute();

                                        $validateBranch = $fetchBranch->fetchAll(PDO::FETCH_OBJ);

                                        $branches = [];
                                        foreach ($validateBranch as $existingBranch) {
                                            $branches[] = [
                                                'BranchName' => $existingBranch->branch,
                                                // 'Region' => $existingBranch->area
                                                'Region' => $existingBranch->region
                                            ];
                                        }

                                        if (empty($branches)) {
                                            // $fetchBranch = $conn->prepare("SELECT DISTINCT branch, area FROM branches");
                                            $fetchBranch = $conn->prepare("SELECT DISTINCT [branch], region FROM [WH_SEQUENCE].dbo.WH_INFO");
                                            $fetchBranch->execute();
                                            $validateBranch = $fetchBranch->fetchAll(PDO::FETCH_OBJ);
                                            foreach ($validateBranch as $existingBranch) {
                                                $branches[] = [
                                                    'BranchName' => $existingBranch->branch,
                                                    // 'Region' => $existingBranch->area
                                                    'Region' => $existingBranch->region
                                                ];
                                            }
                                        }

                                        // Output the branch data and the preset branch value in a JavaScript variable
                                        echo '<script>var branchData = ' . json_encode($branches) . '; var presetBranch = "' . addslashes($actualBranch ?? '') . '";</script>';
                                        // Pass the PHP variables (such as $branch) to JavaScript
                                        echo '<script>
                                                var presetBranch = "' . $actualBranch . '";  
                                            </script>';
                                    } catch (PDOException $e) {
                                        echo $e->getMessage();
                                    }
                                    ?>
                                    <!-- Container where the select or input will be inserted dynamically -->
                                    <div id="branchFieldContainer"></div>
                                </div>
                                <?php
                                if (isset($_SESSION['exists'])) {
                                    $alertTitle = "Branch name already exist!";
                                    $alertText = "Please try other names.";
                                    echo '<span class="text-danger invalidBranch fw-bold float-end">Already exists</span>';
                                }
                                ?>
                            </div>
                            <div class="d-flex col my-3 gap-3 gap-md-5 align-items-end mt-4 justify-content-between">
                                <div class="d-block">
                                    <?php

                                    if ($branch_status == "New Branch") {
                                        echo '<div class="d-flex form-check">
                                        <input type="radio" checked class="form-check-input no-uppercase" name="branch_status" value="New Branch" id="new_branch" />
                                        <label for="new_branch" class="fw-semibold form-check-label ms-1"> New Branch</label>
                                    </div>
                                    <div class="d-flex form-check">
                                        <input type="radio" class="form-check-input no-uppercase" name="branch_status" value="Transfer" id="transfer" disabled/>
                                        <label for="transfer" class="fw-semibold form-check-label ms-1"> Transfer</label>
                                    </div>
                                    <div class="d-flex form-check">
                                        <input type="radio" class="form-check-input no-uppercase" name="branch_status" value="Warehouse" id="warehouse" disabled/>
                                        <label for="warehouse" class="fw-semibold form-check-label ms-1"> Warehouse</label>
                                    </div>';
                                    } else if ($branch_status == "Warehouse") {
                                        echo '<div class="d-flex form-check">
                                        <input type="radio" class="form-check-input no-uppercase" name="branch_status" value="New Branch" id="new_branch" disabled/>
                                        <label for="new_branch" class="fw-semibold form-check-label ms-1"> New Branch</label>
                                    </div>
                                    <div class="d-flex form-check">
                                        <input type="radio" class="form-check-input no-uppercase" name="branch_status" value="Transfer" id="transfer" disabled/>
                                        <label for="transfer" class="fw-semibold form-check-label ms-1"> Transfer</label>
                                    </div>
                                    <div class="d-flex form-check">
                                        <input type="radio" class="form-check-input no-uppercase" checked name="branch_status" value="Warehouse" id="warehouse" />
                                        <label for="warehouse" class="fw-semibold form-check-label ms-1"> Warehouse</label>
                                    </div>';
                                    } else {
                                        echo '<div class="d-flex form-check">
                                        <input type="radio" class="form-check-input no-uppercase" name="branch_status" value="New Branch" id="new_branch" disabled/>
                                        <label for="new_branch" class="fw-semibold form-check-label ms-1"> New Branch</label>
                                    </div>
                                    <div class="d-flex form-check">
                                        <input type="radio" class="form-check-input no-uppercase" checked name="branch_status" value="Transfer" id="transfer" />
                                        <label for="transfer" class="fw-semibold form-check-label ms-1"> Transfer</label>
                                    </div>
                                    <div class="d-flex form-check">
                                        <input type="radio" class="form-check-input no-uppercase" name="branch_status" value="Warehouse" id="warehouse" disabled/>
                                        <label for="warehouse" class="fw-semibold form-check-label ms-1"> Warehouse</label>
                                    </div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const branchFieldContainer = document.getElementById("branchFieldContainer");
                                const newBranchRadio = document.getElementById("new_branch");
                                const transferRadio = document.getElementById("transfer");
                                const warehouseRadio = document.getElementById("warehouse");
                                // const livelihood = document.getElementById("livelihood")
                                // const livelihoodBtn = document.getElementById("toggleLivelihood")

                                let storedBranchValue = '<?php echo isset($_SESSION['branch']) ? $_SESSION['branch'] : ''; ?>';
                                let storedBranchStatus = '<?php echo isset($_SESSION['branch_status']) ? $_SESSION['branch_status'] : ""; ?>';

                                const isSessionExists = <?php echo isset($_SESSION['exists']) ? 'true' : 'false'; ?>;
                                let branchErrorElement = document.querySelector('.invalidBranch');

                                if (!branchFieldContainer) {
                                    console.error("Branch field container not found.");
                                    return;
                                }

                                const branchField = document.createElement("input");
                                branchField.type = "text";
                                branchField.classList.add("form-control");
                                branchField.name = "branch";
                                branchField.id = "branch";
                                branchField.placeholder = "Name of branch";
                                branchField.setAttribute("readonly", "")
                                if (isSessionExists && storedBranchValue && storedBranchStatus == "New Branch") {
                                    branchField.style.border = "1px solid #dc3545"
                                    branchField.style.outline = "1px solid #dc3545"

                                    branchField.addEventListener('focus', function() {
                                        branchField.style.border = ""
                                        branchField.style.outline = ""
                                        branchErrorElement.classList.add("d-none")
                                    })
                                    // livelihood.required = true
                                    // livelihoodBtn.required = true
                                }

                                const transferSelect = document.createElement("select");
                                transferSelect.id = "transferBranch";
                                transferSelect.name = "transferBranch";
                                transferSelect.classList.add("form-select");
                                transferSelect.classList.add("readonly-select");
                                transferSelect.addEventListener("mousedown", function(e) {
                                    e.preventDefault();
                                });
                                transferSelect.addEventListener("keydown", function(e) {
                                    e.preventDefault();
                                });
                                transferRadio.setAttribute("readonly", "");

                                const warehouseInput = document.createElement("input");
                                warehouseInput.type = "text";
                                warehouseInput.classList.add("form-control");
                                warehouseInput.name = "warehouse";
                                warehouseInput.id = "warehouseBranch";
                                warehouseInput.placeholder = "Name of warehouse";
                                warehouseInput.setAttribute("readonly", "")
                                if (isSessionExists && storedBranchValue && storedBranchStatus == "Warehouse") {
                                    warehouseInput.style.border = "1px solid #dc3545"
                                    warehouseInput.style.outline = "1px solid #dc3545"

                                    warehouseInput.addEventListener('focus', function() {
                                        warehouseInput.style.border = ""
                                        warehouseInput.style.outline = ""
                                        branchErrorElement.classList.add("d-none")
                                    })
                                    // livelihood.required = false
                                    // livelihoodBtn.required = false
                                }

                                function populateSelect() {
                                    transferSelect.innerHTML = "";

                                    branchData.forEach(branch => {
                                        const option = document.createElement("option");
                                        option.value = branch.BranchName;
                                        option.textContent = branch.BranchName;
                                        transferSelect.appendChild(option);
                                        if (isSessionExists && storedBranchValue && storedBranchStatus == "Transfer") {
                                            transferSelect.style.border = "1px solid #dc3545";
                                            transferSelect.style.outline = "1px solid #dc3545";
                                        }
                                    });

                                    const savedBranch = localStorage.getItem("selectedBranch");
                                    if (savedBranch) {
                                        const optionsToDisable = <?php echo json_encode($warehouses); ?>;

                                        if (optionsToDisable.includes(savedBranch)) {
                                            toggleInputs(true)
                                        } else {
                                            transferSelect.value = savedBranch;
                                            toggleInputs(false)
                                        }
                                    } else if (presetBranch) {
                                        transferSelect.value = presetBranch;
                                        // transferSelect.setAttribute("disabled", "true")
                                    }

                                    if (!transferSelect.value && transferSelect.options.length > 0) {
                                        transferSelect.value = transferSelect.options[0].value;
                                        // transferSelect.setAttribute("disabled", "true")
                                    }
                                }

                                newBranchRadio.addEventListener("change", function() {
                                    if (newBranchRadio.checked) {
                                        if (branchFieldContainer.contains(transferSelect)) {
                                            transferSelect.value = '';
                                        }

                                        if (branchFieldContainer.contains(warehouseInput)) {
                                            warehouseInput.value = '';
                                        }

                                        if (branchFieldContainer.contains(warehouseInput)) {
                                            branchFieldContainer.removeChild(warehouseInput);
                                        }

                                        if (!branchFieldContainer.contains(branchField)) {
                                            branchFieldContainer.appendChild(branchField);
                                        }
                                        branchField.value = ""; // Clear any existing value in the input field

                                        if (branchFieldContainer.contains(transferSelect)) {
                                            branchFieldContainer.removeChild(transferSelect);
                                        }

                                        document.getElementById("cncm").value = "";
                                        document.getElementById("cncm_contact").value = "";
                                        // livelihood.required = true
                                        // livelihoodBtn.required = true
                                    }
                                });

                                transferRadio.addEventListener("change", function() {
                                    if (transferRadio.checked) {
                                        if (branchFieldContainer.contains(branchField)) {
                                            branchField.value = ''; // Clear the input value before removing it
                                        }

                                        if (!branchFieldContainer.contains(transferSelect)) {
                                            branchFieldContainer.appendChild(transferSelect);
                                            populateSelect();
                                        }

                                        transferSelect.value = transferSelect.options[0].value;

                                        if (branchFieldContainer.contains(branchField)) {
                                            branchFieldContainer.removeChild(branchField);
                                        }

                                        if (branchFieldContainer.contains(warehouseInput)) {
                                            warehouseInput.value = '';
                                        }

                                        if (branchFieldContainer.contains(warehouseInput)) {
                                            branchFieldContainer.removeChild(warehouseInput);
                                        }

                                        document.getElementById("cncm").value = "";
                                        document.getElementById("cncm_contact").value = "";
                                    }
                                });

                                warehouseRadio.addEventListener('change', function() {
                                    if (warehouseRadio.checked) {
                                        warehouseInput.required = true
                                        if (branchFieldContainer.contains(warehouseInput)) {
                                            warehouseInput.value = ''; // Clear the input value before removing it
                                        }

                                        if (!branchFieldContainer.contains(warehouseInput)) {
                                            branchFieldContainer.appendChild(warehouseInput);
                                        }

                                        if (branchFieldContainer.contains(branchField)) {
                                            branchField.value = ''; // Clear the input value before removing it
                                        }

                                        if (branchFieldContainer.contains(branchField)) {
                                            branchFieldContainer.removeChild(branchField);
                                        }

                                        if (branchFieldContainer.contains(transferSelect)) {
                                            branchFieldContainer.removeChild(transferSelect);
                                        }

                                        if (branchFieldContainer.contains(transferSelect)) {
                                            transferSelect.value = ''; // Clear the value of select before removing it
                                        }
                                        document.getElementById("cncm").value = "";
                                        document.getElementById("cncm_contact").value = "";
                                    }
                                })

                                // Initial check based on branch status
                                if (newBranchRadio.checked) {

                                    branchFieldContainer.appendChild(branchField);
                                    branchField.value = presetBranch || "";

                                } else if (transferRadio.checked) {

                                    branchFieldContainer.appendChild(transferSelect);
                                    populateSelect();

                                } else {
                                    if (warehouseRadio.checked) {
                                        branchFieldContainer.appendChild(warehouseInput);
                                        warehouseInput.value = presetBranch || "";
                                    }
                                }
                            });
                        </script>
                        <div class="d-block col-12 col-md-5 mx-auto">
                            <div>
                                <label for="area" class="fw-bold">Area/Region</label>
                                <br />
                                <input type="text" name="area" id="area" required class="form-control mt-1" placeholder="Ex. NCR" value="<?php echo $area ?>" readonly />
                            </div>
                            <div class="d-block d-md-block d-lg-flex col my-3 gap-3 gap-md-5 align-items-start mt-4 justify-content-between">
                                <div class="d-block pt-2">
                                    <?php

                                    if ($ownership == "Rental") {
                                        echo '<div class="d-block form-check">
                                                <input type="radio" class="form-check-input no-uppercase" name="ownership" value="Company Owned" id="owned" />
                                                <label for="owned" class="fw-semibold form-check-label">Company Owned</label>
                                            </div>
                                            <div class="d-flex form-check">
                                                <input type="radio" checked class="form-check-input no-uppercase" name="ownership" value="Rental" id="rental" />
                                                <label for="rental" class="fw-semibold form-check-label ms-2">Rental</label>
                                            </div>';
                                    } else {
                                        echo '
                                            <div class="d-block form-check">
                                                <input type="radio" checked class="form-check-input no-uppercase" name="ownership" value="Company Owned" id="owned" />
                                                <label for="owned" class="fw-semibold form-check-label">Company Owned</label>
                                            </div>
                                            <div class="d-flex form-check">
                                                <input type="radio" class="form-check-input no-uppercase" name="ownership" value="Rental" id="rental" />
                                                <label for="rental" class="fw-semibold form-check-label ms-2">Rental</label>
                                            </div>';
                                    }

                                    ?>
                                </div>
                                <div class="mt-3 mt-md-0">
                                    <span class="fw-bold">Target Date <span class="text-danger">*</span></span>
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

                                            foreach ($months as $month) {
                                                if ($mnth == $month) {
                                                    echo '<option value="' . $month . '" selected>' . $month . '</option>';
                                                } else {
                                                    echo '<option value="' . $month . '">' . $month . '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                        <select name="yr" id="yr" class="form-select dates w-auto" <?php if (isset($_SESSION['year']) || isset($_SESSION['shortMonth'])) echo 'style="border: 1px solid #dc3545; outline: 1px solid #dc3545"' ?>>
                                            <?php

                                            $startYear = $yr;
                                            $endYear = 2050;

                                            $years = array();

                                            for ($year = $startYear; $year <= $endYear; $year++) {
                                                $years[] = $year;
                                            }

                                            foreach ($years as $year) {
                                                if ($year == $yr) {
                                                    echo '<option value=' . $year . ' selected>' . $year . '</option>';
                                                } else {
                                                    echo '<option value=' . $year . '>' . $year . '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const monthSelect = document.getElementById('mnth');
                                            const yearSelect = document.getElementById('yr');

                                            const initialYear = <?php echo json_encode($yr); ?>; // Initial year value from PHP

                                            function fetchTargetYear(monthNum) {
                                                fetch('api/targetYear.php', {
                                                        method: 'POST',
                                                        headers: {
                                                            'Content-Type': 'application/json'
                                                        },
                                                        body: JSON.stringify({
                                                            month_num: monthNum
                                                        })
                                                    })
                                                    .then(response => response.json())
                                                    .then(data => {
                                                        if (data.year) {
                                                            adjustYearDropdown(data.year);
                                                        } else {
                                                            console.error('Error: Invalid data returned from API');
                                                        }
                                                    })
                                                    .catch(error => console.error('Error fetching target year:', error));
                                            }

                                            function adjustYearDropdown(targetYear) {
                                                const endYear = 2050;
                                                const selectedYear = <?php echo json_encode((int)$yr); ?>; // Get $yr from PHP as a number

                                                const years = [];

                                                // Ensure the range starts at the lesser of selectedYear or targetYear
                                                const startYear = Math.min(selectedYear, targetYear);

                                                for (let year = startYear; year <= endYear; year++) {
                                                    years.push(year);
                                                }

                                                // Clear existing year options
                                                yearSelect.innerHTML = '';

                                                years.forEach(year => {
                                                    const option = document.createElement('option');
                                                    option.value = year;
                                                    option.textContent = year;

                                                    // Set selected year to the one from PHP
                                                    if (year === selectedYear) {
                                                        option.selected = true;
                                                    }

                                                    yearSelect.appendChild(option);
                                                });
                                            }

                                            monthSelect.addEventListener('change', function() {
                                                const monthIndex = monthSelect.selectedIndex; // 0-based month index
                                                fetchTargetYear(monthIndex);
                                            });

                                            // Initial population of the year dropdown on page load
                                            fetchTargetYear(monthSelect.selectedIndex);
                                        });
                                    </script>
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
                                <input type="text" name="rm" id="rm" class="form-control" placeholder="Enter name" value="<?php echo $regional_manager ?>" readonly />
                            </div>
                            <div>
                                <label for="rm_contact" class="fw-bold mb-1">Contact Number <span class="text-danger">*</span> </label>
                                <br />
                                <input type="tel" name="rm_contact" id="rm_contact" maxlength="11" minlength="11" required class="form-control" placeholder="Ex. 09XX-XXX-XXXX" value="<?php echo $rm_contact ?>" oninput="autoFormatPhone(this)" />
                            </div>
                        </div>
                        <div class="d-block col-12 col-md-3 mt-3 mt-md-0">
                            <div class="mb-2">
                                <label for="bm" class="fw-bold mb-1" id="bm_label">Branch Manager <?php echo ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses))) ? '' : '<span class="text-danger">*</span>'  ?></label>
                                <br />
                                <input type="text" name="bm" id="bm" class="form-control manager" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" value="<?php echo $branch_manager ?>" maxlength="25" required oninput="checkManagers()" <?php echo ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses))) ? 'disabled' : '' ?> placeholder="Enter name" />
                            </div>
                            <div>
                                <label for="bm_contact" class="fw-bold mb-1" id="bm_contact_label">Contact Number <?php echo ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses))) ? '' : '<span class="text-danger">*</span>'  ?></label>
                                <br />
                                <input type="tel" name="bm_contact" id="bm_contact" maxlength="11" minlength="11" class="form-control" value="<?php echo $bm_contact ?>" required oninput="autoFormatPhone(this)" <?php echo ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses))) ? 'disabled' : '' ?> placeholder="Ex. 09XX-XXX-XXXX" />
                            </div>
                        </div>
                        <div class="d-block col-12 col-md-3 mt-3 mt-md-0">
                            <div class="mb-2">
                                <label for="cncm" class="fw-bold mb-1" id="cnc_label"><?php echo ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses))) ? 'Warehouseman' : 'CNC Manager' ?> <span class="text-danger">*</span></label>
                                <br />
                                <?php
                                if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses))) {
                                    echo '<input type="text" name="cncm" id="cncm" class="form-control manager" value="' . $whsman . '" pattern="[A-Za-z\s]+" placeholder="Enter name" title="Only letters and white spaces are allowed" maxlength="25" oninput="checkManagers()" required >';
                                } else {
                                    echo '<input type="text" name="cncm" id="cncm" class="form-control manager" value="' . $cnc_manager . '" pattern="[A-Za-z\s]+" placeholder="Enter name" title="Only letters and white spaces are allowed" maxlength="25" oninput="checkManagers()" required >';
                                }
                                ?>
                            </div>
                            <div>
                                <label for="cncm_contact" class="fw-bold mb-1" id="cnc_contact_label">Contact Number <span class="text-danger">*</span></label>
                                <br />
                                <?php
                                if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses))) {
                                    echo '<input type="tel" name="cncm_contact" id="cncm_contact" maxlength="11" minlength="11" class="form-control" placeholder="Ex. 09XX-XXX-XXXX" value="' . $whsman_contact . '" oninput="autoFormatPhone(this)" required >';
                                } else {
                                    echo '<input type="tel" name="cncm_contact" id="cncm_contact" maxlength="11" minlength="11" class="form-control" placeholder="Ex. 09XX-XXX-XXXX" value="' . $cncm_contact . '" required oninput="autoFormatPhone(this)" required />';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- COMPANY AND BANKS -->
                    <div class="d-block d-md-flex justify-content-center align-items-start px-md-3 px-lg-5 pt-4 mx-auto">
                        <div class="d-block col">
                            <div>
                                <h3 class="fw-bold">Company: </h3>
                            </div>
                            <div class="d-block me-3">
                                <?php

                                $compset = $conn->prepare("SELECT companyName FROM company");
                                $compset->execute();

                                $prprtySet = $conn->prepare("SELECT name FROM property");
                                $prprtySet->execute();

                                $compContainer = $compset->fetchAll(PDO::FETCH_OBJ);

                                $propertyContainer = $prprtySet->fetchAll(PDO::FETCH_OBJ);

                                if (count($compContainer) > 0) {
                                    foreach ($compContainer as $firm) {
                                        $firm = $firm->companyName;

                                        if ($company == $firm) {
                                            echo '<div class="d-flex align-items-start gap-1 col">
                                        <input type="radio" checked name="company" class="form-check-input no-uppercase" value="' . $firm . '" id="' . $firm . '">
                                        <label for="' . $firm . '" class="fw-semibold">' . $firm . '</label>
                                    </div>';
                                        } else {
                                            echo '<div class=""d-flex align-items-start gap-1 col">
                                     <input type="radio" name="company" class="form-check-input no-uppercase" value="' . $firm . '" id="' . $firm . '">
                                     <label for="' . $firm . '" class="fw-semibold">' . $firm . '</label>
                                 </div>';
                                        }
                                    }
                                } else {
                                    echo '';
                                }
                                echo '</div>';
                                echo '<div class="col mt-4">';
                                echo '<h5 class="fw-bold text-uppercase">Property name (if owned):</h5>';
                                foreach ($propertyContainer as $prprty) {
                                    $prprty = $prprty->name;

                                    if ($property == $prprty) {
                                        echo '<div class=""d-flex gap-1 col">
                                    <input type="radio" checked name="prprty" class="form-check-input no-uppercase" value="' . $prprty . '" id="' . $prprty . '">
                                    <label for="' . $prprty . '" class="fw-semibold">' . $prprty . '</label>
                                </div>';
                                    } else {
                                        echo '<div class=""d-flex gap-1 col">
                                    <input type="radio" name="prprty" class="form-check-input no-uppercase" value="' . $prprty . '" id="' . $prprty . '">
                                    <label for="' . $prprty . '" class="fw-semibold">' . $prprty . '</label>
                                </div>';
                                    }
                                }
                                echo '</div>';
                                ?>
                            </div>
                            <!-- PAYMENT CENTERS -->
                            <div class="d-block mt-3 mt-md-0 col me-3">
                                <div class="d-flex justify-content-between align-items-baseline gap-3">
                                    <h3 class="fw-bold">Nearest Bank:</h3>
                                    <p class="text-end">Distance (Km):</p>
                                </div>
                                <div class="d-block">
                                    <div id="distContainer">
                                        <?php

                                        $centers = explode(",", $bank);
                                        $distance = explode(",", $distance);

                                        $bankLists = $conn->prepare("SELECT id, bankName FROM bank WHERE removed = 0");
                                        $bankLists->execute();
                                        $banks = $bankLists->fetchAll(PDO::FETCH_OBJ);

                                        $tmpBanks = $conn->prepare("SELECT temp_banks, temp_distance FROM temp_payment WHERE user_id = :user_id");
                                        $tmpBanks->bindParam(":user_id", $user_id);
                                        $tmpBanks->execute();

                                        $fetchTmpBanks = $tmpBanks->fetch(PDO::FETCH_OBJ); // Fetch single object

                                        $temp_banks = '';
                                        $temp_distance = '';

                                        if ($fetchTmpBanks) {
                                            $temp_banks = $fetchTmpBanks->temp_banks;
                                            $temp_distance = $fetchTmpBanks->temp_distance;
                                        }

                                        $tmpBnk = $temp_banks ? explode(",", $temp_banks) : [];  // If $temp_banks is not empty, explode it
                                        $tmpDst = $temp_distance ? explode(",", $temp_distance) : [];  // If $temp_distance is not empty, explode it

                                        for ($i = 0; $i < count($banks); $i++) {
                                            $bankName = trim($banks[$i]->bankName);  // Get the bank name from the $banks array

                                            if (!empty($tmpBnk)) {
                                                $checked = in_array($bankName, $tmpBnk) ? 'checked' : '';  // If match, check the checkbox
                                            } else {
                                                $checked = in_array($bankName, $centers) ? 'checked' : '';
                                            }

                                            $distanceValue = '';
                                            if (!empty($tmpBnk)) {
                                                if (in_array($bankName, $tmpBnk)) {
                                                    // Get the index of the current bankName in the tmpBnk array
                                                    $index = array_search($bankName, $tmpBnk);
                                                    if ($index !== false && isset($tmpDst[$index])) {
                                                        $distanceValue = $tmpDst[$index];  // Get the corresponding distance from the temp_distance array
                                                    }
                                                }
                                            } elseif (in_array($bankName, $centers)) {
                                                $index = array_search($bankName, $centers);
                                                if ($index !== false && isset($distance[$index])) {
                                                    $distanceValue = $distance[$index];  // Get the corresponding distance from the distance array
                                                }
                                            }

                                            $displayStyle = $distanceValue === '' ? 'visibility: hidden;' : ''; // Make invisible if no distance
                                            $requiredAttr = ($checked && $distanceValue === '') ? 'required' : ''; // Add 'required' if checkbox is checked and input is empty

                                            echo '<div class="d-flex align-items-start">
                                                <input type="checkbox" name="bank[]" class="form-check-input no-uppercase" value="' . $bankName . '" id="dist_0' . $i . '" ' . $checked . ' onchange="checkDistance(' . $i . ')" ' . ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses)) ? "disabled" : "") . '>
                                                <label for="dist_0' . $i . '" class="fw-semibold ms-1">' . $bankName . '</label>
                                                <input type="number" class="form-control w-25 ms-auto my-1 distance-input" style="height: 20px;' . $displayStyle . '" name="distance[]" id="checkInput_0' . $i . '" value="' . ($distanceValue !== '' ? $distanceValue : '1') . '" max="10" min="1" maxlength="3" ' . $requiredAttr . '/>
                                            </div>';
                                        }
                                        ?>
                                        <div class="text-end invisible" id="errorDistance">
                                            <strong class="text-danger">Invalid distance (Max of 10 km)</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- TELECOM -->
                            <div class="d-block mt-2 mt-md-0 col-md-3">
                                <div class="d-block col">
                                    <div>
                                        <h3 class="fw-bold">Telco:</h3>
                                    </div>
                                    <div class="d-block">
                                        <?php

                                        if ($telcom == "" || $telcom == NULL || empty($telcom)) {
                                            $telecom = [];
                                        } else {
                                            $telecom = explode(",", $telcom);
                                        }

                                        $telcoLists = $conn->prepare("SELECT telco FROM telco WHERE removed = 0");
                                        $telcoLists->execute();

                                        $telco = $telcoLists->fetchAll(PDO::FETCH_OBJ);

                                        $containTelco = array();

                                        if (count($telco) > 0) {
                                            foreach ($telco as $tlc) {
                                                $tlc = $tlc->telco;
                                                $containTelco[] = $tlc;
                                            }
                                        }

                                        $totalTelco = count($telco);
                                        $totalTelecom = count($telecom);

                                        $telcoOptions = $totalTelco + $totalTelecom;

                                        for ($i = 0; $i < ($telcoOptions - $totalTelco); $i++) {
                                            if (!empty($telecom[$i])) {
                                                if (in_array($telecom[$i], $containTelco)) {
                                                    echo '<div>
                                                    <input type="checkbox" checked name="telco[]" class="form-check-input no-uppercase" value="' . $telecom[$i] . '" id="' . $telecom[$i] . '">
                                                    <label for="' . $telecom[$i] . '" class="fw-semibold">' . $telecom[$i] . '</label>
                                                    </div>';
                                                } else {
                                                    echo '<div>
                                                    <input type="checkbox" checked name="telco[]" class="form-check-input no-uppercase" value="' . $telecom[$i] . '" id="' . $telecom[$i] . '">
                                                    <label for="' . $telecom[$i] . '" class="fw-semibold">' . $telecom[$i] . '</label>
                                                    </div>';
                                                }
                                            }
                                        }

                                        for ($j = 0; $j < ($telcoOptions - $totalTelecom); $j++) {
                                            if (!in_array($containTelco[$j], $telecom)) {
                                                echo '<div class="d-flex gap-1 col">
                                                <input type="checkbox" name="telco[]" class="form-check-input no-uppercase" value="' . $containTelco[$j] . '" id="' . $containTelco[$j] . '">
                                                <label for="' . $containTelco[$j] . '" class="fw-semibold">' . $containTelco[$j] . '</label>
                                            </div>';
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- POPULATION AND HOUSEHOLD -->
                    <div class="d-block d-md-flex justify-content-start align-items-start px-md-3 px-lg-5 gap-3 gap-lg-5 col-lg-8">
                        <div class="d-block mt-3 mt-lg-0 col-lg-6">
                            <label for="population" class="fw-bold" id="population_label">Population <?php echo ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses))) ? '' : '<span class="text-danger">*</span>' ?></label>
                            <input type="text" class="form-control mt-1" name="population" id="population" style="width: auto" placeholder="Enter population" maxlength="8" value="<?php echo !empty($population) ? $population : '' ?>" required <?php echo isset($whsman) && !empty($whsman) ? 'disabled' : '' ?>>
                        </div>
                        <div class="d-block mt-3 mt-lg-0 col-lg-6 mt-3 mt-lg-0">
                            <label for="household" class="fw-bold" id="household_label">Household <?php echo ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses))) ? '' : '<span class="text-danger">*</span>' ?></label>
                            <input type="text" class="form-control mt-1" name="household" id="household" style="width: auto" placeholder="Enter household" maxlength="8" value="<?php echo $household ?>" required <?php echo isset($whsman) && !empty($whsman) ? 'disabled' : '' ?>>
                        </div>
                    </div>
                    <!-- LIVELIHOOD AND COMPETITORS -->
                    <div class="d-block d-md-flex justify-content-between align-items-baseline px-md-3 px-lg-5 gap-3 mx-auto mt-3">
                        <div class="d-block mt-3 mt-md-0 col-md-6">
                            <div class="d-block mt-3 mt-lg-0">
                                <label for="livelihood" class="fw-bold" id="livelihood_label">Livelihood <?php echo isset($whsman) && empty($whsman) ? '<span class="text-danger">*</span>' : "" ?></label>
                                <div class="d-flex gap-1">
                                    <textarea name="livelihood" id="livelihood" class="form-control mt-1 flex-grow-1 overall-progress" style="resize: none; overflow-y:auto; width: auto; height: 80px" required <?php echo isset($whsman) && !empty($whsman) ? 'disabled' : '' ?> readonly><?php echo !empty($livelihood) ? $livelihood : '' ?></textarea>
                                    <button type="button" class="btn btn-secondary h-auto align-self-start" id="toggleLivelihood" data-bs-toggle="modal" data-bs-target="#livelihoodModal"><i class="bi bi-plus"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="d-block mt-3 mt-md-0 col-md-4 col-lg-3">
                            <div class="col">
                                <h3 class="fw-bold">Competitors:</h3>
                            </div>
                            <div class="d-block">
                                <?php

                                if (isset($_SESSION['existingFirm'])) {
                                    $alertTitle = "Firm already exists!";
                                    $alertText = "Please change the firm name.";
                                }

                                if ($firms == "" || $firms == NULL || empty($firms)) {
                                    $firms = [];
                                } else {
                                    $firms = explode(",", $firms);
                                }

                                $firmLists = $conn->prepare("SELECT competitor FROM competitors WHERE removed = 0");
                                $firmLists->execute();

                                $firm = $firmLists->fetchAll(PDO::FETCH_OBJ);

                                $firmContainer = array();

                                if (count($firm) > 0) {
                                    foreach ($firm as $frm) {
                                        $frm = $frm->competitor;
                                        $firmContainer[] = $frm;
                                    }
                                }

                                $totalFirms = count($firm);
                                $totalCompetitors = count($firms);

                                $firmOptions = $totalFirms + $totalCompetitors;

                                for ($j = 0; $j < ($firmOptions - $totalCompetitors); $j++) {
                                    if (!in_array($firmContainer[$j], $firms)) {
                                        echo '<div class="d-flex gap-1 col">
                                            <input type="checkbox" name="firms[]" class="form-check-input no-uppercase" value="' . $firmContainer[$j] . '" id="' . $firmContainer[$j] . '" ' . ($branch_status == "Warehouse" && ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? 'disabled' : '') . '>
                                            <label for="' . $firmContainer[$j] . '" class="fw-semibold">' . $firmContainer[$j] . '</label>
                                        </div>';
                                    }
                                }
                                for ($i = 0; $i < ($firmOptions - $totalFirms); $i++) {
                                    if (!empty($firms[$i])) {
                                        if (in_array($firms[$i], $firmContainer)) {

                                            echo '<div class="d-flex gap-1 col">
                                                    <input type="checkbox" checked name="firms[]" class="form-check-input no-uppercase" value="' . $firms[$i] . '" id="' . $firms[$i] . '">
                                                    <label for="' . $firms[$i] . '" class="fw-semibold">' . $firms[$i] . '</label>
                                                </div>';
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- ADDRESS -->
                    <div class="d-block pb-3 px-md-3 px-lg-5 mx-auto mt-3">
                        <div>
                            <h3 class="fw-bold">Address:</h3>
                        </div>
                        <div class="fw-bold text-danger d-none" id="rejected">This address was previously proposed, but it may have been rejected.</div>
                        <div class="fw-bold text-danger d-none" id="approved">This address is already in use, please try a different location.</div>
                        <div>
                            <div class="d-block d-md-flex justify-content-evenly gap-md-3 gap-lg-5">
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="province" id="province_label" class="fw-bold form-label address-label">Province <span class="text-danger">*</span></label>
                                    <select name="prov_code" id="province" class="form-control address" required>
                                        <?php
                                        $prv = $server->prepare("SELECT Code, Name FROM PHR1 ORDER BY Name");
                                        $prv->execute();
                                        $province = $prv->fetchAll(PDO::FETCH_OBJ);
                                        if ($prvnName == NULL) {
                                            echo '<option value="" selected>Select Province</option>';
                                        }
                                        if (count($province) > 0) {
                                            if ($prvnName !== NULL || !empty($prvnName) || $prvnName != '') {
                                                foreach ($province as $prov) {
                                                    if ($prvnName == $prov->Name) {
                                                        if ($prvnName != NULL || $prvnName != '') {
                                                            echo '<option value=' . $prvncode . ' selected>' . $prvnName . '</option>';
                                                        }
                                                    } else {
                                                        echo '<option value=' . $prov->Code . '>' . $prov->Name . '</option>';
                                                    }
                                                }
                                            } else {
                                                foreach ($province as $prov) {
                                                    echo '<option value=' . $prov->Code . '>' . $prov->Name . '</option>';
                                                }
                                            }
                                        } else {
                                            echo 'System under maintenance!';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="mncplty_code" id="municipality_label" class="fw-bold form-label address-label">Municipality <span class="text-danger">*</span></label>
                                    <select name="mncplty_code" id="municipality" class="form-control address" required>
                                        <?php

                                        $MncLists = $server->prepare("SELECT Code, Name FROM PHR2 WHERE PRVCode = :PRVCode ORDER BY Name");
                                        $MncLists->bindParam(":PRVCode", $prvncode);
                                        $MncLists->execute();
                                        $fetchMncs = $MncLists->fetchAll(PDO::FETCH_OBJ);

                                        if ($town != NULL || !empty($town)) {
                                            foreach ($fetchMncs as $mnc_item) {
                                                if ($town == $mnc_item->Name) {
                                                    if ($town != NULL || $town != '') {
                                                        echo '<option value="' . $townCode . '" selected>' . $town . '</option>';
                                                    }
                                                } else {
                                                    echo '<option value="' . $mnc_item->Code . '">' . $mnc_item->Name . '</option>';
                                                }
                                            }
                                        } else {
                                            if (!empty($prvnName) || $prvnName != NULL) {
                                                echo '<option value="" selected>Select Municipality</option>';
                                            } else {
                                                echo '<option value="">Select Province first</option>';
                                            }
                                            foreach ($fetchMncs as $mnc_item) {
                                                echo '<option value="' . $mnc_item->Code . '">' . $mnc_item->Name . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="zip" class="fw-bold form-label">Zip Code <span class="text-danger">*</span></label>
                                    <input type="tel" name="zip" id="zip" class="form-control" pattern="\d+" maxlength="4" placeholder="XXXX" value="<?php echo $zip_code ?>" required />
                                </div>
                            </div>
                            <div class="d-block d-md-flex justify-content-evenly gap-md-3 gap-lg-5 mt-0 mt-md-3">
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="brgy" id="brgy_label" class="fw-bold form-label address-label">Barangay <span class="text-danger">*</span></label>
                                    <select name="brgy_code" id="brgy" class="form-control address" required>
                                        <?php
                                        $BrgyLists = $server->prepare("SELECT Code, Name FROM PHR3 WHERE TCCode = :TCCode ORDER BY Name");
                                        $BrgyLists->bindParam(":TCCode", $townCode);
                                        $BrgyLists->execute();
                                        $fetchBrgys = $BrgyLists->fetchAll(PDO::FETCH_OBJ);

                                        if ($Brgy != NULL || !empty($Brgy)) {
                                            foreach ($fetchBrgys as $brgy_item) {
                                                if ($Brgy == $brgy_item->Name) {
                                                    if ($Brgy != NULL || $Brgy != '') {
                                                        echo '<option value="' . $brgyCode . '" selected>' . $Brgy . '</option>';
                                                    }
                                                } else {
                                                    echo '<option value="' . $brgy_item->Code . '">' . $brgy_item->Name . '</option>';
                                                }
                                            }
                                        } else {
                                            echo '<option value="" selected>Select Municipality first</option>';
                                            foreach ($fetchBrgys as $brgy_item) {

                                                echo '<option value="' . $brgy_item->Code . '">' . $brgy_item->Name . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="st" class="fw-bold form-label address-label">Street <span class="text-danger">*</span></label>
                                    <input type="text" name="st" id="st" class="form-control" required placeholder="Ex. San Enrique St." value="<?php echo $street ?>" maxlength="40" minlength="5" oninput="convertToUpper(this)" />
                                </div>
                                <div class="col form-group">
                                    <label for="bldg" class="fw-bold form-label address-label">Building Name <span class="text-danger">*</span></label>
                                    <input type="text" name="bldg" id="bldg" class="form-control" required placeholder="Ex. XYZ Bldg." value="<?php echo $building ?>" maxlength="40" minlength="5" oninput="convertToUpper(this)" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- LOT AND FRONTAGE AREA -->
                    <div class="px-md-3 px-lg-5 d-block pb-4 mx-auto" id="imagesContainer">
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
                                        $alertText = "Please refer to the required lot area.";
                                        if ($target_region == $region) {
                                            echo '<strong class="text-danger lotError">Lot area should NOT be less than ' . $target_lot . ' sqm.</strong>';
                                        } else {
                                            echo '<strong class="text-danger lotError">Lot area should NOT be less than 500 sqm.</strong>';
                                        }
                                    }
                                    if (isset($_SESSION['frontage'])) {
                                        $alertTitle = "Invalid Frontage area";
                                        $alertText = "Please refer to the required frontage area.";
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
                                    $alertText = "Please refer to the required lot area.";
                                    echo '<strong class="text-danger lotError">Lot area should NOT be less than 500 sqm.</strong>';
                                }
                                if (isset($_SESSION['frontage']) == "frontage") {
                                    $alertTitle = "Invalid Frontage area";
                                    $alertText = "Please refer to the required frontage area.";
                                    echo '<strong class="text-danger frontageError">Frontage area should NOT be less than 20 sqm.</strong>';
                                }
                            }

                            ?>
                            <div class="d-block d-md-flex justify-content-between align-items-center gap-3 mt-3 col-md-5 col-lg-8">
                                <div class="col form-group col-lg-6">
                                    <label for="lot" class="fw-bold form-label">Lot area in sqm. <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control w-auto" name="lot" id="lot" <?php if (isset($_SESSION['lot'])) echo 'style="border: 1px solid #dc3545; outline: 1px solid #dc3545"' ?> oninput="limitLength(this, 5)" min="0" value="<?php echo $lot ?>" required>
                                </div>
                                <div class="col form-group col-lg-6 mt-3 mt-md-0">
                                    <label for="frontage" class="fw-bold form-label">Frontage area in sqm. <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control w-auto" name="frontage" id="frontage" <?php if (isset($_SESSION['frontage'])) echo 'style="border: 1px solid #dc3545; outline: 1px solid #dc3545"' ?> oninput="limitLength(this, 4)" min="0" value="<?php echo isset($frontage) ? $frontage : 20 ?>" required>
                                </div>
                            </div>
                            <script>
                                function limitLength(input, maxLength) {
                                    let value = input.value;
                                    if (value.length > maxLength) {
                                        input.value = value.slice(0, maxLength);
                                    }
                                }
                            </script>
                        </div>
                    </div>
                    <!-- REMARKS AND IMAGES -->
                    <div class="d-block py-2 mx-auto px-md-3 px-lg-5" id="imagesContainer">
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
                        <div class="d-block d-md-flex flex-wrap gap-md-1 gap-lg-0">
                            <?php

                            $mapImage = $mapView;
                            $frontImage =  $frontView;
                            $rightImage = $rightView;
                            $rearImage =  $rearView;
                            $leftImage =  $leftView;

                            function notFound()
                            {
                                echo "notfound.php";
                            }

                            ?>
                            <div class="col-md-6">
                                <div class="d-flex align-items-end gap-2">
                                    <div class="col-lg-8">
                                        <label for="map" class="file-label form-label fw-bold">Google Map View <span class="text-danger">*</span></label>
                                        <input type="file" accept="image/*" name="map" id="map" class="file-input form-control no-uppercase" <?php echo empty($mapView) ? 'required' : '' ?> />
                                        <input type="hidden" name="mapCopy" value="<?php echo !empty($mapView) ? basename($mapView) : '' ?>">
                                    </div>
                                    <?php
                                    if ($mapView != NULL && !empty($mapView)) {
                                        echo '<div class="mt-3 mt-md-0 w-auto">
                                            <a href="' . ($mapView ? str_replace(" ", "%20", $mapImage) : notFound()) . '" target="_blank" class="icon-link icon-link-hover text-light text-decoration-none fw-bold bg-secondary rounded px-3 py-1" data-bs-toggle="tooltip" title="View Image"> View<i class="bi bi-arrow-right mb-1"></i></a></div>';
                                    }
                                    ?>
                                </div>
                                <div id="mapError" class="error-message text-danger" style="display:none">Invalid file type. Only jpg, jpeg, or png allowed.</div>
                                <div id="mapSizeError" class="error-message text-danger" style="display:none">File size should be less than 5MB.</div>
                            </div>
                            <div class="col-md-6">
                                <div class="mt-3 mt-md-0 d-flex align-items-end gap-2">
                                    <div class="col-lg-8">
                                        <label for="front" class="file-label form-label fw-bold">Front View <span class="text-danger">*</span></label>
                                        <input type="file" accept="image/*" name="front" id="front" class="file-input form-control no-uppercase" <?php echo empty($frontView) ? 'required' : '' ?> />
                                        <input type="hidden" name="frontCopy" value="<?php echo !empty($frontView) ? basename($frontView) : '' ?>">
                                    </div>
                                    <?php
                                    if ($frontView != NULL || !empty($frontView)) {
                                        echo '<div class="mt-3 mt-md-0 w-auto">
                                            <a href="' . ($frontView ? str_replace(" ", "%20", $frontImage) : notFound()) . '" target="_blank" class="icon-link icon-link-hover text-light text-decoration-none fw-bold bg-secondary rounded px-3 py-1 icon-link icon-link-hover" data-bs-toggle="tooltip" title="View Image"> View
                                                <i class="bi bi-arrow-right mb-1"></i></a></div>';
                                    }
                                    ?>
                                </div>
                                <div id="frontError" class="error-message text-danger" style="display:none">Invalid file type. Only jpg, jpeg, or png allowed.</div>
                                <div id="frontSizeError" class="error-message text-danger" style="display:none">File size should be less than 5MB.</div>
                            </div>
                            <div class="col-md-6">
                                <div class="mt-3 mt-md-0 d-flex align-items-end gap-2">
                                    <div class="col-lg-8 mt-lg-3">
                                        <label for="right" class="file-label form-label fw-bold">Right View <span class="text-danger">*</span></label>
                                        <input type="file" accept="image/*" name="right" id="right" class="file-input form-control no-uppercase" <?php echo empty($rightView) ? 'required' : '' ?> />
                                        <input type="hidden" name="rightCopy" value="<?php echo !empty($rightView) ? basename($rightView) : '' ?>">
                                    </div>
                                    <?php

                                    if ($rightView != NULL || !empty($rightView)) {
                                        echo '<div class="mt-3 mt-md-0 w-auto">
                                            <a href="' . ($rightView ? str_replace(" ", "%20", $rightImage) : notFound()) . '" target="_blank" class="icon-link icon-link-hover text-light text-decoration-none fw-bold bg-secondary rounded px-3 py-1 icon-link icon-link-hover" data-bs-toggle="tooltip" title="View Image"> View
                                                <i class="bi bi-arrow-right mb-1"></i>
                                            </a>
                                        </div>';
                                    }
                                    ?>
                                </div>
                                <div id="rightError" class="error-message text-danger" style="display:none">Invalid file type. Only jpg, jpeg, or png allowed.</div>
                                <div id="rightSizeError" class="error-message text-danger" style="display:none">File size should be less than 5MB.</div>
                            </div>

                            <div class="col-md-6">
                                <div class="mt-3 mt-md-0 d-flex align-items-end gap-2">
                                    <div class="col-lg-8 mt-lg-3">
                                        <label for="rear" class="file-label form-label fw-bold">Rear View <span class="text-danger">*</span></label>
                                        <input type="file" accept="image/*" name="rear" id="rear" class="file-input form-control no-uppercase" <?php echo empty($rearView) ? 'required' : '' ?> />
                                        <input type="hidden" name="rearCopy" value="<?php echo !empty($rearView) ? basename($rearView) : '' ?>">
                                    </div>
                                    <?php

                                    if ($rearView != NULL || !empty($rearView)) {
                                        echo '<div class="mt-3 mt-md-0 w-auto">
                                                <a href="' . ($rearView ? str_replace(" ", "%20", $rearImage) : notFound()) . '" target="_blank" class="icon-link icon-link-hover text-light text-decoration-none fw-bold bg-secondary rounded px-3 py-1 icon-link icon-link-hover" data-bs-toggle="tooltip" title="View Image"> View
                                                    <i class="bi bi-arrow-right mb-1"></i>
                                                </a>
                                            </div>';
                                    }
                                    ?>
                                </div>
                                <div id="rearError" class="error-message text-danger" style="display:none">Invalid file type. Only jpg, jpeg, or png allowed.</div>
                                <div id="rearSizeError" class="error-message text-danger" style="display:none">File size should be less than 5MB.</div>
                            </div>
                            <div class="col-md-6">
                                <div class="mt-3 mt-md-0 d-flex align-items-end gap-2">
                                    <div class="col-lg-8 mt-lg-3">
                                        <label for="left" class="file-label form-label fw-bold">Left View <span class="text-danger">*</span></label>
                                        <input type="file" accept="image/*" name="left" id="left" class="file-input form-control no-uppercase" <?php echo !empty($leftView) ? 'value="' . $leftView . '"' : 'required' ?> />
                                        <input type="hidden" name="leftCopy" value="<?php echo !empty($leftView) ? basename($leftView) : '' ?>">
                                    </div>
                                    <?php

                                    if ($leftView != NULL || !empty($leftView)) {
                                        echo '<div class="mt-3 mt-md-0">
                                            <a href="' . ($leftView ? str_replace(" ", "%20", $leftImage) : notFound()) . '" target="_blank" class="icon-link icon-link-hover text-light text-decoration-none fw-bold bg-secondary rounded px-3 py-1 icon-link icon-link-hover" data-bs-toggle="tooltip" title="View Image"> View
                                                <i class="bi bi-arrow-right mb-1"></i>
                                            </a>
                                        </div>';
                                    }
                                    ?>
                                </div>
                                <div id="leftError" class="error-message text-danger" style="display:none">Invalid file type. Only jpg, jpeg, or png allowed.</div>
                                <div id="leftSizeError" class="error-message text-danger" style="display:none">File size should be less than 5MB.</div>
                            </div>
                            <div class="col-md-6">
                                <div class="mt-3 mt-md-0 d-md-flex align-items-end gap-2">
                                    <div class="col-md-12 col-lg-8 mt-lg-3">
                                        <label for="landmark" class="file-label form-label fw-bold">Landmark <span class="text-danger">*</span> (Maximum of 3 Images)</label>
                                        <input type="file" accept="image/*" name="landmark[]" id="landmark" multiple class="file-input form-control no-uppercase"
                                            <?php if (isset($_SESSION['quantity'])) echo 'style="border: 1px solid #dc3545; outline: 1px solid #dc3545"';
                                            echo (isset($dissect) && count($dissect) > 0) ? '' : 'required' ?> />
                                        <input type="hidden" name="landmarkCopy" value="<?php echo !empty($landmarkView) ? $landmarkView : '' ?>">
                                    </div>
                                    <div class="mt-3 d-flex gap-1">
                                        <?php

                                        if ($landmarkView) {
                                            $index = 0;
                                            foreach ($dissect as $item) {
                                                $landmark = trim($item);
                                                $landmark ? $landmark : notFound();
                                                echo '<a href="' . str_replace(" ", "%20", $landmark) . '" target="_blank" class="text-light text-decoration-none fw-bold bg-secondary rounded px-3 py-1 icon-link icon-link-hover w-auto" data-bs-toggle="tooltip" title="View Image">' . $index + 1 . '</a>';
                                                $index++;
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div id="landmarkError" class="error-message text-danger" style="display:none">Invalid file type. Only jpg, jpeg, or png allowed.</div>
                                <div id="landmarkSizeError" class="error-message text-danger" style="display:none">File size should be less than 5MB.</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h3 class="fw-bold">Remarks:</h3>
                        </div>
                        <div class="form-floating">
                            <textarea name="remarks" id="remarks" class="form-control" maxlength="200" placeholder="Type your remarks here..." style="height: 100px" value="<?php echo $remarks ?>"><?php echo $remarks ?></textarea>
                            <label for="remarks" class="form-label">Type your remarks here...</label>
                        </div>
                        <div class="d-flex gap-3 mt-4">
                            <button class="btn btn-primary w-100" name="updateForm" type="submit" id="updateButton">Submit Proposal</button>
                            <button class="btn btn-primary w-100" id="draft" name="draft" type="submit">Save as Draft</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php include("layout/footer.php") ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('form');
            const updateButton = document.getElementById("updateButton")
            updateButton.addEventListener("click", function() {
                const requiredFields = document.querySelectorAll("input[required], select[required], textarea[required");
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
                        return
                    }
                }
            })

            form.addEventListener('submit', function(e) {
                // Determine which button was clicked
                const clickedButton = document.activeElement;

                // Disable both buttons AFTER the form starts submitting
                console.log('Drafts has been submitted!');
                setTimeout(() => {
                    // updateFormButton.disabled = true;
                }, 10);
            });
        });
        window.onload = function() {
            <?php if ($form_processing) { ?>
                const updateButton = document.getElementById('updateButton');
                const draftButton = document.getElementById('draft');
                updateButton.disabled = true;
                draftButton.disabled = true;
            <?php } ?>

            let householdInput = document.getElementById("household")
            let livelihoodInput = document.getElementById("livelihood");
            let livelihoodBtn = document.getElementById("toggleLivelihood")
            if (householdInput.disabled == true) {
                livelihoodInput.disabled = true
                livelihoodBtn.disabled = true
            }
        };

        let rejectedBranchData = <?php echo json_encode($rejectedBranchData ?: []); ?>;
        let branchWarning = <?php echo json_encode($rejectedBranchValidation ?: ''); ?>;

        let rejectedWarehouseData = <?php echo json_encode($rejectedWarehouseData ?: []); ?>;
        let warehouseWarning = <?php echo json_encode($rejectedWarehouseValidation ?: ''); ?>;

        let approvedBranchData = <?php echo json_encode($approvedBranchData); ?>;
        let approvedBranchWarning = <?php echo json_encode($approvedBranchValidation); ?>;

        let approvedWarehouseData = <?php echo json_encode($approvedWarehouseData); ?>;
        let approvedWarehouseWarning = <?php echo json_encode($approvedWarehouseValidation); ?>;

        var updateBtn = document.getElementById('updateButton');
        var draftBtn = document.getElementById('draft');
        var optionsToDisable = <?php echo json_encode($warehouses); ?>;

        function checkBranch(updateBtn, rejectedBranchData, rejectedWarehouseData, approvedBranchData, approvedBranchWarning) {
            const rejected = document.getElementById("rejected");
            const approved = document.getElementById("approved");

            const branchStatusIds = ['new_branch', 'transfer', 'warehouse'];
            const toCompareArea = document.getElementById('province');
            const toCompareMunicipality = document.getElementById("municipality");
            const toCompareBrgy = document.getElementById("brgy");
            const toCompareStreet = document.getElementById("st");
            const toCompareBuilding = document.getElementById("bldg");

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

                    updateBtn.disabled = true
                    draftBtn.disabled = true
                }

                function callApproved() {
                    def();
                    approved.classList.remove("d-none");

                    ['province', 'municipality', 'brgy', 'st'].forEach(function(inputBorder) {
                        const inputWarning = document.getElementById(inputBorder);
                        if (inputWarning) {
                            inputWarning.style.border = '1px solid #dc3545';
                            inputWarning.style.outline = '1px solid #dc3545';
                        }
                    });
                    ['province_label', 'municipality_label', 'brgy_label', 'st_label'].forEach(function(label) {
                        const element = document.getElementById(label);
                        if (element) {
                            element.classList.add("text-danger")
                        }
                    })

                    updateBtn.disabled = true
                    draftBtn.disabled = true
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
                    updateBtn.disabled = false
                    draftBtn.disabled = false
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

                                console.log(`TRANSFER VALUE: ${transferInput}`)

                                if (callback) callback(transferInput);
                            }

                            getSelectedOption();

                            transferValue.addEventListener("change", getSelectedOption);
                        } else {
                            console.warn("Select element missing.");
                        }
                    }, 200);
                }

                // console.log(`SELECTED BRANCH STATUS: ${selectedBranchStatus}`)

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
                                    item.brgy === selectedBrgy
                            })

                            if (matchedApprovedBranch) {
                                callApproved();
                                return
                            } else {
                                def();
                            }
                        } else if (optionsToDisable.includes(input)) {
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
                                    item.brgy === selectedBrgy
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

                // if (matchedRejectedBranch || matchedRejectedWarehouse) {
                if (matchedRejectedBranch) {
                    callRejected();
                } else if (matchedRejectedWarehouse) {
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

        checkBranch(updateBtn, rejectedBranchData, rejectedWarehouseData, approvedBranchData, approvedBranchWarning);

        window.onload = function() {
            const updateBtn = document.getElementById("updateButton");
            updateBtn.disabled = false;
            // SCROLL TO THE TOP WHERE ERROR OCCUR
            const errorElement = document.querySelector(".invalidDate");
            const dateElement = document.querySelectorAll(".dates");
            const branchErrorElement = document.querySelector(".invalidBranch");
            const addressElement = document.querySelectorAll(".address");
            const addressErrorElement = document.querySelector(".address-warning")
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
            const otherErrors = document.querySelectorAll(".existingFirm");
            // const isExistingFirm = <?php echo isset($_SESSION['existingFirm']) ? 'true' : 'false' ?>
            const branch = document.getElementById("branch")
            // DATE ERROR
            if (errorElement) {
                errorElement.scrollIntoView({
                    behavior: "smooth",
                    block: "center",
                    inline: "center"
                });
                dateElement.forEach(function(element) {
                    element.addEventListener("focus", function() {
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
                if (branch) {
                    branch.style.border = '1px solid #dc3545';
                    branch.style.outline = '1px solid #dc3545';
                }
            }
            // ADDRESS ERROR
            if (addressErrorElement) {
                addressErrorElement.scrollIntoView({
                    behavior: "smooth",
                    block: "center",
                    inline: "center"
                });
                // Loop through all address elements and attach the event listener
                addressElement.forEach(function(address) {
                    address.addEventListener("focus", function() {
                        addressErrorElement.classList.add("d-none");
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
                    this.style.border = "";
                    this.style.outline = "";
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
                    this.style.border = "";
                    this.style.outline = "";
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
                    this.style.border = "";
                    this.style.outline = "";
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
            const requiredFields = document.querySelectorAll("input[required]");
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.border = "";
                    field.style.outline = "";
                }
            });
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
        document.getElementById("updateButton").addEventListener("click", function(e) {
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
            }
        })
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
            if (value.length > 0 && value.substring(0, 2) !== '09') {
                if (value.length > 1) {
                    value = '09' + value.substring(2);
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

        const branchField = document.getElementById("branch");
        const branchFieldContainer = document.getElementById("branchFieldContainer");
        const new_branch = document.getElementById("new_branch");

        // Listen for changes to the transfer branch select element (if created)
        document.addEventListener("change", function(event) {
            var invalidBranch = document.querySelector(".invalidBranch");
            if (event.target && event.target.id === "transferBranch") {
                if (branchField) {
                    if (branchField.value === "") {
                        console.warn(event.target);
                        localStorage.setItem("transferBranchValue", event.target.value);
                    }
                }
                if (invalidBranch) {
                    document.querySelector(".invalidBranch").classList.add("d-none")
                    invalidBranch.classList.add("d-none")
                }
                if (branchField) {
                    branchField.style.border = '';
                    branchField.style.outline = '';
                }
            }
            if (localStorage.getItem("transferBranchValue") !== "") {
                const invalidBranch = document.querySelector(".invalidBranch");
                if (invalidBranch) {
                    invalidBranch.classList.add("d-none")
                }
                if (branchField) {
                    branchField.style.border = '';
                    branchField.style.outline = '';
                }
            }
        });

        // Reset the state when the user switches back to the original branch field
        document.getElementById("new_branch").addEventListener("change", function() {
            const transferBranch = document.getElementById("transferBranch");
            if (transferBranch) {
                branchFieldContainer.removeChild(transferBranch);
            }
            if (branchField) {
                branchField.classList.remove("d-none");
                branchField.setAttribute("required", "required");
            }

            // Ensure the saved value is restored to the original branch field
            const savedBranchValue = localStorage.getItem("branchValue");
            if (savedBranchValue) {
                branchField.value = savedBranchValue;
            }
        });

        // Make sure to set the value for the original branch input field when the page is loaded or refreshed
        const savedBranchValue = localStorage.getItem("branchValue");
        if (savedBranchValue) {
            branchField.value = savedBranchValue;
        }
        if (branchField && branchField.value !== "") {
            localStorage.removeItem("transferBranch");
        }
        // ALLOW ONLY NUMBERS FOR CONTACTS
        function allowOnlyNumbers(event) {
            event.target.value = event.target.value.replace(/[^0-9]/g, '');
        }
        // Apply the functionality to each input field
        document.getElementById('bm_contact').addEventListener('input', allowOnlyNumbers);
        document.getElementById('cncm_contact').addEventListener('input', allowOnlyNumbers);
        document.getElementById('rm_contact').addEventListener('input', allowOnlyNumbers);

        window.addEventListener('beforeunload', function() {
            <?php

            $clearTmpPayment = $conn->prepare("DELETE FROM temp_payment WHERE user_id = :user_id");
            $clearTmpPayment->bindParam(":user_id", $user_id);
            $clearTmpPayment->execute();

            ?>
        });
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

        function undoChanges(userId) {
            fetch('api/delete_persist_data.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'user_id=' + encodeURIComponent(userId)
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('HTTP error! status: ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'success') {
                        document.getElementById('undo').disabled = true;
                    } else {
                        alert('Failed to undo changes: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            localStorage.clear();
        }
    </script>
    <!-- BOOTSTRAP -->
    <script src="lib/js/bootstrap.bundle.min.js"></script>
    <!-- JQUERY -->
    <script src="lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- ALERTS -->
    <script src="lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- AUTO LOGOUT AT MIDNIGHT -->
    <script src="script/autoLogout.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="script/customLogout.js"></script>
    <!-- DRAFT -->
    <script src="script/draft.js"></script>
    <script>
        // LIVELIHOOD
        document.getElementById("saveLivelihood").addEventListener("click", function() {
            const selectedLivelihoods = [];

            document.querySelectorAll('#livelihoodForm input[type="checkbox"]:checked').forEach(function(cb) {
                selectedLivelihoods.push(cb.value);
            })

            const livelihood = document.getElementById("livelihood")
            const newValue = selectedLivelihoods.join(", ");
            livelihood.style.border = '';
            livelihood.style.outline = '';
            livelihood.value = newValue

            localStorage.setItem("livelihood_temp", newValue);
            sessionStorage.setItem("livelihood_temp", newValue);

            var livelihoodModal = bootstrap.Modal.getInstance(document.getElementById("livelihoodModal"));

            if (livelihoodModal) {
                livelihoodModal.hide();
            }
            // else {
            //     console.log("Error: Modal instance not found.");
            // }

        })

        window.addEventListener("load", function() {
            const livelihood = document.getElementById("livelihood");

            const tempValue = localStorage.getItem("livelihood_temp");
            const tempoValue = sessionStorage.getItem("livelihood_temp");
            if (tempValue !== null) {
                livelihood.value = tempValue
            }
        })

        var optionsToDisable = <?php echo json_encode($warehouses); ?>;

        function checkDistance(index) {
            const checkbox = document.getElementById('dist_0' + index);
            const input = document.getElementById('checkInput_0' + index);
            const errorMessage = document.getElementById('errorDistance');

            if (input) {
                const isCheckboxChecked = checkbox && checkbox.checked;

                if (isCheckboxChecked) {
                    input.style.visibility = 'visible';
                    input.value = input.value || 1;
                    input.required = true;
                    errorMessage.classList.add('invisible');
                } else {
                    input.style.visibility = 'hidden';
                    input.value = '';
                    input.required = false;
                    errorMessage.classList.add('invisible');
                }
            }
            window.addEventListener("pageshow", function() {
                if (input) {
                    const isCheckboxChecked = checkbox && checkbox.checked;

                    if (isCheckboxChecked) {
                        input.style.visibility = 'visible';
                        input.value = input.value || 1;
                        input.required = true;
                        errorMessage.classList.add('invisible');
                        // console.warn("Checkbox remains checked!")
                    } else {
                        input.style.visibility = 'hidden';
                        input.value = '';
                        input.required = false;
                        errorMessage.classList.add('invisible');
                    }
                }
            })
        }
        // Function to limit the length of the input to 2 characters and reset if invalid
        function limitInputLengthAndValidate(input) {
            const value = input.value.trim();
            const errorMessage = document.getElementById('errorDistance');

            // Check if the value is greater than 2 or 10 characters
            if (value.length > 2 || value > 10) {
                input.value = ''; // Reset the input value if the conditions are met
                errorMessage.classList.remove("invisible"); // Show the error message
            } else {
                // Hide the error message if valid
                errorMessage.classList.add("invisible");

                // Validate distance value (between 1 and 10)
                if (value === '' || parseFloat(value) < 1 || parseFloat(value) > 10) {
                    errorMessage.classList.remove("invisible");
                } else {
                    errorMessage.classList.add("invisible");
                }
            }
        }
        // Validate all distance inputs on form submit or periodically
        function validateDistanceInputs() {
            const inputs = document.querySelectorAll('.distance-input');
            inputs.forEach(input => limitInputLengthAndValidate(input));
        }
        // Event delegation for input event listener
        document.addEventListener('input', function(event) {
            if (event.target.classList.contains('distance-input')) {
                limitInputLengthAndValidate(event.target);
            }
        });
        // Initialize checkbox and input field states when the page loads
        document.addEventListener("DOMContentLoaded", function() {
            const checkboxes = document.querySelectorAll('.form-check-input');
            checkboxes.forEach((checkbox, index) => {
                checkDistance(index); // Initialize checkbox and input field states
            });
        });
        const formField = document.getElementById('form');

        // FUNCTION TO AUTO UPPERCASE INPUTS
        function convertToUpperCase(event) {
            if (event.target.tagName === "INPUT" && !event.target.classList.contains('no-uppercase')) {
                event.target.value = event.target.value.toUpperCase();
            }
        }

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
                const cnc = document.getElementById("cnc_label")
                const cncm_label = document.getElementById("cnc_contact_label");
                const branch = document.getElementById("branch");
                const new_branch = document.getElementById("new_branch");
                const warehouse = document.getElementById("warehouseBranch")
                const transfer = document.getElementById("transfer")

                const requiredMark = document.createElement("span");
                requiredMark.textContent = " *";
                requiredMark.classList.add("text-danger");

                document.querySelectorAll('input[name="firms[]"], input[name="bank[]"]').forEach(function(checkbox) {
                    const index = checkbox.id.split('_')[1]; // Assuming the checkbox id is in the form of 'dist_0{index}'
                    const checkboxElement = document.getElementById('dist_0' + index); // Access the corresponding checkbox (dist_0{index})
                    const input = document.getElementById('checkInput_0' + index);
                    const errorMessage = document.getElementById('errorDistance');

                    const distanceInput = document.querySelectorAll(".distance-input")

                    // Disable or enable the checkbox itself
                    checkbox.disabled = disable;

                    if (disable) {
                        // When disabling, ensure inputs are hidden and cleared
                        if (checkbox.checked) {
                            checkbox.checked = false;

                            distanceInput.forEach(function(distance) {
                                distance.value = '';
                                distance.removeAttribute("required");
                                distance.style.visibility = "hidden"
                            })


                            console.warn("Checkbox is set to false, input hidden.");
                        }
                    } else {
                        // When enabling, replicate checkDistance behavior
                        if (checkboxElement && input) {
                            const isCheckboxChecked = checkboxElement.checked;

                            if (isCheckboxChecked) {
                                input.style.visibility = 'visible';
                                input.value = input.value || 1; // Default value if empty
                                input.required = true;
                            } else {
                                input.style.visibility = 'hidden';
                                input.value = '';
                                input.required = false;
                            }
                        }

                        // Listen for "pageshow" event to handle visibility and required attribute
                        window.addEventListener("pageshow", function() {
                            if (input) {
                                const isCheckboxChecked = checkboxElement.checked;

                                if (isCheckboxChecked) {
                                    input.style.visibility = 'visible';
                                    input.value = input.value || 1;
                                    input.required = true;
                                    errorMessage.classList.add('invisible');
                                    console.warn("Checkbox remains checked!");
                                } else {
                                    input.style.visibility = 'hidden';
                                    input.value = '';
                                    input.required = false;
                                    errorMessage.classList.add('invisible');
                                }
                            }
                        });
                    }
                    checkbox.disabled = disable;
                })

                if (disable) {
                    ['bm', 'bm_contact', 'population', 'livelihood', 'household'].forEach(function(id) {
                        document.getElementById(id).value = "";
                        document.getElementById(id).disabled = disable;
                        document.getElementById(id).required = disable;
                        document.getElementById('toggleLivelihood').disabled = true
                    });
                }

                ['population_label', 'livelihood_label', 'bm_label', 'bm_contact_label', 'household_label'].forEach(function(id) {
                    const label = document.getElementById(id);
                    const span = label.querySelector('span');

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
                const bm_contact = document.getElementById("bm_contact")
                const population = document.getElementById("population")
                const livelihood = document.getElementById("livelihood")
                const household = document.getElementById("household")
                const livelihoodBtn = document.getElementById("toggleLivelihood");
                bm.required = true;
                bm_contact.required = true
                if (disable) {
                    bm.removeAttribute("required");
                    bm_contact.removeAttribute("required")
                    population.removeAttribute("required")
                    livelihood.removeAttribute("required")
                    household.removeAttribute("required")
                    cnc.textContent = "Warehouseman"
                    cncm_label.textContent = "Contact Number"
                    livelihood.disabled = true
                    livelihoodBtn.disabled = true
                } else {
                    bm.required = true;
                    bm_contact.required = true
                    population.required = true
                    livelihood.required = true
                    household.required = true

                    bm.disabled = false;
                    bm_contact.disabled = false
                    bm.placeholder = "Enter name"
                    bm_contact.placeholder = "Ex. 09XX-XXX-XXXX"
                    population.disabled = false
                    livelihood.disabled = false
                    household.disabled = false
                    livelihoodBtn.disabled = false
                    livelihood.required = true

                    cnc.textContent = "CNC Manager"
                    cncm_label.textContent = "Contact Number"
                }

                if (!cnc.contains(requiredMark)) {
                    cnc.appendChild(requiredMark)
                    cncm_label.appendChild(requiredMark.cloneNode(true))
                }
                if (branch) {
                    branch.addEventListener("input", function() {
                        const regex = /^[a-zA-Z\s]*$/;

                        // If the input value doesn't match the regex, remove the last character
                        if (!regex.test(branch.value)) {
                            branch.value = branch.value.slice(0, -1);
                        }
                    })
                }
                if (warehouse) {
                    warehouse.addEventListener("input", function() {
                        const regex = /^[a-zA-Z\s]*$/;

                        // If the input value doesn't match the regex, remove the last character
                        if (!regex.test(warehouse.value)) {
                            warehouse.value = warehouse.value.slice(0, -1);
                        }
                    })
                }
            }

            <?php if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($actualBranch, $warehouses))) : ?> toggleInputs(true) <?php else: ?> toggleInputs(false) <?php endif; ?>

                const transferBranch = document.getElementById("transferBranch");
                if (transferBranch) {
                    transferBranch.addEventListener("change", function() {
                        if (optionsToDisable.includes(transferBranch.value)) {
                            toggleInputs(true)
                        } else {
                            toggleInputs(false)
                        }
                    })
                }

                // On page load, check if there are saved states in localStorage
                window.addEventListener('load', function() {
                    const savedState = localStorage.getItem("formStateDisabled");

                    if (savedState !== null) {
                        // Apply the stored state (true or false) to the form
                        toggleInputs(savedState === "true");
                    }
                });

                // SET THE BUTTONS TO ACTIVE
                document.getElementById("form").addEventListener("input", function(e) {
                    e.preventDefault();

                    var disabledButton = document.getElementById("undo");

                    disabledButton.disabled = false
                })

                // VALIDATE INPUT FROM REJECTED PROPOSALS (REGION AND MUNICIPALITY)

                // UNDO ALL CHANGES IN THE FORM
                document.getElementById("undo").addEventListener('click', () => {
                    Swal.fire({
                        title: "Undo all the changes?",
                        text: "This action cannot be undone.",
                        icon: "question",
                        iconColor: "#28a745",
                        showCancelButton: true,
                        confirmButtonText: "Confirm",
                        confirmButtonColor: "#45eb45",
                        cancelButtonText: "Cancel",
                        cancelButtonColor: "#dc3545",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                icon: "success",
                                iconColor: "#28a745",
                                title: "Discarded successfully",
                                timer: 1500,
                                showConfirmButton: false,
                                timerProgressBar: true,
                            }).then(() => {
                                location.reload();
                            })
                        }
                        var disabledButton = document.getElementById("undo");
                        disabledButton.disabled = true
                        updateBtn.disabled = true;
                    })
                })

                // ORIGINAL
                const transferCheckbox = document.getElementById("transfer");
                const branchFieldContainer = document.getElementById("branchFieldContainer");
                const branchField = document.getElementById("branch");
                const branchWarning = document.querySelector(".invalidBranch");

                const savedTransferChecked = localStorage.getItem("transferChecked") === 'true';
                const savedBranchValue = localStorage.getItem("branchValue");
                const savedTransferBranchValue = localStorage.getItem("transferBranchValue");

                function handleTransferInput() {
                    const transferInput = document.getElementById("transferBranch");

                    if (transferInput) {
                        function checkInitialValue() {
                            const initialValue = transferInput.value;

                            if (initialValue && optionsToDisable.includes(initialValue)) {
                                console.warn(`Disabling inputs for: ${initialValue}`);
                                toggleInputs(true);
                            } else {
                                console.warn(`Enabling inputs for: ${initialValue}`);
                                toggleInputs(false);
                            }
                        }
                        checkInitialValue();

                        transferInput.addEventListener("change", function() {
                            checkInitialValue();
                        });
                    }
                }

                transferCheckbox.addEventListener("change", function() {
                    if (this.checked) {
                        handleTransferInput();
                    }
                })

                if (savedBranchValue) {
                    branchField.value = savedBranchValue;
                }

                function createTransferSelect() {
                    const createSelect = document.createElement("select");
                    createSelect.classList.add("form-select", "mt-1");
                    createSelect.setAttribute("id", "transferBranch");
                    createSelect.setAttribute("name", "transferBranch");
                    createSelect.setAttribute("tabindex", "0");
                    createSelect.required = true;

                    let region = '<?php echo $region ?>';

                    // Fetch branch options from the API
                    fetch(`api/transferBranch.php?region=${encodeURIComponent(region)}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.options && data.options.length > 0) {
                                const isSessionExists = <?php echo isset($_SESSION['exists']) ? 'true' : 'false'; ?>;
                                let storedBranchValue = '<?php echo isset($_SESSION['branch']) ? $_SESSION['branch'] : ''; ?>';
                                let storedBranchStatus = '<?php echo isset($_SESSION['branch_status']) ? $_SESSION['branch_status'] : ""; ?>';
                                data.options.forEach(option => {
                                    const optionElement = document.createElement('option');
                                    optionElement.value = option;
                                    optionElement.innerHTML = option;
                                    if (isSessionExists && storedBranchValue && storedBranchStatus !== "Transfer") {
                                        optionElement.value = ''
                                        optionElement.innerHTML = ''
                                    }
                                    createSelect.appendChild(optionElement);
                                });

                                createSelect.addEventListener('change', function() {
                                    if (optionsToDisable.includes(createSelect.value)) {
                                        toggleInputs(true);
                                    } else {
                                        toggleInputs(false);
                                    }
                                })

                                branchFieldContainer.appendChild(createSelect);

                                if (savedTransferBranchValue) {
                                    createSelect.value = savedTransferBranchValue;
                                }

                                const transferBranch = document.getElementById("transferBranch");
                                transferBranch.addEventListener("focus", function() {
                                    branchWarning.classList.add("d-none");
                                    createSelect.style.border = '';
                                    createSelect.style.outline = '';
                                });
                                branchField.classList.add("d-none");
                            } else {
                                branchField.classList.remove("d-none");
                            }
                        })
                        .catch(error => {
                            console.error("Error fetching options: ", error);
                        });
                }

                // Initial page load behavior
                if (savedTransferChecked) {
                    // If transfer checkbox was checked before, ensure the select element is shown
                    if (!document.getElementById("transferBranch")) {
                        createTransferSelect();
                    }
                    branchField.classList.add("d-none");
                } else {
                    // If the branchField has a value, ensure it's visible
                    if (branchField && branchField.value.trim() !== "") {
                        const transferBranch = document.getElementById("transferBranch");
                        if (transferBranch) {
                            transferBranch.remove(); // Remove the select if it exists
                        }
                        branchField.classList.remove("d-none");
                    }
                }

                // Add event listener for the transfer checkbox
                transferCheckbox.addEventListener("change", function() {
                    const branchField = document.getElementById("branch");
                    const transferBranch = document.getElementById("transferBranch");
                    const branchFieldContainer = document.getElementById("branchFieldContainer");

                    if (branchField) {
                        if (this.checked) {
                            localStorage.setItem("transferChecked", "true");
                            // Hide the branch input

                            branchField.classList.add("d-none");
                            branchField.value = "";
                            branchField.removeAttribute("required");

                            if (!document.getElementById("transferBranch")) {
                                createTransferSelect();
                            }
                        } else {
                            localStorage.setItem("transferChecked", "false");
                            localStorage.removeItem("transferChecked");
                            localStorage.removeItem("transferBranchValue");

                            branchField.classList.remove("d-none");
                            branchField.setAttribute("required", "true");

                            if (transferBranch) {
                                branchFieldContainer.removeChild(transferBranch);
                            }
                        }
                    } else {
                        console.warn("branchField element not found.")
                    }
                });

                // Add event listener for the new_branch checkbox
                document.getElementById("new_branch").addEventListener("change", function() {
                    const branchField = document.getElementById("branch");
                    const transferBranch = document.getElementById("transferBranch");
                    const branchFieldContainer = document.getElementById("branchFieldContainer");
                    const branchWarning = document.querySelector(".invalidBranch");

                    if (this.checked) {
                        localStorage.removeItem("transferBranchValue");
                        if (branchWarning) {
                            branchWarning.classList.add("d-none");
                        }
                        branchField.style.border = '';
                        branchField.style.outline = '';

                        if (transferBranch) {
                            branchFieldContainer.removeChild(transferBranch);
                        }

                        branchField.classList.remove("d-none");
                        branchField.setAttribute("required", "true");

                        localStorage.setItem("transferChecked", "false");

                        toggleInputs(false);
                    }
                });

                document.getElementById("warehouse").addEventListener("change", function() {
                    if (this.checked) {
                        toggleInputs(true)
                    }
                })

                // Event listener to handle selection change and persist value in localStorage
                document.body.addEventListener("change", function(event) {
                    if (event.target && event.target.id === "transferBranch") {
                        const transferBranch = event.target;
                        localStorage.setItem("transferBranchValue", transferBranch.value);
                    }
                });

                // Event listener to handle focus on input or select field to remove error styles
                document.body.addEventListener("focus", function(event) {
                    const element = event.target;

                    if (element && (element.id === "transferBranch" || element.id === "branch")) {
                        element.style.border = '';
                        element.style.outline = '';

                        if (branchWarning) {
                            branchWarning.classList.add("d-none");
                        }
                    }
                }, true);

                function triggerError(element) {
                    element.style.border = '1px solid #dc3545';
                    element.style.outline = '1px solid #dc3545';
                    branchWarning.classList.remove("d-none");
                }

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
                document.getElementById('household').addEventListener('input', function(e) {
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
                    $alertTitle = "Something went wrong.";
                }

                if (isset($alertText)) {
                    $alertText = $alertText;
                } else {
                    $alertText = "Something went wrong.";
                } ?>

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
                        background: '#333',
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
                <?php if (isset($_SESSION['month']) || isset($_SESSION['year']) || isset($_SESSION['exists']) || isset($_SESSION['lot']) || isset($_SESSION['frontage']) || isset($_SESSION['invalid']) || isset($_SESSION['exceed']) || isset($_SESSION['quantity']) || isset($_SESSION['shortMonth']) || isset($_SESSION['existingFirm'])) : ?> showErrorAlert();
                <?php endif; ?>
        })

        // PERSIST THE ADDRESS DATA WHEN ERROR OCCURRED
        // IF TRANSFERRED

        // Function to set the selected value for dropdowns
        function setDropdownValue(dropdownId, value) {
            const dropdown = document.getElementById(dropdownId);
            if (dropdown && value) {
                dropdown.value = value;
            }
        }

        // ORIGINAL: Function to load stored values and handle transfer branch logic
        function loadStoredValues() {
            const currentUrl = window.location.href;
            const previousUrl = sessionStorage.getItem('previousUrl');

            // Check if the previous URL is different from the current URL
            if (previousUrl && previousUrl !== currentUrl) {
                // Reset dropdowns if URLs are different
                resetDropdowns();
            }

            const provinceCode = localStorage.getItem('selectedProvince');
            const municipalityCode = localStorage.getItem('selectedMunicipality');
            const brgyCode = localStorage.getItem('selectedBarangay');
            const savedBranchValue = localStorage.getItem('branchValue');
            const branchField = document.getElementById("branch");

            // First, set the dropdown values for province, municipality, and barangay
            if (provinceCode) {
                setDropdownValue('province', provinceCode);
                fetchMunicipalities(provinceCode); // Fetch municipalities based on province
            }

            if (municipalityCode) {
                setDropdownValue('municipality', municipalityCode);
                fetchBarangays(municipalityCode); // Fetch barangays based on municipality
            }

            if (brgyCode) {
                setDropdownValue('brgy', brgyCode); // Set the selected barangay
            }

            // Handle the branch input value and transfer logic
            if (savedBranchValue) {
                branchField.value = savedBranchValue; // Restore the branch input value if available
                branchField.classList.remove("d-none"); // Ensure branch input is visible

                const transferBranch = document.getElementById("transferBranch");

                // Handle transfer branch logic
                if (transferBranch) {
                    const transferBranchValue = localStorage.getItem("transferBranchValue");
                    if (transferBranchValue) {
                        branchField.value = transferBranchValue; // If transfer branch exists, restore it
                        localStorage.removeItem("transferBranchValue"); // Clear transfer branch value from localStorage
                    }
                    branchFieldContainer.removeChild(transferBranch); // Remove transfer dropdown if present
                }

                // Uncheck transfer checkbox if branch value is present
                document.getElementById("transferCheckbox").checked = false; // Ensure checkbox is unchecked
            }

            // Save the current URL as the previous URL
            sessionStorage.setItem('previousUrl', currentUrl);
        }

        // Function to reset all dropdown values
        function resetDropdowns() {
            const provinceDropdown = document.getElementById('province');
            const municipalityDropdown = document.getElementById('municipality');
            const brgyDropdown = document.getElementById('brgy');

            // Clear stored values in localStorage
            localStorage.removeItem('selectedProvince');
            localStorage.removeItem('selectedMunicipality');
            localStorage.removeItem('selectedBarangay');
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
                        // If municipality is already selected, set the value
                        const selectedMunicipality = localStorage.getItem('selectedMunicipality');
                        if (selectedMunicipality) {
                            setDropdownValue('municipality', selectedMunicipality);
                            fetchBarangays(selectedMunicipality); // Fetch barangays based on the municipality
                        }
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
                        // If barangay is already selected, set the value
                        const selectedBarangay = localStorage.getItem('selectedBarangay');
                        if (selectedBarangay) {
                            setDropdownValue('brgy', selectedBarangay);
                        }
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

            // Save the selected province
            localStorage.setItem('selectedProvince', provinceCode);
            localStorage.removeItem('selectedMunicipality');
            localStorage.removeItem('selectedBarangay');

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

            // Save the selected municipality
            localStorage.setItem('selectedMunicipality', municipalityCode);
            localStorage.removeItem('selectedBarangay');

            if (municipalityCode) {
                // Fetch barangays for the selected municipality via AJAX
                fetchBarangays(municipalityCode);
            }
        });

        // Event listener for Barangay Change
        document.getElementById("brgy").addEventListener("change", function() {
            const brgyCode = this.value;

            // Save the selected barangay
            localStorage.setItem('selectedBarangay', brgyCode);
        });

        // Listen for URL changes (popstate event) to detect when the URL changes
        window.addEventListener('popstate', function() {
            const currentUrl = window.location.href;
            const previousUrl = sessionStorage.getItem('previousUrl');
            const branchField = document.getElementById("branch");

            // If the URL has changed, check if branch input is empty or not
            if (previousUrl && previousUrl !== currentUrl) {
                const branchValue = localStorage.getItem("branchValue");

                // If branch is not empty, restore the original input
                if (branchValue) {
                    branchField.value = branchValue;
                    branchField.classList.remove("d-none"); // Ensure branch input is visible
                    document.getElementById("new_branch").checked = true;
                    localStorage.removeItem("transferBranchValue"); // Clear transfer branch if going back
                } else {
                    // If branch is empty and transfer is not checked, reset the state
                    resetDropdowns(); // Clear dropdowns if needed
                }

                sessionStorage.setItem('previousUrl', currentUrl); // Update previous URL
            }
        });

        // Handle errors and ensure transferBranch value is removed if needed
        function handleError() {
            // Clear transferBranch value from localStorage when error occurs
            localStorage.removeItem("transferBranchValue");

            // Ensure municipality and barangay values are persisted even on error
            localStorage.setItem('selectedMunicipality', document.getElementById("municipality").value);
            localStorage.setItem('selectedBarangay', document.getElementById("brgy").value);
        }

        // Load stored values when the page loads
        window.addEventListener('load', loadStoredValues);

        // END OF PERSISTING DATA FOR ADDRESS
    </script>
    <script>
        const owned = document.getElementById("owned");
        const rental = document.getElementById("rental");
        const companies = document.querySelectorAll('input[type="radio"][name="company"]')
        const prprties = document.querySelectorAll('input[type="radio"][name="prprty"]')

        if (owned.checked == true) {
            for (i = 0; i < companies.length; i++) {
                // prprties[0].checked = true;
            }
        } else {
            for (n = 0; n < prprties.length; n++) {
                prprties[n].disabled = true;
                prprties[n].checked = false;
            }
        }

        rental.addEventListener("change", () => {
            for (j = 0; j < prprties.length; j++) {
                prprties[j].checked = false;
                prprties[j].disabled = true;
                console.log(`RENTAL`)
            }
            for (k = 0; k < companies.length; k++) {
                companies[k].disabled = false;
            }
        })

        owned.addEventListener("change", () => {
            for (j = 0; j < prprties.length; j++) {
                prprties[j].disabled = false;
                prprties[j].checked = true;
            }
            for (k = 0; k < companies.length; k++) {}
        })
        // CLEAR THE LOCAL STORAGE WHENEVER THE USER REFRESHES THE PAGE
        // window.addEventListener('keydown', function(event) {
        //     // Check if F5 key (keyCode 116) or Ctrl+R (keyCode 82 with Ctrl pressed) is pressed
        //     if ((event.ctrlKey && event.keyCode === 82)) {
        //         localStorage.clear();
        //         <?php

                    //         $clearAddress = $conn->prepare("DELETE FROM persist_data WHERE user_id = :user_id");
                    //         $clearAddress->bindParam(":user_id", $user_id);
                    //         $clearAddress->execute();

                    //         
                    ?>
        //     }
        // });

        // document.addEventListener("contextmenu", function(e) {
        //     e.preventDefault();
        // });

        // document.onkeydown = function(e) {
        //     if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && e.keyCode == 73)) { // F12 or Ctrl+Shift+I
        //         return false;
        //     }
        // };
    </script>
    <?php
    try {
        $fetchBranch = $conn->prepare("SELECT ISNULL(U_Name,'')[BranchName], ISNULL(U_Region,'')[Region]
                FROM VIAC_PROD_NEW.dbo.OWHS WHERE LEFT(WhsCode,4) NOT IN ('8888','9999') 
                AND U_Region = :U_Region GROUP BY ISNULL(U_Name,''), ISNULL(U_Region,'')");
        $fetchBranch->bindParam(":U_Region", $region);
        $fetchBranch->execute();
    } catch (PDOException $e) {
    ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "System under maintenance",
                text: "Please come back later.",
                confirmButtonText: "OKAY",
                confirmButtonColor: "#d33",
                allowOutsideClick: () => false,
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "drafts.php";
                }
            })
        </script>
    <?php
        exit();
    }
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

</html>