<?php

include("config.php");

if (isset($_GET['form_id'])) {
    $form_id = $_GET['form_id'];
    $user_id = $_GET['user_id'];

    $formAddress = $conn->prepare("SELECT branch, branch_status, province, municipality, brgy FROM form WHERE id = :id AND user_id = :user_id");
    $formAddress->bindParam(":id", $form_id);
    $formAddress->bindParam(":user_id", $user_id);
    $formAddress->execute();

    $warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
    $warehouseLists->execute();
    $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

    $fetchFormAddress = $formAddress->fetchAll(PDO::FETCH_OBJ);

    if ($fetchFormAddress) {
        foreach ($fetchFormAddress as $add) {
            $branch = $add->branch;
            $branch_status = $add->branch_status;
            $province = $add->province;
            $municipality = $add->municipality;
            $brgy = $add->brgy;

            $province = trim($province);
            $municipality = trim($municipality);
            $brgy = trim($brgy);

            if ($branch_status == "New Branch") {
                $checkBranch = $conn->prepare("SELECT province, municipality, brgy FROM form WHERE province = :province AND municipality = :municipality AND brgy = :brgy AND status = 'Approved' AND branch_status = 'New Branch' AND branch != :branch");
                $checkBranch->bindParam(":province", $province);
                $checkBranch->bindParam(":municipality", $municipality);
                $checkBranch->bindParam(":brgy", $brgy);
                $checkBranch->bindParam(":branch", $branch);
                $checkBranch->execute();

                $result = $checkBranch->fetchAll(PDO::FETCH_OBJ);

                if (count($result) > 0) {
                    echo "branch";
                    exit();
                }
            }

            if ($branch_status == "Transfer") {
                $checkTransfer = $conn->prepare("SELECT branch, province, municipality, brgy FROM form WHERE province = :province AND municipality = :municipality AND brgy = :brgy AND branch != :branch AND branch_status != :branch_status AND status = 'Processing'");
                $checkTransfer->bindParam(":province", $province);
                $checkTransfer->bindParam(":municipality", $municipality);
                $checkTransfer->bindParam(":brgy", $brgy);
                $checkTransfer->bindParam(":branch", $branch);
                $checkTransfer->bindParam(":branch_status", $branch_status);
                $checkTransfer->execute();

                $result = $checkTransfer->fetchAll(PDO::FETCH_OBJ);

                if ($result) {
                    foreach ($result as $res) {
                        $transferBranch = $res->branch;

                        if (in_array($transferBranch, $warehouses)) {
                            // echo $transferBranch;
                            echo "warehouse";
                            exit();
                        } else {
                            // echo $transferBranch;
                            echo "branch";
                            exit();
                        }
                    }
                }
            }

            if ($branch_status == "Transfer") {
                // FOR APPROVED PROPOSALS
                $checkTransfer = $conn->prepare("SELECT branch, province, municipality, brgy FROM form WHERE province = :province AND municipality = :municipality AND brgy = :brgy AND status = 'Approved' AND branch_status != :branch_status AND branch != :branch AND (mapView != '' OR frontView != '' OR rightView != '' OR rearView != '' OR leftView != '')");
                $checkTransfer->bindParam(":province", $province);
                $checkTransfer->bindParam(":municipality", $municipality);
                $checkTransfer->bindParam(":brgy", $brgy);
                $checkTransfer->bindParam(":branch_status", $branch_status);
                $checkTransfer->bindParam(":branch", $branch);
                $checkTransfer->execute();

                $result = $checkTransfer->fetchAll(PDO::FETCH_OBJ);

                if ($result) {
                    foreach ($result as $res) {
                        $transferBranch = $res->branch;

                        if (in_array($transferBranch, $warehouses)) {
                            // echo $transferBranch;
                            echo "warehouse";
                            exit();
                        } else {
                            // echo $transferBranch;
                            echo "branch";
                            exit();
                        }
                    }
                }
            }



            if ($branch_status == "Warehouse") {
                $checkWarehouse = $conn->prepare("SELECT province, municipality, brgy FROM form WHERE province = :province AND municipality = :municipality AND brgy = :brgy AND status = 'Approved' AND branch_status = 'Warehouse' AND branch != :branch");
                $checkWarehouse->bindParam(":province", $province);
                $checkWarehouse->bindParam(":municipality", $municipality);
                $checkWarehouse->bindParam(":brgy", $brgy);
                $checkWarehouse->bindParam(":branch", $branch);
                $checkWarehouse->execute();

                $result = $checkWarehouse->fetchAll(PDO::FETCH_OBJ);

                if (count($result) > 0) {
                    echo "warehouse";
                    exit();
                }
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
