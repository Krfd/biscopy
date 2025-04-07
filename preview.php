<?php

include("config.php");
include("servers/server.php");

$key = bin2hex(random_bytes(128));
$token = hash_hmac('sha256', 'For new form', $key);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Preview Proposal</title>
    <link rel="icon" href="./icons/logo.jpg" />

    <!-- User CSS -->
    <link rel="stylesheet" href="lib/css/user.css" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="lib/css/bootstrap.min.css" />

    <!-- BOOTSTRAP ICONS -->
    <link href="lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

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

    $id = isset($_GET['form-id']) ? htmlspecialchars($_GET['form-id']) : '';
    $user_id = isset($_GET['user-id']) ? htmlspecialchars($_GET['user-id']) : '';

    $form = $conn->prepare("SELECT * FROM form WHERE id = :id AND user_id = :user_id");
    $form->bindParam(":id", $id);
    $form->bindParam(":user_id", $user_id);
    $form->execute();

    $fetchQuery = $form->fetchAll(PDO::FETCH_OBJ);

    if ($fetchQuery) {
        foreach ($fetchQuery as $data) {

            $id = $data->id;
            $user_id = $data->user_id;
            $manager = $data->manager;
            $branch = $data->branch;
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

            $whsman = $whsman ? $whsman : '';
            $whsman_contact = $whsman_contact ? $whsman_contact : '';

            $warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
            $warehouseLists->execute();
            $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

            $company = $data->company;
            $prprty = $data->property;
            $population = $data->population;
            $firms = $data->firms;

            if (!empty($firms)) {
                $firm = explode(",", $firms);
            } else {
                $firm = [];
            }

            $countFirms = count($firm);

            if (!empty($company)) {
                $cmpny = explode(", ", $company);
            } else {
                $cmpny = [];
            }

            $counter = count($cmpny);

            $i = 0;

            $k = 0;

            $livelihood = $data->livelihood;
            $province = $data->province;

            $prov = $server->prepare("SELECT Code, Name FROM PHR1 WHERE Name = :Name");
            $prov->bindParam(":Name", $province);
            $prov->execute();

            $fetchPrv = $prov->fetchAll(PDO::FETCH_OBJ);

            if ($fetchPrv) {
                foreach ($fetchPrv as $prov) {
                    $prvncode = $prov->Code;
                    $prvnc = $prov->Name;
                }
            }

            $municipality = $data->municipality;

            $mncpl = $server->prepare("SELECT Code, Name FROM PHR2 WHERE Name = :Name");
            $mncpl->bindParam(":Name", $municipality);
            $mncpl->execute();

            $fetchMnc = $mncpl->fetchAll(PDO::FETCH_OBJ);

            if ($fetchMnc) {
                foreach ($fetchMnc as $mn) {
                    $mncplty_code = $mn->Code;
                    $mncplty = $mn->Name;
                }
            }

            $zip_code = $data->zip_code;
            $brgy = $data->brgy;

            $query_baranggay = $server->prepare("SELECT Code, Name FROM PHR3 WHERE Name = :Name");
            $query_baranggay->bindParam(":Name", $brgy);
            $query_baranggay->execute();

            $fetchBaranggay = $query_baranggay->fetchAll(PDO::FETCH_OBJ);

            if ($fetchBaranggay) {
                foreach ($fetchBaranggay as $brgy) {
                    $brgy_code = $brgy->Code;
                    $brngy = $brgy->Name;
                }
            }

            $street = $data->street;
            $building = $data->building;

            $bank = $data->bank;
            $distance = $data->distance;
            $telcom = $data->telcom;
            $remarks = $data->remarks;
            $lot = $data->lot;
            $frontage = $data->frontage;

            if (empty($remarks) || $remarks == '') {
                $wrap = "No remarks.";
            } else {
                $remarks = preg_replace('/([a-zA-Z0-9]{100,})/', '$1<br>', $remarks);
                $wrap = wordwrap($remarks, 200, "<br>\n", true);
            }

            $bnk = explode(", ", $bank);

            $countBank = count($bnk);

            if (!empty($telcom)) {
                $telco = explode(",", $telcom);
            } else {
                $telco = [];
            }

            $countTelco = count($telco);

            $map = $data->mapView;
            $front = $data->frontView;
            $right = $data->rightView;
            $rear = $data->rearView;
            $left = $data->leftView;
            $landmark = $data->landmark;
            $status = $data->status;

            $dissect = explode(", ", $landmark);

            $warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
            $warehouseLists->execute();
            $warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);
        }
    }
    ?>
    <div class="d-block mx-auto py-0 py-md-5">
        <div class="d-flex float-left clearfix">
            <a href=" home.php" class="clearfix float-start ms-3 ms-md-5 mt-3 mt-md-0">
                <button class="btn bg-light rounded-5 px-3 fw-bold shadow-sm" style="padding: 12px;" data-bs-toggle="popover" title="Return">
                    <i class="bi bi-arrow-left text-dark"></i>
                </button>
            </a>
        </div>
        <h1 class="fw-bold text-center">
            <?php echo $branch . " Proposal"  ?>
        </h1>

        <form action="config.php" class="d-block mx-auto container p-3 p-lg-5 " method="post" enctype="multipart/form-data">
            <div class="container p-4 border border-1 rounded shadow-sm" style="background-color: rgb(241 245 249);">
                <?php
                if ($status != 'Rejected') {
                    if (empty($map) || empty($front) || empty($right) || empty($rear) || empty($left) || empty($landmark)) {
                        echo '<div class="d-block text-center mt-3 mt-md-5"><h5 class="fw-bold">Note: <span class="text-danger">This branch has been transferred or is in the process of being transferred.</span></h5></div>';
                    }
                }
                ?>
                <div class="px-0 px-md-5 pt-3 pt-md-5 d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold">Branch Information</h2>
                    <h5 class="fw-semibold text-end clearfix float-end"><span class="d-none d-md-block"><?php echo date("F j, Y") ?></span><span class="d-block d-md-none fs-6"><?php echo date("m-j-y") ?></span></h5>
                </div>
                <!-- BRANCH AND REGION -->
                <div class="d-block d-md-flex justify-content-center align-items-start pt-4">
                    <input type="hidden" name="manager" value="<?php echo $userName ?>" required>
                    <input type="hidden" name="user_id" value="<?php echo $user_id ?>" required>
                    <input type="hidden" name="key" value="<?php echo $key ?>" required>
                    <input type="hidden" name="token" value="<?php echo $token ?>" required>
                    <div class="d-block col-12 col-md-5 mx-auto">
                        <div class="col">
                            <div>
                                <label for="branch" class="fw-bold">Branch </label>
                                <br />
                                <input type="text" name="branch" id="branch" required class="form-control mt-1" value="<?php echo $branch ? $branch : ''; ?>" readonly />
                            </div>
                        </div>
                        <div class="d-flex col my-3 gap-3 gap-md-5 align-items-end my-md-5 justify-content-between">
                            <div class="d-block col-12 col-md-4">
                                <input type="text" class="form-control" value="<?php echo $branch_status ? $branch_status : ''; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="d-block col-12 col-md-5 mx-auto">
                        <div>
                            <label for="area" class="fw-bold">Area/Region </label>
                            <br />
                            <input type="text" class="form-control mt-1" placeholder="Ex. NCR" value="<?php echo $area ? $area : '' ?>" readonly />
                        </div>
                        <div class="d-block d-lg-flex col my-3 gap-3 gap-md-5 align-items-end mt-4 justify-content-between">
                            <div class="d-block col-md-5">
                                <input type="text" class="form-control" name="" value="<?php echo $ownership ? $ownership : ''; ?>" readonly>
                            </div>
                            <div class="mt-3 mt-md-0">
                                <span class="fw-bold">Target Date </span>
                                <div class="input-group mt-1">
                                    <input type="text" class="form-control" value="<?php echo $mnth ? $mnth : '' ?>" readonly>
                                    <input type="text" class="form-control" value="<?php echo $yr ? $yr : '' ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- MANAGERS -->
                <div class="mt-4 mt-md-0 d-block d-md-flex justify-content-evenly align-items-end gap-5 pb-md-4 mx-auto">
                    <div class="d-block col-12 col-md-3">
                        <div class="mb-2">
                            <h3 class="fw-bold">Managers: </h3>
                            <label for="rm" class="fw-bold mb-1">Regional Manager </label>
                            <br />
                            <input type="text" required class="form-control" value="<?php echo $regional_manager ? $regional_manager : '' ?>" readonly />
                        </div>
                        <div>
                            <label for="rm_contact" class="fw-bold mb-1">Contact Number</label>
                            <br />
                            <input type="tel" maxlength="11" required class="form-control" value="<?php echo $rm_contact ? $rm_contact : '' ?>" readonly />
                        </div>
                    </div>
                    <!-- Branch manager -->
                    <div class="d-block col-12 col-md-3 mt-3 mt-md-0">
                        <div class="mb-2">
                            <label for="bm" class="fw-bold mb-1">Branch Manager </label>
                            <br />
                            <input type="text" required class="form-control" value="<?php echo $branch_manager ?>" readonly <?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? 'disabled placeholder="N/A"' : $branch_manager ?> />
                        </div>
                        <div>
                            <label for="bm_contact" class="fw-bold mb-1">Contact Number</label>
                            <br />
                            <input type="tel" maxlength="11" required class="form-control" value="<?php echo $bm_contact ?>" readonly <?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? 'disabled placeholder="N/A"' : $bm_contact ?> />
                        </div>
                    </div>
                    <!-- CNC Manager -->
                    <div class="d-block col-12 col-md-3 mt-3 mt-md-0">
                        <div class="mb-2">
                            <label for="cncm" class="fw-bold mb-1"><?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? 'Warehouseman' : 'CNC Manager' ?> </label><br>
                            <input type="text" value="<?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? ($whsman ?: 'N/A') : $cnc_manager ?>" class="form-control" readonly>
                        </div>
                        <div>
                            <label for="cncm" class="fw-bold mb-1">Contact Number</label><br>
                            <input type="text" value="<?php echo $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? ($whsman_contact ?: 'N/A') : $cncm_contact ?>" class="form-control" readonly>
                        </div>
                    </div>
                </div>
                <!-- COMPANY -->
                <div class="d-block d-md-flex justify-content-between align-items-start py-4 px-md-5 gap-3 mx-auto">
                    <div class="d-block col">
                        <div class="d-block">
                            <?php
                            if (empty($company) || $company == "") {
                            } else {
                                echo '<div>
                                    <h3 class="fw-bold">Company: </h3>
                                </div>
                                <div class="d-flex gap-1 col">
                                <input type="radio" checked class="form-check-input" readonly/> 
                                <label class="fw-semibold">' . $company . '</label> 
                            </div>';
                            }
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
                    <!-- PAYMENT CENTER -->
                    <div class="d-block mt-3 mt-md-0 col">
                        <div class="d-flex justify-content-between align-items-baseline gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <h3 class="fw-bold">Nearest Bank: </h3>
                                <?php

                                if (
                                    $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))
                                ) {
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
                                if ($branch_status != "Transfer" && !in_array($branch, $warehouses) || $branch_status == "Transfer" && !in_array($branch, $warehouses)) {
                                    if ($distance != "") {
                                        echo '<p class="text-end">Distance (Km):</p>';
                                    }
                                }
                            }
                            ?>
                        </div>
                        <div class="d-block col me-auto">
                            <div class="d-block">
                                <?php

                                $explodeDist = explode(",", $distance);

                                if ($branch_status != "Warehouse" || ($branch_status == "Transfer" && !in_array($branch, $warehouses))) {
                                    for ($n = 0; $n < $countBank; $n++) {
                                        if (!$bnk[$n] == '') {
                                            foreach ($bnk as $center) {
                                                $center;
                                            }
                                            $cen = explode(",", $center);
                                            foreach ($cen as $e) {
                                                echo '<div class="d-flex gap-1 col">
                                                <input type="radio" checked class="form-check-input">
                                                <label class="form-check-label fw-semibold">' . $e . '</label>
                                                <span class=" ps-3 ms-auto">' . $explodeDist[$n++] . ' Km/s.</span>
                                            </div>';
                                            }
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- TELECOM -->
                    <div class="d-block mt-4 mt-md-0 col-md-3">
                        <div class="d-block ms-md-5">
                            <div class="d-flex align-items-center gap-3">
                                <h3 class="fw-bold">Telco: </h3>
                                <?php
                                echo $branch_status == "Warehouse" && ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? '<span>No telco selected</span>' : '';
                                echo empty($telco) ? "<span>No telco selected</span>" : "" ?>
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
                <!-- COMPETITORS -->
                <div class="d-block d-md-flex justify-content-between align-items-baseline py-2 py-md-4 px-md-5 gap-3 mx-auto">
                    <div class="d-block col-md-5">
                        <div class="d-block col">
                            <div class="d-flex align-items-center gap-3">
                                <h3 class="fw-bold">Competitors: </h3>
                                <?php

                                if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))) {
                                    echo '<span>N/A</span>';
                                } else {
                                    if (empty($firms) || $countFirms == 0) {
                                        // echo "<span>No existing competitors</span>";
                                        echo "<span>No competitors indicated</span>";
                                    }
                                }
                                ?>
                            </div>
                            <?php

                            if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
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
                    <div class="d-block mt-3 mt-md-0 col-md-3">
                        <div class="d-block col">
                            <?php

                            echo '<p>Lot area: <strong>' . $lot . '</strong> sqms.</p>';
                            echo '<p>Frontage area: <strong>' . $frontage . '</strong> sqms.</p>';

                            ?>
                        </div>
                    </div>
                    <div class="d-block mt-3 mt-md-0 col-md-4 ps-md-5">
                        <div class="d-block ps-md-5">
                            <?php

                            echo '<p>Number of Population: ' . ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? "<span>N/A</span>" : '<span class="fw-bold">' . $population . '</span>') . '</p>';
                            echo '<p>Livelihood: ' . ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses)) ? "<span>N/A</span>" : '<span class="fw-bold">' . $livelihood . '</span>') . '</p>';

                            ?>
                        </div>
                    </div>
                </div>
                <!-- ADDRESS -->
                <div class="d-block pb-2 pb-md-4 px-md-5 mx-auto">
                    <div>
                        <h3 class="fw-bold">Address:</h3>
                    </div>
                    <div>
                        <div class="d-block d-md-flex justify-content-md-evenly gap-md-3 gap-lg-5">
                            <div class="col form-group mb-3 mb-md-1">
                                <label for="province" class="fw-bold form-label">Province </label>
                                <input type="text" class="form-control" value="<?php echo $province ? $province : '' ?>" readonly>
                            </div>
                            <div class="col form-group mb-3 mb-md-1">
                                <label for="municipality" class="fw-bold form-label">Municipality </label>
                                <input type="text" class="form-control" value="<?php echo $municipality ? $municipality : '' ?>" readonly>
                            </div>
                            <div class="col form-group mb-3 mb-md-1">
                                <label for="zip" class="fw-bold form-label">Zip Code </label>
                                <input type="tel" class="form-control" maxlength="4" required placeholder="0000" value="<?php echo $zip_code ?>" readonly />
                            </div>
                        </div>
                        <div class="d-block d-md-flex justify-content-evenly gap-md-3 gap-lg-5 mt-0 mt-md-3">
                            <div class="col form-group mb-3 mb-md-1">
                                <label for="brgy" class="fw-bold form-label">Barangay </label>
                                <input type="text" class="form-control" value="<?php echo $brngy ? $brngy : '' ?>" readonly>
                            </div>
                            <div class="col form-group mb-3 mb-md-1">
                                <label for="st" class="fw-bold form-label">Street </label>
                                <input type="text" class="form-control" required value="<?php echo $street ? $street : '' ?>" readonly />
                            </div>
                            <div class="col form-group">
                                <label for="bldg" class="fw-bold form-label">Building Name </label>
                                <input type="text" class="form-control" required value="<?php echo $building ? $building : '' ?>" readonly />
                            </div>
                        </div>
                    </div>
                </div>
                <!-- IMAGES -->
                <?php if ($status != 'Rejected'): ?>
                    <?php
                    if (!empty($map) || !empty($front) || !empty($right) || !empty($rear) || !empty($left) || !empty($landmark)) :
                    ?>
                        <div class="d-block py-2 py-md-4 mx-auto d-md-flex flex-wrap gap-4 px-md-5">
                            <?php
                            $dir = "users/" . $user_id . " - " . $manager . "/" . $user_id . " - " . $branch . "/";

                            $mapView = $dir . 'map/' . $map;
                            $frontView = $dir . 'front/' . $front;
                            $rightView = $dir . 'right/' . $right;
                            $rearView = $dir . 'rear/' . $rear;
                            $leftView = $dir . 'left/' . $left;

                            function notFound()
                            {
                                echo "notfound.php";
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
                                        <img src="<?php echo $landmark ?>" class="rounded shadow-sm" style="width: 200px; min-width: 200px; min-height: 200px; max-height: 200px; height: auto" /></a>
                                </div>
                            <?php
                            }

                            ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="d-block py-md-4 mx-auto d-md-flex flex-wrap gap-4 px-md-5">
                    <?php

                    echo '<div class="mt-3">
                    <h3 class="fw-bold">Remarks: </h3>
                    <p class="fw-semibold wrap">' . $wrap . '</p>
                    </div>';

                    ?>
                </div>
            </div>
        </form>
    </div>
    <?php include("layout/footer.php") ?>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="script/checkInternetConnection.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="script/autoLogout.js"></script>
    <script>
        // RESTRICT INSPECT ELEMENT
        document.addEventListener("contextmenu", function(e) {
            e.preventDefault();
        });

        document.onkeydown = function(e) {
            if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && e.keyCode == 73)) { // F12 or Ctrl+Shift+I
                return false;
            }
        };
    </script>
</body>

</html>