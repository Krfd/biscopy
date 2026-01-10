<?php

include("../../config/conn.php");
include("../../functions/activityLog.php");

$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
$deviceInfo = $hostname;

if (isset($_GET['form_id']) && isset($_GET['user_id'])) {
    $form_id = $_GET['form_id'];
    $user_id = $_GET['user_id'];
    $authorRole = $_GET['authorRole'];
    $username = $_GET['username'];
    $adminId = $_GET['approverId'];
    $region = $_GET['userRegion'];

    try {

        $selectForm = $conn->prepare("SELECT user_id, manager, branch, branch_status, created FROM form WHERE user_id = :user_id AND id = :id");
        $selectForm->bindParam(":user_id", $user_id);
        $selectForm->bindParam(":id", $form_id);
        $selectForm->execute();

        $fetchForm = $selectForm->fetch(PDO::FETCH_OBJ);

        $isWarehouse = 0;

        $person_id = $fetchForm->user_id;
        $manager = $fetchForm->manager;
        $branch = $fetchForm->branch;
        $branch_status = $fetchForm->branch_status;
        $created = $fetchForm->created;

        try {
            switch ($branch_status) {
                case "Transfer":
                    $checkTransferBranch = $conn->prepare("SELECT [branch]
                    FROM [WH_SEQUENCE].[dbo].WH_INFO
                    WHERE WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1') AND branch = :warehouse");
                    $checkTransferBranch->bindParam(":warehouse", $branch);
                    $checkTransferBranch->execute();

                    $results = $checkTransferBranch->fetchAll(PDO::FETCH_ASSOC);

                    if (count($results) > 0) {
                        $isWarehouse = 1;
                    } else {
                        $isWarehouse = 0;
                    }
                    break;
                case "Warehouse":
                    $isWarehouse = 1;
                    break;
                case "New Branch":
                    $isWarehouse = 0;
                    break;
            }
        } catch (PDOException $e) {
            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        }

        $reject = $conn->prepare("UPDATE form SET status = 'Rejected', created = :created WHERE id = :form_id AND user_id = :user_id");
        $reject->bindParam(":created", $created);
        $reject->bindParam(":form_id", $form_id);
        $reject->bindParam(":user_id", $user_id);
        $reject->execute();

        try {
            $logRejected = $conn->prepare("INSERT INTO rejectedProposals (branch, branchStatus, manager, isWarehouse, logTime) 
        VALUES(:branch, :branchStatus, :manager, :isWarehouse, SYSDATETIME())");
            $logRejected->bindParam(":branch", $branch);
            $logRejected->bindParam(":branchStatus", $branch_status);
            $logRejected->bindParam(":manager", $manager);
            $logRejected->bindParam(":isWarehouse", $isWarehouse, PDO::PARAM_INT);
            $logRejected->execute();
        } catch (PDOException $e) {
            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        }

        logs($conn, $adminId, $username, $manager, $region, $authorRole, $branch, $action = 'Rejected', $deviceInfo, $created);
        $activity = "REJECTED A PROPOSAL FROM " . $manager;
        actLog($deviceInfo, $username, $activity);
        echo "updated";
        exit();
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }
} else {
    echo "error";
}
