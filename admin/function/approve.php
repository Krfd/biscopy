<?php

include("config.php");

if (isset($_GET['form_id'])) {
    $form_id = $_GET['form_id'];
    $user_id = $_GET['user_id'];

    $formAddress = $conn->prepare("SELECT branch_status, province, municipality, brgy FROM form WHERE id = :id AND user_id = :user_id");
    $formAddress->bindParam(":id", $form_id);
    $formAddress->bindParam(":user_id", $user_id);
    $formAddress->execute();

    $fetchFormAddress = $formAddress->fetchAll(PDO::FETCH_OBJ);

    if ($fetchFormAddress) {
        foreach ($fetchFormAddress as $add) {
            $branch_status = $add->branch_status;
            $province = $add->province;
            $municipality = $add->municipality;
            $brgy = $add->brgy;

            $province = trim($province);
            $municipality = trim($municipality);
            $brgy = trim($brgy);

            $checkAddress = $conn->prepare("SELECT province, municipality, brgy FROM form WHERE province = :province AND municipality = :municipality AND brgy = :brgy AND status = 'Approved' AND branch_status = :branch_status");
            $checkAddress->bindParam(":province", $province);
            $checkAddress->bindParam(":municipality", $municipality);
            $checkAddress->bindParam(":brgy", $brgy);
            $checkAddress->bindParam(":branch_status", $branch_status);
            $checkAddress->execute();

            $fetchAddress = $checkAddress->fetchAll(PDO::FETCH_OBJ);

            if ($fetchAddress) {
                echo "existing";
                exit();
            }
        }
    }

    $approve = $conn->prepare("UPDATE form SET status = 'Approved' WHERE id = :form_id AND user_id = :user_id");
    $approve->bindParam(":form_id", $form_id);
    $approve->bindParam(":user_id", $user_id);
    $approve->execute();

    $checkBranch = $conn->prepare("SELECT branch, branch_status, area, manager FROM form WHERE status = 'Approved' AND id = :id");
    $checkBranch->bindParam(":id", $form_id);
    $checkBranch->execute();

    $fetchBranches = $checkBranch->fetch(PDO::FETCH_OBJ);

    if ($fetchBranches) {
        $branch = $fetchBranches->branch;
        $branch_status = $fetchBranches->branch_status;
        $area = $fetchBranches->area;
        $manager = $fetchBranches->manager;

        if ($branch_status == "Warehouse") {
            $insertBranch = $conn->prepare("INSERT INTO branches (branch, area, rm, isWarehouse) VALUES (:branch, :area, :rm, 1)");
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

    echo "updated";
    exit();
} else {
    echo "error";
}
