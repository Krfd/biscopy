<?php
include("config.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proposal</title>
    <link rel="icon" href="./icons/logo.jpg" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/shadow.css" />
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            background: #e4e9f7;
        }

        .form-control {
            border: 0px solid transparent;
            outline: 0.3px solid grey;
            box-shadow: 5px 5px transparent;
        }

        .form-control:focus {
            border: 0px solid #333333;
            outline: 0.3px solid #333333;
            box-shadow: 5px 5px #333333;
        }

        .wrap {
            word-wrap: break-word;
            overflow-wrap: break-word;
            word-break: break-all;
            white-space: normal;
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

<body class="overall-progress">
    <!-- IF APPROVED, MODAL TO ADD A TARGET DATE -->
    <?php

    $rm_id = isset($_GET['rm_id']) ? htmlspecialchars($_GET['rm_id']) : '';
    $proposal_id = isset($_GET['form_id']) ? htmlspecialchars($_GET['form_id']) : '';

    $userProposal = $conn->prepare("SELECT * FROM form WHERE id = :id AND user_id = :user_id");
    $userProposal->bindParam(":id", $proposal_id);
    $userProposal->bindParam(":user_id", $rm_id);
    $userProposal->execute();

    $fetchUserProposal = $userProposal->fetchAll(PDO::FETCH_OBJ);

    if ($fetchUserProposal) {
        foreach ($fetchUserProposal as $form) {

            $form_id = $form->id;
            $userId = $form->user_id;
            $rm = $form->manager;
            $branch = $form->branch;
            $branch_status = $form->branch_status;
            $area = $form->area;
            $ownership = $form->ownership;
            $target_date = $form->target_date;
            $mnth = $form->mnth;
            $yr = $form->yr;
            $regional_manager = $form->regional_manager;
            $rm_contact = $form->rm_contact;
            $branch_manager = $form->branch_manager;
            $bm_contact = $form->bm_contact;
            $cnc_manager = $form->cnc_manager;
            $cncm_contact = $form->cncm_contact;
            $whsman = $form->whsman;
            $whsman_contact = $form->whsman_contact;
            $company = $form->company;
            $prprty = $form->property;
            $population = $form->population;
            $household = $form->household;
            $livelihood = $form->livelihood;
            $firms = $form->firms;
            if (!empty($firms)) {
                $firm = explode(",", $firms);
            } else {
                $firm = [];
            }
            $countFirms = count($firm);

            $st = $form->street;
            $bldg = $form->building;
            $brgy = $form->brgy;
            $mncplty = $form->municipality;
            $prov = $form->province;
            $zip_code = $form->zip_code;
            $bank = $form->bank;
            $distance = $form->distance;
            $telcom = $form->telcom;
            $remarks = $form->remarks;
            $lot = $form->lot;
            $frontage = $form->frontage;

            if (!empty($telcom)) {
                $telco = explode(",", $telcom);
            } else {
                $telco = [];
            }

            $countTelco = count($telco);

            if (empty($remarks) || $remarks == '') {
                $wrap = "No remarks.";
            } else {
                $remarks = preg_replace('/([a-zA-Z0-9]{100,})/', '$1<br>', $remarks);
                $wrap = wordwrap($remarks, 200, "<br>\n", true);
            }

            $map = $form->mapView;
            $front = $form->frontView;
            $right = $form->rightView;
            $rear = $form->rearView;
            $left = $form->leftView;
            $landmark = $form->landmark;

            // $dissect = explode(", ", $landmark);
            $dissect = preg_split('/,\s*(?=users\/)/', $landmark);
            $status = $form->status;
            if (!empty($form->mintarget)) {
                $date = new DateTime($form->mintarget);
            } else {
                $date = new DateTime();
            }

            $target = $date->format('F j, Y');

            $warehouseLists = $conn->prepare("SELECT [branch]
            FROM [WH_SEQUENCE].[dbo].WH_INFO
            WHERE WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1')");
            $warehouseLists->execute();
            $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

            $currentYear = date("Y");
    ?>
            <!-- MODAL -->
            <div class="modal p-4 py-md-5 approved fade" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-hidden="true" id="addTargetDate">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <div class="modal-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="mb-0 fw-semibold text-center">
                                    <?php echo $branch; ?> has been <span class="text-success">Approved</span>
                                </h2>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <hr>
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                                <h3 class="fw-semibold mb-2">Proposal Details:</h3>
                                <small class="text-danger">
                                    <i class="bi bi-exclamation-circle-fill"></i> Minimum Target Date:
                                    <?php echo '<small class="fw-semibold">' . $target . '</small>'; ?>
                                </small>
                            </div>
                            <form id="approveForm" method="post" class="mt-3">
                                <div class="d-flex flex-column flex-column-reverse flex-md-row justify-content-between align-items-baseline gap-3">
                                    <div class="d-flex flex-column gap-3">
                                        <div><small>Branch: </small><small class="fw-bold"><?php echo $branch; ?></small></div>

                                        <?php if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))) { ?>
                                            <div><small>Warehouseman: </small><small class="fw-bold"><?php echo $whsman ?: "N/A"; ?></small></div>
                                        <?php } else { ?>
                                            <div><small>Branch Manager: </small><small class="fw-bold"><?php echo $branch_manager; ?></small></div>
                                            <div><small>CNC Manager: </small><small class="fw-bold"><?php echo $cnc_manager; ?></small></div>
                                        <?php } ?>

                                        <div><small>Province: </small><small class="fw-bold"><?php echo $prov; ?></small></div>
                                        <div><small>Municipality: </small><small class="fw-bold"><?php echo $mncplty; ?></small></div>
                                        <div><small>Barangay: </small><small class="fw-bold"><?php echo $brgy; ?></small></div>
                                    </div>
                                    <div class="d-flex flex-column gap-3 col-md-6">
                                        <div>
                                            <input type="hidden" name="region" value="<?php echo $area; ?>">
                                            <input type="hidden" name="approved_id" value="<?php echo $form_id; ?>">
                                            <input type="hidden" name="branch" value="<?php echo $branch; ?>">
                                            <small class="fw-bold">Target Date:</small>
                                            <div class="input-group input-group-sm mt-1">
                                                <select class="form-select" name="target_month" id="target_month_">
                                                    <?php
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
                                                    $selectedMonth = (!empty($mnth)) ? $mnth : $currentMonth;
                                                    foreach ($monthNames as $month) {
                                                        $selected = ($month == $selectedMonth) ? 'selected' : '';
                                                        echo "<option value=\"$month\" $selected>$month</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <select class="form-select" name="target_date" id="target_date_">
                                                </select>
                                                <select class="form-select" name="target_year" id="target_year_">
                                                    <?php
                                                    for ($year = $currentYear; $year <= $currentYear + 25; $year++) {
                                                        $selected = ($year == $yr) ? 'selected' : '';
                                                        echo "<option value=\"$year\" $selected>$year</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <?php if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))) { ?>
                                            <div>
                                                <small class="fw-bold">Warehouseman:</small>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="whsman" id="bm" maxlength="25" class="form-control input text-uppercase" placeholder="Enter name" value="<?php echo $whsman; ?>" oninput="this.value = this.value.toUpperCase(); checkInputs()" required>
                                                    <input type="tel" name="whsman_contact" id="bm_contact" maxlength="11" minlength="11" class="form-control" placeholder="09XX-XXX-XXXX" value="<?php echo $whsman_contact; ?>" required>
                                                </div>
                                            </div>
                                        <?php } else { ?>
                                            <div>
                                                <small class="fw-bold">Branch Manager:</small>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="bm" id="bm" maxlength="25" class="form-control input text-uppercase" placeholder="Enter name" value="<?php echo $branch_manager; ?>" oninput="this.value = this.value.toUpperCase(); checkInputs()" required>
                                                    <input type="tel" name="bm_contact" id="bm_contact" maxlength="11" minlength="11" class="form-control" placeholder="09XX-XXX-XXXX" value="<?php echo $bm_contact; ?>" required>
                                                </div>
                                            </div>
                                            <div>
                                                <small class="fw-bold">CNC Manager:</small>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" name="cnc" id="cnc" maxlength="25" class="form-control input text-uppercase" placeholder="Enter name" value="<?php echo $cnc_manager; ?>" oninput="this.value = this.value.toUpperCase(); checkInputs()" required>
                                                    <input type="tel" name="cnc_contact" id="cnc_contact" maxlength="11" minlength="11" class="form-control" placeholder="09XX-XXX-XXXX" value="<?php echo $cncm_contact; ?>" required>
                                                </div>
                                            </div>
                                        <?php } ?>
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
            </div>
            <!-- END OF MODAL -->
            <div class="d-block mx-auto dark-slate pt-md-5">
                <div class="d-flex justify-content-between align-items-center py-4 py-md-0 px-3 px-md-0">
                    <a href="userProposals.php" class="clearfix float-start ms-1 ms-md-5">
                        <button class="btn bg-light rounded-5 px-3 fw-bold shadow-sm" style="padding: 12px;" data-bs-toggle="popover" title="Return">
                            <i class="bi bi-arrow-left text-dark"></i>
                        </button>
                    </a>
                    <div class="d-flex gap-1 align-items-start me-0 me-md-5">
                        <?php echo '<a href="fpdf.php?form-id=' . $form_id . '&user-id=' . $userId . '" download>' ?>
                        <button type="button" class="btn bg-primary-subtle border border-primary text-primary-emphasis" data-bs-toggle="tooltip" title="Download"><i class="bi bi-download d-block d-md-none"></i><span class="d-none d-md-block">Download</span></button>
                        </a>
                        <?php
                        if ($status == 'Approved') {
                            echo '<div class="dropdown">';
                        } else {
                            echo '<div class="dropdown me-0 me-md-5">';
                        }
                        $disabled = ($status == "Approved" || $status == "Rejected") ? 'disabled' : '';
                        ?>
                        <button class="btn bg-primary-subtle border border-primary text-primary-emphasis" <?php echo $disabled ?> type="button" data-bs-toggle="dropdown" data-bs-toggle="tooltip" title="Update"><i class="bi bi-pencil-square d-block d-md-none"></i><span class="d-none d-md-block">Update</span></button>
                        <ul class="dropdown-menu px-1 shadow">
                            <?php

                            switch ($status) {
                                case "Processing":
                                    echo '<li><a href="#" class="dropdown-item rounded-1 text-primary-emphasis approve" data-branch="' . $branch . '" data-status="' . $branch_status . '" data-form_id="' . $form_id . '" data-user_id="' . $userId . '" data-role="ADMIN" data-region="' . $userRegion . '">Approve</a></li>
                                            <li><a href="#" class="dropdown-item rounded-1 text-danger-emphasis reject" data-form_id="' . $form_id . '" data-user_id="' . $userId . '" data-role="ADMIN" data-region="' . $userRegion . '">Reject</a></li>';
                                    break;
                                case "Rejected":
                                    echo '<li><a href="#" class="dropdown-item rounded-1 text-danger-emphasis text-danger fw-bold">Rejected</a></li>';
                                    break;
                                default:
                                    echo '<li><a href="#" class="dropdown-item rounded-1 text-primary-emphasis approve" data-branch="' . $branch . '" data-status="' . $branch_status . '" data-form_id="' . $form_id . '" data-user_id="' . $userId . '" data-role="ADMIN" data-region="' . $userRegion . '">Approve</a></li>
                                            <li><a href="#" class="dropdown-item rounded-1 text-danger-emphasis reject" data-form_id="' . $form_id . '" data-user_id="' . $userId . '" data-role="ADMIN" data-region="' . $userRegion . '">Reject</a></li>';
                            }
                            ?>
                        </ul>
                    </div>
                    <?php

                    // if ($status == 'Approved') {
                    //     if ($target_date && !empty($target_date)) {
                    //         echo '<button type="button" class="btn btn-primary me-0 me-md-5" data-bs-toggle="modal" data-bs-target="#addTargetDate">Edit Target Date</button>';
                    //     } else {
                    //         echo '<button type="button" class="btn btn-primary me-0 me-md-5" data-bs-toggle="modal" data-bs-target="#addTargetDate">Add Target Date</button>';
                    //     }
                    // }
                    ?>

                </div>
            </div>
            <h1 class="fw-bold text-center">
                <?php echo $branch . " Proposal - " . $rm ?>
            </h1>
            <form action="config.php" class="d-block mx-auto container p-3 p-lg-5 " method="post" enctype="multipart/form-data">
                <div class="p-4 border border-1 rounded shadow-sm" style="background-color: rgb(241 245 249);">
                    <?php
                    if ($status != 'Rejected') {
                        if (empty($map) || empty($front) || empty($right) || empty($rear) || empty($left) || empty($landmark)) {
                            echo '<div class="d-block text-center mt-3 mt-md-5"><h5 class="fw-bold">Note: <span class="text-danger">This branch has been transferred or is in the process of being transferred.</span></h5></div>';
                        }
                    }
                    ?>
                    <div class="container px-0 px-md-5 pt-3 pt-md-5 d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold">Branch Information</h2>
                        <h5 class="fw-semibold text-end clearfix float-end"><span class="d-none d-md-block"><?php echo date("F j, Y") ?></span><span class="d-block d-md-none fs-6"><?php echo date("m-j-y") ?></span></h5>
                    </div>
                    <!-- BRANCH AND REGION -->
                    <div class="d-block d-md-flex justify-content-center align-items-start pt-4">
                        <input type="hidden" name="manager" value="<?php echo $username ?>" required>
                        <div class="d-block col-12 col-md-5 mx-auto">
                            <div class="col">
                                <div>
                                    <label for="branch" class="fw-bold">Branch </label>
                                    <br />
                                    <input type="text" name="branch" id="branch" required class="form-control mt-1" value="<?php echo $branch; ?>" readonly />
                                </div>
                            </div>
                            <div>
                                <div class="d-flex col align-items-end my-4 my-lg-5 justify-content-between">
                                    <div class="d-block col-12 col-md-6">
                                        <input type="text" class="form-control" value="<?php echo $branch_status; ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-block col-12 col-md-5 mx-auto">
                            <div>
                                <label for="area" class="fw-bold">Area/Region </label>
                                <br />
                                <input type="text" name="area" id="area" required class="form-control mt-1" value="<?php echo $area ?>" readonly />
                            </div>
                            <div class="d-block d-lg-flex col my-3 gap-3 gap-md-5 align-items-end mt-4 justify-content-between">
                                <div class="d-block col-md-8 col-lg-5">
                                    <input type="text" class="form-control" name="" value="<?php echo $ownership; ?>" readonly>
                                </div>
                                <div class="mt-3 mt-lg-0">
                                    <span class="fw-bold">Target Date </span>
                                    <div class="input-group mt-1">
                                        <input type="text" class="form-control" value="<?php echo $mnth ?>" readonly>
                                        <input type="text" class="form-control" value="<?php echo $yr ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- MANAGERS -->
                    <div class="d-block d-md-flex justify-content-evenly align-items-end gap-5 py-md-4 mx-auto">
                        <div class="d-block col-12 col-md-3">
                            <div class="mb-2">
                                <h3 class="fw-bold">Managers: </h3>
                                <label for="rm" class="fw-bold mb-1">Regional Manager </label>
                                <br />
                                <input type="text" name="rm" id="rm" required class="form-control" value="<?php echo $regional_manager ?>" readonly />
                            </div>
                            <div>
                                <label for="rm_contact" class="fw-bold mb-1">Contact Number </label>
                                <br />
                                <input type="tel" name="rm_contact" id="rm_contact" maxlength="11" required class="form-control" value="<?php echo $rm_contact ?>" readonly />
                            </div>
                        </div>
                        <div class="d-block col-12 col-md-3 mt-3 mt-md-0">
                            <div class="mb-2">
                                <label for="bm" class="fw-bold mb-1">Branch Manager </label>
                                <br />
                                <input type="text" name="bm" id="bm" required class="form-control" value="<?php echo $branch_manager ?>" <?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? 'disabled placeholder="N/A"' : "" ?> readonly />
                            </div>
                            <div>
                                <label for="bm_contact" class="fw-bold mb-1">Contact Number </label>
                                <br />
                                <input type="tel" name="bm_contact" id="bm_contact" maxlength="11" required class="form-control" value="<?php echo $bm_contact ?>" <?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? 'disabled placeholder="N/A"' : "" ?> readonly />
                            </div>
                        </div>
                        <div class="d-block col-12 col-md-3 mt-3 mt-md-0">
                            <div class="mb-2">
                                <label for="cncm" class="fw-bold mb-1"><?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? "Warehouseman" : "CNC Manager" ?> </label>
                                <br />
                                <input type="text" name="cncm" id="cncm" required class="form-control" value="<?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? ($whsman ?: "N/A") : $cnc_manager ?>" readonly />
                            </div>
                            <div>
                                <label for="cncm_contact" class="fw-bold mb-1">Contact Number </label>
                                <br />
                                <input type="tel" name="cncm_contact" id="cncm_contact" maxlength="11" required class="form-control" value="<?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? ($whsman_contact ?: "N/A") : $cncm_contact ?>" readonly />
                            </div>
                        </div>
                    </div>
                    <!-- COMPANY -->
                    <div class="d-block d-md-flex justify-content-between align-items-start py-4 px-md-4 px-lg-5 gap-3 mx-auto">
                        <div class="d-block col">
                            <div>
                                <h3 class="fw-bold">Company: </h3>
                            </div>
                            <div class="d-block col">
                                <?php

                                echo '<div class="d-flex gap-1 col">
                                    <input type="radio" checked class="form-check-input" readonly/> 
                                    <label class="fw-semibold">' . $company . '</label> 
                                    </div>';
                                if (empty($prprty) || $prprty == "") {
                                } else {
                                    echo '<div class="d-flex gap-1 col">
                                    <input type="radio" checked class="form-check-input" readonly/> 
                                    <label class="fw-semibold">' . $prprty . '</label> 
                                    </div>';
                                }
                                ?>
                            </div>
                        </div>
                        <div class="d-block mt-3 mt-md-0 col">
                            <div class="d-flex justify-content-between align-items-baseline gap-3">
                                <div class="d-flex justify-content-between align-items-baseline gap-3">
                                    <h3 class="fw-bold">Nearest Bank: </h3>
                                    <?php

                                    if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))) {
                                        echo '<span>N/A</span>';
                                    } else {
                                        if (empty($bank)) {
                                            echo "<span>No bank selected</span>";
                                        }
                                    }

                                    ?>
                                </div>
                                <?php
                                if ($branch_status != "Warehouse") {
                                    if (!($branch_status == "Transfer" && in_array($branch, $warehouses))) {
                                        if ($distance != "") {
                                            echo '<p class="text-end">Distance (Km):</p>';
                                        }
                                    }
                                }

                                ?>
                            </div>

                            <div class="d-block">
                                <?php

                                $explodeDist = explode(",", $distance);
                                $bank = explode(", ", $bank);
                                $countBank = count($bank);

                                for ($i = 0; $i < $countBank; $i++) {

                                    if ($branch_status != "Warehouse" || ($branch_status == "Transfer" && !in_array($branch, $warehouses))) {
                                        if (!$bank[$i] == '') {
                                            foreach ($bank as $center) {
                                                $center;
                                            }
                                            $cen = explode(",", $center);
                                            foreach ($cen as $e) {

                                                echo '<div class="d-flex gap-1 col">
                                                        <input type="radio" checked class="form-check-input">
                                                        <label class="form-check-label fw-semibold">' . $e . '</label>
                                                        <span class=" ps-3 ms-auto"><strong>' . $explodeDist[$i++] . '</strong> Km/s.</span>
                                                    </div>';
                                            }
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <!-- TELECOM -->
                        <div class="d-block mt-4 mt-md-0 col-md-3">
                            <div class="d-block ms-md-5">
                                <div class="d-flex align-items-center gap-3">
                                    <h3 class="fw-bold">Telco:</h3>
                                    <?php
                                    echo $branch_status == "Warehouse" && ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? '<span>No telco selected</span>' : '';
                                    echo $countTelco == 0 ? "<span>No telco selected</span>" : "" ?>
                                </div>
                                <div class="d-block">
                                    <?php

                                    if ($branch_status != "Warehouse" || !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
                                        if ($countTelco) {
                                            for ($m = 0; $m < $countTelco; $m++) {
                                                if (!$telco[$m] == "") {
                                                    echo '<div class="d-flex gap-1 col">
                                                        <input type="radio" checked class="form-check-input">
                                                        <label class="form-check-label fw-semibold">' . $telco[$m] . '</label>
                                                    </div>';
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- COMPETITORS, POPULATION, AND LIVELIHOOD -->
                    <div class="d-block d-md-flex justify-content-between align-items-baseline py-2 py-md-4 px-md-4 px-lg-5 gap-3 mx-auto">
                        <div class="d-block col-md-4">
                            <div class="d-block col">
                                <div class="d-flex align-items-center gap-3">
                                    <h3 class="fw-bold">Competitors:</h3>
                                    <?php

                                    if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))) {
                                        echo '<span>N/A</span>';
                                    } else {
                                        if (empty($firms) || $countFirms == 0) {
                                            echo "<span>No competitors indicated</span>";
                                        }
                                    }

                                    ?>
                                </div>
                                <?php

                                if (!$branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
                                    if ($countFirms) {
                                        for ($n = 0; $n < $countFirms; $n++) {
                                            if (!$firm[$n] == "") {
                                                echo '<div class="d-flex gap-1 col">
                                                <input type="radio" checked class="form-check-input">
                                                <label class="form-check-label fw-semibold">' . $firm[$n] . '</label>
                                            </div>';
                                            }
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <div class="d-block mt-3 mt-md-0 col-md-4">
                            <div class="d-block col">
                                <?php
                                echo '<p>Lot area: <strong>' . $lot . '</strong> sqms.</p>';
                                echo '<p>Frontage area: <strong>' . $frontage . '</strong> sqms.</p>';
                                echo '<p>Number of Population: ' . ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? "<span>N/A</span>" : '<span class="fw-bold">' . $population . '</span>') . '</p>';
                                echo '<p>Households: ' . ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? "<span>N/A</span>" : '<span class="fw-bold">' . $household . '</span>') . '</p>';
                                ?>
                            </div>
                        </div>
                        <div class="d-block mt-3 mt-md-0 col-md-3">
                            <div class="d-block">
                                <?php
                                // echo '<p>Livelihood: ' . ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? "<span>N/A</span>" : '<span class="fw-bold">' . $livelihood . '</span>') . '</p>';
                                echo '<p>Livelihood: ';

                                if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))) {
                                    echo "<span>N/A</span>";
                                } else {
                                    $livelihood_array = array_map('trim', explode(',', $livelihood));

                                    echo '<ul>';
                                    foreach ($livelihood_array as $item) {
                                        echo '<li class="fw-bold">' . htmlspecialchars($item) . '</li>';
                                    }
                                    echo '</ul>';
                                }

                                echo '</p>';
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- ADDRESS -->
                    <div class="d-block pb-2 pb-md-4 px-md-4 px-lg-5 mx-auto mt-4 mt-md-0">
                        <div>
                            <h3 class="fw-bold">Address:</h3>
                        </div>
                        <div class="p-0">
                            <div class="d-block d-md-flex justify-content-evenly gap-md-3 gap-lg-5">
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="province" class="fw-bold mb-1 form-label">Province </label>
                                    <input type="text" name="province" id="province" class="form-control" value="<?php echo $prov ?>" readonly>
                                </div>
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="municipality" class="fw-bold mb-1 form-label">Municipality </label>
                                    <input type="text" name="municipality" id="municipality" class="form-control" value="<?php echo $mncplty ?>" readonly>
                                </div>
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="zip" class="fw-bold mb-1 form-label">Zip Code </label>
                                    <input type="text" name="zip_code" id="zip_code" class="form-control" value="<?php echo $zip_code ?>" readonly>
                                </div>
                            </div>
                            <div class="d-block d-md-flex justify-content-evenly gap-md-3 gap-lg-5 mt-0 mt-md-3">
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="brgy" class="fw-bold mb-1 form-label">Barangay </label>
                                    <input type="text" name="brgy" id="brgy" class="form-control" value="<?php echo $brgy ?>" readonly>
                                </div>
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="st" class="fw-bold mb-1 form-label">Street </label>
                                    <input type="text" name="street" id="street" class="form-control" value="<?php echo $st ?>" readonly>
                                </div>
                                <div class="col form-group mb-3 mb-md-1">
                                    <label for="bldg" class="fw-bold mb-1 form-label">Building Name </label>
                                    <input type="text" name="bldg" id="bldg" class="form-control" value="<?php echo $bldg ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- IMAGES -->
                    <div class="d-block py-2 py-md-4 mx-auto d-md-flex flex-wrap gap-4 px-md-4 px-lg-5">
                        <?php

                        $mapView = '../' . $map;
                        $frontView = '../' . $front;
                        $rightView = '../' . $right;
                        $rearView = '../' . $rear;
                        $leftView = '../' . $left;


                        function notFound()
                        {
                            echo "../notfound.php";
                        }
                        ?>

                        <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                            <h5 class="fw-bold">Google Map View </h5>
                            <a href="<?php echo $map ? str_replace(' ', '%20', $mapView) : notFound() ?>" target="_blank">
                                <img src="<?php echo $mapView ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" />
                            </a>
                        </div>
                        <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                            <h5 class="fw-bold">Front View </h5>
                            <a href="<?php echo $front ? str_replace(' ', '%20', $frontView) : notFound() ?>" target="_blank">
                                <img src="<?php echo $frontView ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" />
                            </a>
                        </div>
                        <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                            <h5 class="fw-bold">Right View </h5>
                            <a href="<?php echo $right ? str_replace(' ', '%20', $rightView) : notFound() ?>" target="_blank">
                                <img src="<?php echo $rightView ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" />
                            </a>
                        </div>
                        <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                            <h5 class="fw-bold">Rear View </h5>
                            <a href="<?php echo $rear ? str_replace(' ', '%20', $rearView) : notFound() ?>" target="_blank">
                                <img src="<?php echo $rearView ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" />
                            </a>
                        </div>
                        <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                            <h5 class="fw-bold">Left View </h5>
                            <a href="<?php echo $left ? str_replace(' ', '%20', $leftView) : notFound() ?>" target="_blank">
                                <img src="<?php echo $leftView ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" />
                            </a>
                        </div>

                        <?php

                        $start = 2;
                        $arr = [];

                        foreach ($dissect as $index => $item) {
                            $arr[$start + $index] = $dissect;
                            $landmark = '../' . $item;
                            $landmark ? $landmark : notFound();
                        ?>
                            <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                                <h5 class="fw-bold">Landmark <?php echo $index + 1 ?> </h5>
                                <a href="<?php echo $landmark ? str_replace(' ', '%20', $landmark) : notFound() ?>" target="_blank">
                                    <img src="<?php echo $landmark ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" />
                                </a>
                            </div>
                        <?php
                        }
                        ?>

                    </div>
                    <div class="d-block py-md-4 mx-auto d-md-flex flex-wrap gap-4 px-md-5">
                        <?php

                        echo '<div class="mt-5 mt-md-0">
                                <h3 class="fw-bold">Remarks: </h3>
                                <p class="fw-semibold wrap">' . $wrap . '</p>
                                </div>';
                        ?>
                    </div>
            </form>
            </div>
    <?php include("layout/footer.php");
        }
    }
    ?>
    <!-- BOOTSTRAP -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- JQUERY -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- ALERTS -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="js/checkAdminInternetConnection.js"></script>
    <!-- APPROVE VALIDATION -->
    <script src="js/approveValidation.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            $(document).on('submit', '#approveForm', function(e) {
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
                            url: "function/updateApproved.php",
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
                                        }).then(() => {
                                            location.href = 'userProposals.php';
                                        })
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

            var target = "<?php echo $target ?>";
            console.log(`TARGET: ${target}`)

            // ADD NEW TARGET DATE FOR APPROVED
            function generateDayOptions(modal_id) {

                const selectElement = document.getElementById("target_date_");
                if (!selectElement) {
                    return;
                }
                const today = new Date();
                const currentMonth = today.getMonth();
                const currentYear = today.getFullYear();
                const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
                selectElement.innerHTML = "";

                for (let i = 1; i <= daysInMonth; i++) {
                    const option = document.createElement("option");
                    option.value = i;
                    option.textContent = i;

                    selectElement.appendChild(option);
                }
            }

            document.querySelectorAll('.modal').forEach(function(modal) {
                const modalId = modal.id;
                generateDayOptions(modalId);
            });

            function generateDateSelectors() {
                const daySelect = document.getElementById('target_date_');
                const monthSelect = document.getElementById('target_month_');
                const yearSelect = document.getElementById('target_year_');

                const today = new Date();
                today.setDate(today.getDate() + 1);

                const tomorrowDay = today.getDate();
                const tomorrowMonth = today.getMonth();
                const tomorrowYear = today.getFullYear();

                const monthNames = [
                    "January", "February", "March", "April", "May", "June",
                    "July", "August", "September", "October", "November", "December"
                ];

                const targetDate = new Date(target);

                const targetDay = targetDate.getDate();
                const targetMonth = targetDate.getMonth();
                const targetYear = targetDate.getFullYear();

                if (!monthSelect || !yearSelect || !daySelect) {
                    console.error("One of the date select elements is missing.");
                    return;
                }

                monthSelect.value = monthNames[targetMonth];
                yearSelect.value = targetYear;

                const daysInMonth = new Date(targetYear, targetMonth + 1, 0).getDate();

                daySelect.innerHTML = '';
                for (let i = 1; i <= daysInMonth; i++) {
                    const option = document.createElement('option');
                    option.value = i;
                    option.textContent = i;

                    if (i === targetDay) {
                        option.selected = true;
                    }

                    daySelect.appendChild(option);
                }
            }

            generateDateSelectors();

            // UPDATE THE STATUS
            $(".approve").click(function(e) {
                e.preventDefault();
                var branchName = $(this).attr("data-branch")
                var form_id = $(this).attr("data-form_id");
                var user_id = $(this).attr("data-user_id");
                var authorRole = $(this).attr("data-role");
                var userRegion = $(this).attr("data-region");
                var username = "<?php echo $username ?>"
                var approverId = "<?php echo $user_id; ?>";

                // console.log(approverId)
                console.log(`BRANCH :  ${branchName}`)
                console.log(`USER REGION: ${userRegion}`)
                // console.log(`BRANCH STATUS: ${branch_status}`)

                // CONFIRMATION OF BRANCH FROM PHASE 2
                // THIS WILL CHECK IF THE BRANCH HAS A PENDING TASKS BEFORE ALLOWING TRANSFER APPROVAL

                $.ajax({
                    type: "GET",
                    url: "api/checkExistingApprovedBranch.php",
                    dataType: "json",
                    data: {
                        branch: branchName,
                        // branch_status: branch_status
                    },
                    success: function(res) {

                        let swalConfig;

                        // console.log(`HAS PENDING: ${res.hasPending}`)

                        if (res.hasPending) {
                            swalConfig = {
                                title: "Previous branch still has pending tasks",
                                text: "If you proceed, this will override all the progress of the current branch.",
                                icon: "warning",
                                showCancelButton: true,
                                confirmButtonText: "Approve Anyway",
                                confirmButtonColor: "#dc3545",
                                cancelButtonText: "Cancel"
                            }
                        } else {
                            swalConfig = {
                                title: "Approve this proposal?",
                                icon: "question",
                                showCancelButton: true,
                                confirmButtonText: "Approve",
                                confirmButtonColor: "#45eb45",
                                cancelButtonText: "Cancel",
                                cancelButtonColor: "#dc3545",
                            };
                        }

                        Swal.fire(swalConfig).then((result) => {
                            if (!result.isConfirmed) return;

                            $.ajax({
                                type: "GET",
                                url: "function/approve.php",
                                data: {
                                    form_id: form_id,
                                    user_id: user_id,
                                    username: username,
                                    userRegion: userRegion,
                                    approverId: approverId,
                                    authorRole: authorRole
                                },
                                success: function(response) {
                                    switch (response) {
                                        case "updated":
                                            approvalSuccessful = true;
                                            Swal.fire({
                                                icon: "success",
                                                timer: 1000,
                                                iconColor: "#28a745",
                                                title: "Proposal has been approved.",
                                                html: "Closing in <b></b> milliseconds.",
                                                timerProgressBar: true,
                                                allowOutsideClick: false,
                                                didOpen: () => {
                                                    Swal.showLoading();
                                                    const timer = Swal.getPopup().querySelector("b");
                                                    timerInterval = setInterval(() => {
                                                        timer.textContent = `${Swal.getTimerLeft()}`;
                                                    }, 100);
                                                },
                                                willClose: () => {
                                                    clearInterval(timerInterval);
                                                }
                                            }).then(() => {
                                                location.reload();
                                            })
                                            break;
                                        case "error":
                                            Swal.fire({
                                                icon: "error",
                                                title: "Proposal was not approved. Please try again.",
                                                iconColor: "#dc3545",
                                            });
                                            break;
                                        case "warehouse":
                                            Swal.fire({
                                                icon: "error",
                                                title: "Unavailable Location",
                                                // title: response,
                                                text: "There is an existing warehouse in this address.",
                                                iconColor: "#dc3545",
                                                confirmButtonText: "OKAY"
                                            })
                                            break;
                                        case "branch":
                                            Swal.fire({
                                                icon: "error",
                                                title: "Unavailable Location",
                                                // title: response,
                                                text: "There is an existing branch in this address.",
                                                iconColor: "#dc3545",
                                                confirmButtonText: "OKAY"
                                            })
                                            break;
                                        default:
                                            Swal.fire({
                                                icon: "error",
                                                title: response,
                                                iconColor: "#dc3545",
                                            }).then(() => {
                                                location.reload();
                                            });
                                    }
                                },
                            });

                        })
                    }
                })
            })

            $(".reject").click(function(e) {
                e.preventDefault();
                var form_id = $(this).attr("data-form_id");
                var user_id = $(this).attr("data-user_id");
                var authorRole = $(this).attr("data-role");
                var userRegion = $(this).attr("data-region");
                var username = "<?php echo $username ?>";
                var approverId = "<?php echo $user_id ?>";

                Swal.fire({
                    title: "Reject this proposal?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Confirm",
                    confirmButtonColor: "#45eb45",
                    cancelButtonText: "Cancel",
                    cancelButtonColor: "#dc3545",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "GET",
                            url: "function/reject.php",
                            data: {
                                form_id: form_id,
                                user_id: user_id,
                                authorRole: authorRole,
                                username: username,
                                userRegion: userRegion,
                                approverId: approverId
                            },
                            success: function(response) {
                                switch (response) {
                                    case "updated":
                                        Swal.fire({
                                            icon: "success",
                                            timer: 1000,
                                            iconColor: "#28a745",
                                            title: "Proposal has been rejected.",
                                            timerProgressBar: true,
                                            allowOutsideClick: false,
                                            didOpen: () => {
                                                Swal.showLoading();
                                                const timer = Swal.getPopup().querySelector("b");
                                                timerInterval = setInterval(() => {
                                                    timer.textContent = `${Swal.getTimerLeft()}`;
                                                }, 100);
                                            },
                                            willClose: () => {
                                                clearInterval(timerInterval);
                                            }
                                        }).then(() => {
                                            location.href = 'userProposals.php';
                                        });
                                        break;
                                    case "error":
                                        Swal.fire({
                                            icon: "error",
                                            title: "Proposal was not rejected. Please try again.",
                                        }).then(() => {
                                            location.reload();
                                        });
                                        break;
                                    default:
                                        Swal.fire({
                                            icon: "error",
                                            title: response,
                                        }).then(() => {
                                            location.reload();
                                        });
                                }
                            },
                        });
                        return false;
                    }
                });

            })
        })
    </script>
</body>

</html>