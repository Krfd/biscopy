<?php
include("functions/config.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proposal</title>
    <!-- Icon -->
    <link rel="icon" href="../icons/logo.jpg" />

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css" />

    <!-- INPUT SHADOW CSS -->
    <link rel="stylesheet" href="css/shadow.css" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />

    <!-- Alerts -->
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />

    <!-- BOOTSTRAP ICONS -->
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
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

        body {
            background: #e4e9f7;
        }

        .wrap {
            word-wrap: break-word;
            /* Older browsers */
            overflow-wrap: break-word;
            /* Newer browsers */
            word-break: break-all;
            /* Ensures breaking of long words */
            white-space: normal;
        }
    </style>
</head>

<body>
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
            $user_id = $form->user_id;
            $rm = $form->manager;
            $branch = $form->branch;
            $branch_status = $form->branch_status;
            $area = $form->area;
            $ownership = $form->ownership;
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
            $livelihood = $form->livelihood;
            $firms = $form->firms;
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

            if (!empty($firms)) {
                $firm = explode(",", $firms);
            } else {
                $firm = [];
            }

            $countFirms = count($firm);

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

            $dissect = explode(", ", $landmark);

            $status = $form->status;

            $warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
            $warehouseLists->execute();
            $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);
    ?>
            <div class="d-block mx-auto pt-md-5">
                <div class="d-flex justify-content-between align-items-center py-4 py-md-0 px-3 px-md-0">
                    <a href="proposals.php" class="clearfix float-start ms-2 ms-md-5">
                        <button class="btn bg-light rounded-5 px-3 fw-bold shadow-sm" style="padding: 12px;" data-bs-toggle="popover" title="Return">
                            <i class="bi bi-arrow-left text-dark"></i>
                        </button>
                    </a>
                    <div class="d-flex gap-1 align-items-start me-0 me-md-5">
                        <?php echo '<a href="../fpdf.php?form-id=' . $form_id . '&user-id=' . $user_id . '" download>' ?>
                        <button type="button" class="btn bg-primary-subtle border border-primary text-primary-emphasis" data-bs-toggle="tooltip" title="Download"><i class="bi bi-download d-block d-md-none"></i><span class="d-none d-md-block">Download</span></button>
                        </a>
                    </div>
                </div>
                <h1 class="fw-bold text-center">
                    <?php echo $branch . " Proposal - " . $rm ?>
                </h1>
                <form action="#" class="d-block mx-auto container p-3 p-lg-5 " method="post" enctype="multipart/form-data">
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
                            <div class="d-block col-12 col-md-5 mx-auto">
                                <div class="col">
                                    <div>
                                        <label for="branch" class="fw-bold">Branch </label>
                                        <br />
                                        <input type="text" name="branch" id="branch" required class="form-control mt-1" value="<?php echo $branch; ?>" readonly />
                                    </div>
                                </div>
                                <div>
                                    <div class="col-12 col-md-4 my-3 mt-4 mt-lg-5">
                                        <div class="d-block">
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
                                <div class="d-block d-lg-flex col my-3 gap-3 gap-md-4 align-items-end mt-4 justify-content-between">
                                    <div class="d-block col-md-5">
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
                                    <label for="rm_contact" class="fw-bold mb-1">Contact Number</label>
                                    <br />
                                    <input type="tel" name="rm_contact" id="rm_contact" maxlength="11" required class="form-control" value="<?php echo $rm_contact ?>" readonly />
                                </div>
                            </div>
                            <div class="d-block col-12 col-md-3 mt-3 mt-md-0">
                                <div class="mb-2">
                                    <label for="bm" class="fw-bold mb-1">Branch Manager </label>
                                    <br />
                                    <input type="text" name="bm" id="bm" required class="form-control" value="<?php echo $branch_manager ?>" readonly <?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? 'disabled placeholder="N/A"' : $branch_manager ?> />
                                </div>
                                <div>
                                    <label for="bm_contact" class="fw-bold mb-1">Contact Number</label>
                                    <br />
                                    <input type="tel" name="bm_contact" id="bm_contact" maxlength="11" required class="form-control" value="<?php echo $bm_contact ?>" readonly <?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? 'disabled placeholder="N/A"' : $bm_contact ?> />
                                </div>
                            </div>
                            <div class="d-block col-12 col-md-3 mt-3 mt-md-0">
                                <div class="mb-2">
                                    <label for="cncm" class="fw-bold mb-1"><?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? 'Warehouse Man' : 'CNC Manager' ?> </label><br />
                                    <input type="text" name="cncm" id="cncm" required class="form-control" value="<?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? ($whsman ?: 'N/A') : $cnc_manager ?>" readonly />
                                </div>
                                <div>
                                    <label for="cncm_contact" class="fw-bold mb-1">Contact Number</label>
                                    <br />
                                    <input type="tel" name="cncm_contact" id="cncm_contact" maxlength="11" required class="form-control" value="<?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? ($whsman_contact ?: 'N/A') : $cncm_contact ?>" readonly />
                                </div>
                            </div>
                        </div>
                        <!-- COMPANY AND PAYMENT CENTERS AND TELCO -->
                        <div class="d-block d-md-flex justify-content-between align-items-start py-4 px-md-5 gap-3 mx-auto">
                            <div class="d-block">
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
                            <div class="d-block mt-3 mt-md-0">
                                <div class="d-flex justify-content-between align-items-baseline gap-3">
                                    <h3 class="fw-bold">Nearest Bank:</h3>
                                    <?php echo ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? '<span>N/A</span>' : '') ||
                                        empty($bank) ? "<span>N/A</span>" : "" ?>
                                    <?php
                                    // if (!$branch_status == "Warehouse" || ($branch_status == "Transfer" && !in_array($branch, $warehouses))) {
                                    if ($distance != "") {
                                        echo '<p class="text-end">Distance (Km):</p>';
                                    }
                                    // }

                                    ?>
                                </div>
                                <div class="d-block">
                                    <?php

                                    $explodeDist = explode(",", $distance);
                                    $bank = explode(", ", $bank);
                                    $countBank = count($bank);
                                    for ($i = 0; $i < $countBank; $i++) {
                                        if (!$bank[$i] == '') {
                                            //     echo "<p class='fw-bold text-danger'>N/A</p>";
                                            // } else {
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
                                    ?>
                                </div>
                            </div>
                            <!-- TELECOM -->
                            <div class="d-block mt-4 mt-md-0">
                                <div class="d-block col">
                                    <div class="d-flex align-items-center gap-3">
                                        <h3 class="fw-bold">Telco:</h3>
                                        <?php echo ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? '<span>N/A</span>' : '') ||
                                            empty($telco) ? "<span>N/A</span>" : "" ?>
                                    </div>
                                    <div class="d-block">
                                        <?php

                                        if ($countTelco) {
                                            for ($m = 0; $m < $countTelco; $m++) {
                                                if ($telco[$m] == "") {
                                                    echo "<p class='fw-bold text-danger'>No nearest telecommunication services in the area.</p>";
                                                } else {
                                                    echo '<div class="d-flex gap-1 col">
                                                <input type="radio" checked class="form-check-input">
                                                <label class="form-check-label fw-semibold">' . $telco[$m] . '</label>
                                            </div>';
                                                }
                                            }
                                        }
                                        //  else {
                                        //     echo "<p class='fw-bold text-danger'>No nearest telecommunication services in the area.</p>";
                                        // }

                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- COMPETITORS, POPULATION, AND LIVELIHOOD -->
                        <div class="d-block d-md-flex justify-content-between align-items-start py-md-4 px-md-5 gap-3 mx-auto">
                            <div class="d-block">
                                <div class="d-block col">
                                    <div class="d-flex align-items-center gap-3">
                                        <h3 class="fw-bold">Competitors:</h3>
                                        <?php echo ($branch_status != "Warehouse" || ($branch_status != "Transfer") && empty($firms) ? '<span>N/A</span>' : '') ?>
                                    </div>
                                    <?php

                                    if (!$branch_status == "Warehouse" || ($branch_status == "Transfer" && !in_array($branch, $warehouses))) {
                                        if ($countFirms) {
                                            for ($n = 0; $n < $countFirms; $n++) {
                                                if ($firm[$n] == "") {
                                                    echo "<p class='fw-bold text-danger'>No existing competitors in the area.</p>";
                                                } else {
                                                    echo '<div class="d-flex gap-1 col">
                                                <input type="radio" checked class="form-check-input">
                                                <label class="form-check-label fw-semibold">' . $firm[$n] . '</label>
                                            </div>';
                                                }
                                            }
                                        }
                                        // else {
                                        //     echo "<p class='fw-bold text-danger'>No existing competitors in the area.</p>";
                                        // }
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="d-block mt-3 mt-md-0">
                                <div class="d-block col">
                                    <?php

                                    echo '<p>Lot area: <strong>' . $lot . '</strong> sqms.</p>';
                                    echo '<p>Frontage area: <strong>' . $frontage . '</strong> sqms.</p>';

                                    ?>
                                </div>
                            </div>
                            <div class="d-block mt-3 mt-md-0">
                                <div class="d-block col">
                                    <?php

                                    echo '<p>Number of Population: ' . ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? "<span>N/A</span>" : '<span class="fw-bold">' . $population . '</span>') . '</p>';
                                    echo '<p>Livelihood: ' . ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? "<span>N/A</span>" : '<span>' . $livelihood . '</span>') . '</p>';

                                    ?>
                                </div>
                            </div>
                        </div>
                        <!-- ADDRESS -->
                        <div class="d-block pb-2 pb-md-4 px-md-5 mx-auto mt-4 mt-md-0">
                            <div>
                                <h3 class="fw-bold">Address:</h3>
                            </div>
                            <div>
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
                        <?php if ($status != 'Rejected'): ?>
                            <?php
                            if (!empty($map) || !empty($front) || !empty($right) || !empty($rear) || !empty($left) || !empty($landmark)) :
                            ?>
                                <div class="d-block mx-auto d-md-flex flex-wrap gap-5 p-md-4">
                                    <?php
                                    $dir = "../users/" . $user_id . " - " . $rm . "/" . $user_id . " - " . $branch . "/";

                                    $mapView = $dir . 'map/' . $map;
                                    $frontView = $dir . 'front/' . $front;
                                    $rightView = $dir . 'right/' . $right;
                                    $rearView = $dir . 'rear/' . $rear;
                                    $leftView = $dir . 'left/' . $left;

                                    function notFound()
                                    {
                                        echo "../notfound.php";
                                    }
                                    ?>

                                    <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                                        <h5 class="fw-bold">Google Map View </h5>
                                        <a href="<?php echo $map ? str_replace(' ', '%20', $mapView) : notFound() ?>" target="_blank">
                                            <img src="<?php echo $mapView ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" /></a>
                                    </div>
                                    <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                                        <h5 class="fw-bold">Front View </h5>
                                        <a href="<?php echo $front ? str_replace(' ', '%20', $frontView) : notFound() ?>" target="_blank">
                                            <img src="<?php echo $frontView ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" /></a>
                                    </div>
                                    <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                                        <h5 class="fw-bold">Right View </h5>
                                        <a href="<?php echo $right ? str_replace(' ', '%20', $rightView) : notFound() ?>" target="_blank">
                                            <img src="<?php echo $rightView ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" /></a>
                                    </div>
                                    <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                                        <h5 class="fw-bold">Rear View </h5>
                                        <a href="<?php echo $rear ? str_replace(' ', '%20', $rearView) : notFound() ?>" target="_blank">
                                            <img src="<?php echo $rearView ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" /></a>
                                    </div>
                                    <div class="d-flex flex-column mx-auto mt-3 mt-md-auto">
                                        <h5 class="fw-bold">Left View </h5>
                                        <a href="<?php echo $left ? str_replace(' ', '%20', $leftView) : notFound() ?>" target="_blank">
                                            <img src="<?php echo $leftView ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" /></a>
                                    </div>


                                    <?php

                                    $start = 2;
                                    $arr = [];

                                    foreach ($dissect as $index => $item) {
                                        $arr[$start + $index] = $dissect;
                                        $landmark = $dir . '/landmark/' . $item;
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
                            <?php endif; ?>
                        <?php endif; ?>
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
            <?php include("layout/footer.php") ?>

    <?php
        }
    }
    ?>
    <!-- Bootstrap JavaScript -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- JQuery -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- Alerts -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>

</body>

</html>