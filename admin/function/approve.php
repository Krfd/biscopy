<?php

include("../../config/conn.php");
include("../../functions/activityLog.php");

$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
$deviceInfo = $hostname;

if (isset($_GET['form_id'])) {
    $form_id = $_GET['form_id'];
    $user_id = $_GET['user_id'];
    $username = $_GET['username'];
    $approverId = $_GET['approverId'];
    $authorRole = $_GET['authorRole'];
    $region = $_GET['userRegion'];

    $formAddress = $conn->prepare("SELECT branch, branch_status, province, municipality, brgy, created FROM form WHERE id = :id AND user_id = :user_id");
    $formAddress->bindParam(":id", $form_id);
    $formAddress->bindParam(":user_id", $user_id);
    $formAddress->execute();

    $warehouseLists = $conn->prepare("SELECT [branch]
            FROM [WH_SEQUENCE].[dbo].WH_INFO
            WHERE WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1')");
    $warehouseLists->execute();
    $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

    $fetchFormAddress = $formAddress->fetchAll(PDO::FETCH_OBJ);

    try {
        if ($fetchFormAddress) {
            foreach ($fetchFormAddress as $add) {
                $branch = $add->branch;
                $branch_status = $add->branch_status;
                $province = $add->province;
                $municipality = $add->municipality;
                $brgy = $add->brgy;
                $created = $add->created;

                $province = trim($province);
                $municipality = trim($municipality);
                $brgy = trim($brgy);

                try {
                    if ($branch_status == "New Branch") {
                        $checkBranch = $conn->prepare("SELECT province, municipality, brgy FROM form 
                        WHERE province = :province 
                        AND municipality = :municipality 
                        AND brgy = :brgy 
                        AND status = 'Approved' 
                        AND (branch_status = 'New Branch' OR  branch_status = 'Transfer')");
                        $checkBranch->bindParam(":province", $province);
                        $checkBranch->bindParam(":municipality", $municipality);
                        $checkBranch->bindParam(":brgy", $brgy);
                        $checkBranch->execute();

                        $result = $checkBranch->fetchAll(PDO::FETCH_OBJ);

                        // if (count($result) >= 1) {
                        if (count($result) > 1) {
                            echo "branch";
                            exit();
                        }
                    }

                    try {
                        if ($branch_status == "Transfer") {
                            $checkAddress = $conn->prepare("SELECT 1 FROM [form]
                            WHERE province = :province
                            AND municipality = :municipality
                            AND brgy = :brgy
                            AND status = 'Approved'");
                            $checkAddress->bindParam(":province", $province);
                            $checkAddress->bindParam(":municipality", $municipality);
                            $checkAddress->bindParam(":brgy", $brgy);
                            $checkAddress->execute();

                            $fetchBranches = $checkAddress->fetchAll(PDO::FETCH_OBJ);

                            if ($fetchBranches) {
                                // $checkCurrentBranch = $conn->prepare("SELECT COUNT(*) FROM form 
                                // WHERE branch = :branch
                                // AND status = 'Approved'
                                // AND branch IN (SELECT branch 
                                //     FROM branches
                                //     WHERE branch = :branch2
                                //     AND isWarehouse = 1)");

                                // ORIGINAL
                                // $checkCurrentBranch = $conn->prepare("SELECT 1 FROM [form] 
                                // WHERE branch = :branch
                                // AND status = 'Approved'
                                // AND branch IN (SELECT branch
                                // FROM [WH_SEQUENCE].dbo.WH_INFO 
                                // WHERE branch = :branch2
                                // AND WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1')");
                                // $checkCurrentBranch->bindParam(":branch", $branch);
                                // $checkCurrentBranch->bindParam(":branch2", $branch);
                                // $checkCurrentBranch->execute();

                                $checkCurrentBranch = $conn->prepare("SELECT 1 FROM [form] 
                                WHERE branch = ?
                                AND status = 'Approved'
                                AND branch IN (SELECT branch
                                FROM [WH_SEQUENCE].dbo.WH_INFO 
                                WHERE branch = ?
                                AND WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1')");
                                $checkCurrentBranch->execute([$branch, $branch]);

                                // $isWarehouse = $checkCurrentBranch->fetchAll(PDO::FETCH_OBJ);
                                $isWarehouse = $checkCurrentBranch->fetchColumn();

                                if (count($isWarehouse) > 1) {
                                    // if ($isWarehouse) {
                                    echo "warehouse";
                                    file_put_contents('branch.txt', $branch . ' - Transfer Warehouse');
                                    exit();
                                } else {
                                    // THIS PART HAS BEEN MODIFIED
                                    $checkBranch = $conn->prepare("SELECT branch FROM [WH_SEQUENCE].[dbo].WH_INFO WHERE branch = :branch
                                    AND branch IN (SELECT branch FROM form WHERE status = 'Approved' AND started IS NULL)");
                                    $checkBranch->bindParam(":branch", $branch);
                                    $checkBranch->execute();

                                    $branchColumn = $checkBranch->fetchColumn();

                                    if ($branchColumn) {
                                        echo "branch";
                                        file_put_contents('branch.txt', $branch . ' - Transfer Branch');
                                        exit();
                                    }
                                }
                            }
                        }
                    } catch (PDOException $e) {
                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                    }

                    if ($branch_status == "Warehouse") {
                        $checkWarehouse = $conn->prepare("SELECT province, municipality, brgy 
                        FROM form 
                        WHERE province = :province 
                        AND municipality = :municipality 
                        AND brgy = :brgy 
                        AND status = 'Approved' 
                        AND (branch_status = 'Warehouse' OR branch_status = 'Transfer')
                        AND branch NOT IN (SELECT [branch] FROM [WH_SEQUENCE].[dbo].WH_INFO WHERE WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1'))");
                        $checkWarehouse->bindParam(":province", $province);
                        $checkWarehouse->bindParam(":municipality", $municipality);
                        $checkWarehouse->bindParam(":brgy", $brgy);
                        $checkWarehouse->execute();

                        $result = $checkWarehouse->fetchAll(PDO::FETCH_OBJ);

                        if (count($result) >= 1) {
                            echo "warehouse";
                            // file_put_contents('branch.txt', $branch);
                            exit();
                        }
                    }
                } catch (PDOException $e) {
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                }
            }
        }

        $checkBranch = $conn->prepare("SELECT 1 FROM branch_tasks WHERE branch = :branch");
        $checkBranch->execute([':branch' => $branch]);

        if ($checkBranch->rowCount() > 0) {
            $updateBranchTasks = $conn->prepare("UPDATE branch_tasks SET completed = 1 WHERE branch = :branch");
            $updateBranchTasks->execute([':branch' => $branch]);
        }

        // $approve = $conn->prepare("UPDATE form SET status = 'Approved', mintarget = DATEADD(DAY, 1, DATEADD(MONTH, 2, CAST(SYSDATETIME() AS DATE))) WHERE id = :form_id AND user_id = :user_id");
        $approve = $conn->prepare("UPDATE form SET status = 'Approved', modified = SYSDATETIME(), mintarget = DATEADD(DAY, 1, DATEADD(MONTH, 2, CAST(SYSDATETIME() AS DATE))) WHERE id = :form_id AND user_id = :user_id");
        $approve->bindParam(":form_id", $form_id, PDO::PARAM_INT);
        $approve->bindParam(":user_id", $user_id, PDO::PARAM_INT);
        $approve->execute();

        $checkBranch = $conn->prepare("SELECT branch, branch_status, area, regional_manager, created FROM form WHERE status = 'Approved' AND id = :id");
        $checkBranch->bindParam(":id", $form_id);
        $checkBranch->execute();

        $fetchBranches = $checkBranch->fetch(PDO::FETCH_OBJ);

        if ($fetchBranches) {
            $branch = $fetchBranches->branch;
            $branch_status = $fetchBranches->branch_status;
            $area = $fetchBranches->area;
            $manager = $fetchBranches->regional_manager;
            $created = $fetchBranches->created;

            $isWarehouse = 0;

            try {
                if ($branch_status == "Warehouse") {
                    $isWarehouse = 1;
                } else if ($branch_status == "Transfer") {
                    if (in_array($branch, $warehouses)) {
                        $isWarehouse = 1;
                    } else {
                        $isWarehouse = 0;
                    }
                } else {
                    $isWarehouse = 0;
                }

                // $prevent = $conn->prepare("SELECT branch FROM branches WHERE branch = :branch AND isWarehouse = :isWarehouse");
                // $prevent->bindParam(":branch", $branch);
                // $prevent->bindParam(":isWarehouse", $isWarehouse);
                // $prevent->execute();

                $prevent = $conn->prepare("SELECT branch FROM [WH_SEQUENCE].dbo.WH_INFO WHERE branch = :branch");
                $prevent->bindParam(":branch", $branch);
                // $prevent->bindParam(":isWarehouse", $isWarehouse);
                $prevent->execute();

                $exists = $prevent->fetchColumn();

                if (!$exists) {
                    // if ($branch_status == "Warehouse") {
                    //     $insertBranch = $conn->prepare("INSERT INTO branches (branch, area, rm, isWarehouse) VALUES (:branch, :area, :rm, 1)");
                    // } else if ($branch_status == "Transfer") {
                    //     if (in_array($branch, $warehouses)) {
                    //         $insertBranch = $conn->prepare("INSERT INTO branches (branch, area, rm, isWarehouse) VALUES (:branch, :area, :rm, 1)");
                    //     } else {
                    //         $insertBranch = $conn->prepare("INSERT INTO branches (branch, area, rm, isWarehouse) VALUES (:branch, :area, :rm, 0)");
                    //     }
                    // } else {
                    //     $insertBranch = $conn->prepare("INSERT INTO branches (branch, area, rm, isWarehouse) VALUES (:branch, :area, :rm, 0)");
                    // }
                    // $insertBranch->bindParam(":branch", $branch);
                    // $insertBranch->bindParam(":area", $area);
                    // $insertBranch->bindParam(":rm", $manager);
                    // $insertBranch->execute();

                    if ($branch_status == "Warehouse") {
                        $insertWarehouse = $conn->prepare("INSERT INTO warehouses (warehouse) VALUES (:warehouse)");
                        $insertWarehouse->bindParam(":warehouse", $branch);
                        $insertWarehouse->execute();
                    }
                }
            } catch (PDOException $e) {
                errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
            }
        }

        logs($conn, $approverId, $username, $manager, $region, $authorRole, $branch, $action = 'Approved', $deviceInfo, $created);
        $activity = "APPROVED $branch PROPOSAL FROM " . $manager;
        actLog($deviceInfo, $username, $activity);
        echo "updated";
        exit();
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }
} else {
    echo "error";
}
