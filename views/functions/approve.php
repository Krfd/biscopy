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

    $formAddress = $conn->prepare("SELECT branch, branch_status, province, municipality, brgy, created FROM form WHERE id = :id AND user_id = :user_id");
    $formAddress->bindParam(":id", $form_id);
    $formAddress->bindParam(":user_id", $user_id);
    $formAddress->execute();

    $warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
    $warehouseLists->execute();
    $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

    $fetchFormAddress = $formAddress->fetchAll(PDO::FETCH_OBJ);

    $approve = $conn->prepare("UPDATE form SET status = 'Approved', mintarget = DATEADD(DAY, 1, DATEADD(MONTH, 3, CAST(SYSDATETIME() AS DATE))) WHERE id = :form_id AND user_id = :user_id");
    $approve->bindParam(":form_id", $form_id, PDO::PARAM_INT);
    $approve->bindParam(":user_id", $user_id, PDO::PARAM_INT);
    $approve->execute();

    $checkBranch = $conn->prepare("SELECT branch, branch_status, area, manager, created FROM form WHERE status = 'Approved' AND id = :id");
    $checkBranch->bindParam(":id", $form_id);
    $checkBranch->execute();

    $fetchBranches = $checkBranch->fetch(PDO::FETCH_OBJ);

    if ($fetchBranches) {
        $branch = $fetchBranches->branch;
        $branch_status = $fetchBranches->branch_status;
        $area = $fetchBranches->area;
        $manager = $fetchBranches->manager;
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

            $prevent = $conn->prepare("SELECT branch FROM branches WHERE branch = :branch AND isWarehouse = :isWarehouse");
            $prevent->bindParam(":branch", $branch);
            $prevent->bindParam(":isWarehouse", $isWarehouse);
            $prevent->execute();

            $exists = $prevent->fetchColumn();

            if (!$exists) {
                if ($branch_status == "Warehouse") {
                    $insertBranch = $conn->prepare("INSERT INTO branches (branch, area, rm, isWarehouse) VALUES (:branch, :area, :rm, 1)");
                } else if ($branch_status == "Transfer") {
                    if (in_array($branch, $warehouses)) {
                        $insertBranch = $conn->prepare("INSERT INTO branches (branch, area, rm, isWarehouse) VALUES (:branch, :area, :rm, 1)");
                    } else {
                        $insertBranch = $conn->prepare("INSERT INTO branches (branch, area, rm, isWarehouse) VALUES (:branch, :area, :rm, 0)");
                    }
                } else {
                    $insertBranch = $conn->prepare("INSERT INTO branches (branch, area, rm, isWarehouse) VALUES (:branch, :area, :rm, 0)");
                }
                $insertBranch->bindParam(":branch", $branch);
                $insertBranch->bindParam(":area", $area);
                $insertBranch->bindParam(":rm", $manager);
                $insertBranch->execute();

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

    // if (empty($authorRole)) {
    $authorRole = 'BOSS';
    // }

    logs($conn, $approverId, $username, $manager, $authorRole, $branch, $deviceInfo, $created);
    $activity = "APPROVED $branch PROPOSAL FROM " . $manager;
    actLog($deviceInfo, $username, $activity);
    echo "updated";
    exit();
} else {
    echo "error";
}
