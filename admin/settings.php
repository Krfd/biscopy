<?php

include("config.php");
$key = bin2hex(random_bytes(128));
$token = hash_hmac('sha256', 'For new user', $key);

$updateAdminPassKey = bin2hex(random_bytes(128));
$updateAdminPassToken = hash_hmac('sha256', 'For update admin password', $updateAdminPassKey);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Settings</title>
    <link rel="icon" href="icons/logo.jpg" />
    <link rel="stylesheet" href="css/sidebar_style.css" />
    <link rel="stylesheet" href="css/shadow.css" />
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../lib/datatables/dataTables.css" />
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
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

<body>
    <!-- COMPANIES -->
    <div
        class="modal p-4 py-md-5 fade"
        tabindex="-1"
        role="dialog"
        id="companies">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-0 fw-semibold">Removed Companies</h5>
                    <hr>
                    <ul class="list-group list-group-flush mt-2 gap-2">
                        <?php

                        $companies = $conn->query("SELECT company_id, companyName FROM company WHERE removed = 1 ORDER BY company_id DESC");
                        $companies->execute();

                        $removedCompanies = $companies->fetchAll(PDO::FETCH_OBJ);

                        if (count($removedCompanies) > 0) {
                            foreach ($removedCompanies as $company) {
                                $id = $company->company_id;
                                $company = $company->companyName;
                                echo '<li class="list-group-item list-group-item-danger">' . $company . '
                                <i class="bi bi-recycle text-white rounded-1 bg-success float-end restore-company px-1" data-id=' . $id . ' data-bs-toggle="tooltip" title="Restore Company" style="cursor: pointer"></i></li>';
                            }
                        } else {
                            echo '<li class="list-group-item list-group-item-secondary">Empty.</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- PAYMENT CENTER -->
    <div
        class="modal p-4 py-md-5 fade"
        tabindex="-1"
        role="dialog"
        id="payment">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-0 fw-semibold">Removed Payment Center</h5>
                    <hr>
                    <ul class="list-group list-group-flush mt-2 gap-2">
                        <?php

                        $banks = $conn->query("SELECT id, bankName FROM bank WHERE removed = 1 ORDER BY id DESC");
                        $banks->execute();

                        $removedBanks = $banks->fetchAll(PDO::FETCH_OBJ);

                        if (count($removedBanks) > 0) {
                            foreach ($removedBanks as $bank) {
                                $id = $bank->id;
                                $bank = $bank->bankName;
                                echo '<li class="list-group-item list-group-item-danger">' . $bank . '<i class="bi bi-recycle text-white float-end bg-success restore-bank rounded-1 px-1" data-id=' . $id . ' data-bs-toggle="tooltip" title="Restore Bank" style="cursor: pointer"></i></li>';
                            }
                        } else {
                            echo '<li class="list-group-item list-group-item-secondary">Empty.</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- TELCO -->
    <div
        class="modal p-4 py-md-5 fade"
        tabindex="-1"
        role="dialog"
        id="telco">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-0 fw-semibold">Removed Telco</h5>
                    <hr>

                    <ul class="list-group list-group-flush mt-2 gap-2">
                        <?php

                        $telcoLists = $conn->query("SELECT id, telco FROM telco WHERE removed = 1 ORDER BY id DESC");
                        $telcoLists->execute();

                        $removedtelcoLists = $telcoLists->fetchAll(PDO::FETCH_OBJ);

                        if (count($removedtelcoLists) > 0) {
                            foreach ($removedtelcoLists as $telcoItems) {
                                $id = $telcoItems->id;
                                $telcoItems = $telcoItems->telco;
                                echo '<li class="list-group-item list-group-item-danger">' . $telcoItems . '<i class="bi bi-recycle text-white float-end bg-success restore-telco rounded-1 px-1" data-id=' . $id . ' data-bs-toggle="tooltip" title="Restore Telco" style="cursor: pointer"></i></li>';
                            }
                        } else {
                            echo '<li class="list-group-item list-group-item-secondary">Empty.</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- TARGET MONTH -->
    <div
        class="modal p-4 py-md-5 fade"
        tabindex="-1"
        role="dialog"
        id="targetMonth">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-0 fw-semibold">Removed Target Date</h5>
                    <hr>

                    <ul class="list-group list-group-flush mt-2 gap-2">
                        <?php

                        $targetLists = $conn->query("SELECT id, target_month, region FROM target_date WHERE removed = 1 ORDER BY id DESC");
                        $targetLists->execute();

                        $removedtargetLists = $targetLists->fetchAll(PDO::FETCH_OBJ);

                        if (count($removedtargetLists) > 0) {
                            foreach ($removedtargetLists as $targetMonth) {
                                $id = $targetMonth->id;
                                $target_month = $targetMonth->target_month;
                                $target_region = $targetMonth->region;
                                echo '<li class="list-group-item list-group-item-danger"> ' . $target_region . ' - ' . $target_month . '<i class="bi bi-recycle text-white float-end bg-success restore-target rounded-1 px-1" data-id=' . $id . ' data-bs-toggle="tooltip" title="Restore" style="cursor: pointer"></i></li>';
                            }
                        } else {
                            echo '<li class="list-group-item list-group-item-secondary">Empty.</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- LOT AND FRONTAGE AREA BASED ON REGION -->
    <div
        class="modal p-4 py-md-5 fade"
        tabindex="-1"
        role="dialog"
        id="targetArea">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-0 fw-semibold">Designated Lot and Frontage Area</h5>
                    <hr>
                    <ul class="list-group list-group-flush mt-2 gap-2">
                        <?php

                        $areaLists = $conn->prepare("SELECT id, lot, frontage, region FROM area WHERE removed = 1 ORDER BY id DESC");
                        $areaLists->execute();

                        $removedAreaLists = $areaLists->fetchAll(PDO::FETCH_OBJ);

                        if (count($removedAreaLists) > 0) {
                            foreach ($removedAreaLists as $targetArea) {
                                $id = $targetArea->id;
                                $target_lot = $targetArea->lot;
                                $target_frontage = $targetArea->frontage;
                                $target_region = $targetArea->region;
                                echo '<li class="list-group-item list-group-item-danger"> ' . $target_region . ' - Lot: ' . $target_lot . ' sqm., Frontage - ' . $target_frontage . ' sqm.<i class="bi bi-recycle text-white float-end bg-success restore-area rounded-1 px-1" data-id=' . $id . ' data-bs-toggle="tooltip" title="Restore" style="cursor: pointer"></i></li>';
                            }
                        } else {
                            echo '<li class="list-group-item list-group-item-secondary">Empty.</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- COMPETITORS -->
    <div
        class="modal p-4 py-md-5 fade"
        tabindex="-1"
        role="dialog"
        id="competitor">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-0 fw-semibold">Removed Competitors</h5>
                    <hr>

                    <ul class="list-group list-group-flush mt-2 gap-2">
                        <?php

                        $compeLists = $conn->query("SELECT id, competitor FROM competitors WHERE removed = 1 ORDER BY id DESC");
                        $compeLists->execute();

                        $removedCompeLists = $compeLists->fetchAll(PDO::FETCH_OBJ);

                        if (count($removedCompeLists) > 0) {
                            foreach ($removedCompeLists as $comItems) {
                                $id = $comItems->id;
                                $comItems = $comItems->competitor;
                                echo '<li class="list-group-item list-group-item-danger">' . $comItems . '<i class="bi bi-recycle text-white float-end bg-success restore-competitor rounded-1 px-1" data-id=' . $id . ' data-bs-toggle="tooltip" title="Restore Competitor" style="cursor: pointer"></i></li>';
                            }
                        } else {
                            echo '<li class="list-group-item list-group-item-secondary">Empty.</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- LIVELIHOOD -->
    <div
        class="modal p-4 py-md-5 fade"
        tabindex="-1"
        role="dialog"
        id="livelihood">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-0 fw-semibold">Removed Livelihood</h5>
                    <hr>
                    <ul class="list-group list-group-flush mt-2 gap-2">
                        <?php

                        $LivelihoodLists = $conn->query("SELECT id, livelihood FROM livelihood WHERE removed = 1 ORDER BY id DESC");
                        $LivelihoodLists->execute();

                        $removedLivelihoodLists = $LivelihoodLists->fetchAll(PDO::FETCH_OBJ);

                        if (count($removedLivelihoodLists) > 0) {
                            foreach ($removedLivelihoodLists as $livelihoodItems) {
                                $livelihood_id = $livelihoodItems->id;
                                $livelihood_ = $livelihoodItems->livelihood;
                                echo '<li class="list-group-item list-group-item-danger">' . $livelihood_ . '
                                <i class="bi bi-recycle text-white float-end bg-success restore-livelihood rounded-1 px-1" data-id=' . $livelihood_id . ' data-bs-toggle="tooltip" title="Restore Livelihood" style="cursor: pointer"></i></li>';
                            }
                        } else {
                            echo '<li class="list-group-item list-group-item-secondary">Empty.</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php

    // RENAME COMPANY
    $updateCompany = $conn->prepare("SELECT company_id, companyName FROM company WHERE removed = 0");
    $updateCompany->execute();
    $fetchCompanies = $updateCompany->fetchAll(PDO::FETCH_OBJ);
    if ($fetchCompanies) {
        foreach ($fetchCompanies as $companyEdit) {
            $currentCompanyId = $companyEdit->company_id;
            $currentCompany = $companyEdit->companyName;

            echo '<div class="modal fade p-4 py-md-5" id="rename_' . $currentCompanyId . '">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <form id="renameCompany_' . $currentCompanyId . '" method="post">
                            <div class="modal-body p-4 text-center col-md-8 mx-auto">
                                <h5 class="fw-semibold mb-3">Rename Company</h5>
                                <input type="hidden" name="companyId" value="' . $currentCompanyId . '">
                                <input type="text" class="form-control" name="company" value="' . $currentCompany . '">
                            </div>
                            <div class="modal-footer flex-nowrap p-0">
                                <button type="submit" name="renameCompany" id="renameCompanyBtn_' . $currentCompanyId . '" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold">Save</button>
                                <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                                data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>';
        }
    }

    // RENAME BANK
    $updateBank = $conn->prepare("SELECT id, bankName FROM bank WHERE removed = 0");
    $updateBank->execute();
    $fetchBank = $updateBank->fetchAll(PDO::FETCH_OBJ);
    if ($fetchBank) {
        foreach ($fetchBank as $bankEdit) {
            $currentBankId = $bankEdit->id;
            $currentBank = $bankEdit->bankName;

            echo '<div class="modal fade p-4 py-md-5" id="bank_' . $currentBankId . '">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <form id="renameBank_' . $currentBankId . '" method="post">
                            <div class="modal-body p-4 text-center col-md-8 mx-auto">
                                <h5 class="fw-semibold mb-3">Rename Bank</h5>
                                <input type="hidden" name="bankId" value="' . $currentBankId . '">
                                <input type="text" class="form-control" name="bank" value="' . $currentBank . '">
                            </div>
                            <div class="modal-footer flex-nowrap p-0">
                                <button type="submit" id="renameBankBtn_' . $currentBankId . '" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold">Save</button>
                                <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                                data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>';
        }
    }

    // RENAME TELCO
    $updateTelco = $conn->prepare("SELECT id, telco FROM telco WHERE removed = 0");
    $updateTelco->execute();
    $fetchTelco = $updateTelco->fetchAll(PDO::FETCH_OBJ);
    if ($fetchTelco) {
        foreach ($fetchTelco as $telcoEdit) {
            $currentTelcoId = $telcoEdit->id;
            $currentTelco = $telcoEdit->telco;

            echo '<div class="modal fade p-4 py-md-5" id="telco_' . $currentTelcoId . '">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <form id="renameTelco_' . $currentTelcoId . '" method="post">
                            <div class="modal-body p-4 text-center col-md-8 mx-auto">
                                <h5 class="fw-semibold mb-3">Rename Telco</h5>
                                <input type="hidden" name="telcoId" value="' . $currentTelcoId . '">
                                <input type="text" class="form-control" name="telco" value="' . $currentTelco . '">
                            </div>
                            <div class="modal-footer flex-nowrap p-0">
                                <button type="submit" id="renameTelcoBtn_' . $currentTelcoId . '" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold">Save</button>
                                <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                                data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>';
        }
    }

    // RENAME REGION
    $updateRegion = $conn->prepare("SELECT id, region FROM regionlist WHERE removed = 0 ORDER BY region");
    $updateRegion->execute();

    $fetchRegionList = $updateRegion->fetchAll(PDO::FETCH_OBJ);

    if ($fetchRegionList) {
        foreach ($fetchRegionList as $rgn) {
            $region_id = $rgn->id;
            $region_ = $rgn->region;

            echo '<div class="modal fade p-4 py-md-5" id="region_' . $region_id . '">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <form id="updateRegion_' . $region_id . '" method="post">
                            <div class="modal-body p-4 text-center col-md-8 mx-auto">
                                <h5 class="fw-semibold mb-3">Rename Region</h5>
                                <input type="hidden" name="region_id" value="' . $region_id . '">
                                <input type="hidden" name="old_region" value="' . $region_ . '">
                                <input type="text" class="form-control text-uppercase" name="new_region" value="' . $region_ . '" maxlength="50" oninput="this.value = this.value.toUpperCase().replace(/[^A-Za-z& ]/g, \'\')">
                            </div>
                            <div class="modal-footer flex-nowrap p-0">
                                <button type="submit" id="renameBtn_' . $region_id . '" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold">Save</button>
                                <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                                data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>';
        }
    }

    // RENAME DEPARTMENT
    $updateDept = $conn->prepare("SELECT id, departments FROM dept WHERE removed = 0 ORDER BY departments");
    $updateDept->execute();

    $fetchDeptLists = $updateDept->fetchAll(PDO::FETCH_OBJ);

    if ($fetchDeptLists) {
        foreach ($fetchDeptLists as $dpt) {
            $dpt_id = $dpt->id;
            $dept_ = $dpt->departments;

            echo '<div class="modal fade p-4 py-md-5" id="dept_' . $dpt_id . '">
                 <div class="modal-dialog modal-dialog-centered" role="document">
                     <div class="modal-content rounded-3 shadow">
                         <form id="updateDept_' . $dpt_id . '" method="post">
                             <div class="modal-body p-4 text-center col-md-8 mx-auto">
                                 <h5 class="fw-semibold mb-3">Rename Department</h5>
                                 <input type="hidden" name="dept_id" value="' . $dpt_id . '">
                                 <input type="hidden" name="old_dept" value="' . $dept_ . '">
                                 <input type="text" class="form-control text-uppercase" name="new_dept" value="' . $dept_ . '" maxlength="50" oninput="this.value = this.value.toUpperCase().replace(/[^A-Za-z& ]/g, \'\')">
                             </div>
                             <div class="modal-footer flex-wrap p-0">
                                 <button type="submit" id="renameDept_' . $dpt_id . '" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold">Save</button>
                                 <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0" data-bs-dismiss="modal">Cancel</button>
                             </div>
                         </form>
                     </div>
                 </div>
             </div>';
        }
    }

    // RENAME LIVELIHOOD
    $updateLivelihood = $conn->prepare("SELECT id, livelihood FROM livelihood WHERE removed = 0");
    $updateLivelihood->execute();
    $fetchLivelihood = $updateLivelihood->fetchAll(PDO::FETCH_OBJ);
    if ($fetchLivelihood) {
        foreach ($fetchLivelihood as $livelihoodEdit) {
            $currentLivelihoodId = $livelihoodEdit->id;
            $currentLivelihood = $livelihoodEdit->livelihood;

            echo '<div class="modal fade p-4 py-md-5" id="livelihood_' . $currentLivelihoodId . '">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <form id="renameLivelihood_' . $currentLivelihoodId . '" method="post">
                            <div class="modal-body p-4 text-center col-md-8 mx-auto">
                                <h5 class="fw-semibold mb-3">Rename Telco</h5>
                                <input type="hidden" name="livelihoodId" value="' . $currentLivelihoodId . '">
                                <input type="text" class="form-control" name="livelihood" value="' . $currentLivelihood . '">
                            </div>
                            <div class="modal-footer flex-nowrap p-0">
                                <button type="submit" id="renameLivelihoodBtn_' . $currentLivelihoodId . '" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold">Save</button>
                                <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                                data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>';
        }
    }

    // RENAME COMPETITOR
    $updateCompetitor = $conn->prepare("SELECT id, competitor FROM competitors WHERE removed = 0");
    $updateCompetitor->execute();
    $fetchCompetitor = $updateCompetitor->fetchAll(PDO::FETCH_OBJ);
    if ($fetchCompetitor) {
        foreach ($fetchCompetitor as $competitorEdit) {
            $currentCompetitorId = $competitorEdit->id;
            $currentCompetitor = $competitorEdit->competitor;

            echo '<div class="modal fade p-4 py-md-5" id="competitor_' . $currentCompetitorId . '">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <form id="renameCompetitor_' . $currentCompetitorId . '" method="post">
                            <div class="modal-body p-4 text-center col-md-8 mx-auto">
                                <h5 class="fw-semibold mb-3">Rename Competitor</h5>
                                <input type="hidden" name="competitorId" value="' . $currentCompetitorId . '">
                                <input type="text" class="form-control" name="competitor" value="' . $currentCompetitor . '">
                            </div>
                            <div class="modal-footer flex-nowrap p-0">
                                <button type="submit" id="renameCompetitorBtn_' . $currentCompetitorId . '" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold">Save</button>
                                <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                                data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>';
        }
    }

    ?>
    <nav class="sidebar close">
        <header>
            <div class="image-text toggle" style="cursor: pointer">
                <span class="image">
                    <i class="ms-4 bi bi-speedometer fs-3 text-primary-emphasis"></i>
                </span>
                <div class="text logo-text ms-4 text-primary-emphasis">
                    <span class="name">RM DASHBOARD</span>
                    <span class="profession" style="font-size: <?php echo strlen($username) > 18 ? '13px' : '16px'; ?>"><?php echo $username ?></span>
                </div>
            </div>
        </header>
        <div class="menu-bar">
            <div class="menu">
                <hr>
                <ul class="menu-links">
                    <li class="nav-link rounded-3">
                        <a href="userProposals.php">
                            <i class="ms-3 bi bi-folder-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Proposals</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="analytics.php">
                            <i class="ms-3 bi bi-bar-chart-line-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Analytics</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3" style="cursor: pointer">
                        <a href="users.php">
                            <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Users</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="settings.php">
                            <i class="ms-3 bi bi-gear-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Settings</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#profile">
                            <i class="ms-3 bi bi-person-fill-gear fs-3 text-primary-emphasis"></i>
                            <span class="text ms-2 text-primary">Account</span>
                        </a>
                    </li>
                    <!-- <li class="nav-link rounded-3">
                        <a href="departments.php" type="button">
                            <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Departments</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="overall_tasks.php" type="button">
                            <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Overall Tasks</span>
                        </a>
                    </li> -->
                    <hr>
                </ul>
            </div>
            <div class="bottom-content gap-5 d-flex flex-column gap-5 gap-md-3">
                <li class="nav-link rounded-3">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#logout">
                        <i class="ms-3 bi bi-door-closed-fill fs-3 text-primary-emphasis"></i>
                        <span class="text text-primary ms-2">Logout</span>
                    </a>
                </li>
                <li>
                    <div class="text-start ms-2 text-primary-emphasis py-3 mt-3">
                        <small id="date"></small>
                        <br>
                        <small id="time"></small>
                    </div>
                </li>
                <?php include("../version.php") ?>
            </div>
        </div>
    </nav>
    <!-- LOGOUT -->
    <div
        class="modal p-4 py-md-5 fade"
        tabindex="-1"
        role="dialog"
        id="logout">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4 text-center">
                    <h5 class="mb-0 fw-semibold">Log out your account?</h5>
                </div>
                <div class="modal-footer flex-nowrap p-0">
                    <button
                        type="button"
                        class="btn btn-lg btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end">
                        <a href="config.php?logout=true" class="text-decoration-none"><strong>Logout</strong></a>
                    </button>
                    <button
                        type="button"
                        class="btn btn-lg btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- PROFILE -->
    <div
        class="modal p-4 py-md -5 fade"
        tabindex="-1"
        role="dialog"
        id="profile">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content rounded-3 shadow-lg">
                <div class="modal-body p-4">
                    <div class="d-flex justify-content-between">
                        <h5 class="mb-2 fw-semibold"><?php echo $username ?></h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <h6 class="fw-semibold">ID: <?php echo $user_id ?></h6>
                    <h6 class="fw-semibold mb-2">REGION: <?php echo $userRegion ?></h6>
                    <h6 class="fw-semibold">ROLE: <span class="badge bg-success">Administrator</span></h6>
                </div>
                <div class="modal-footer flex-nowrap p-0">
                    <button
                        type="button"
                        class="btn btn-lg btn-link fs-6 text-decoration-none py-3 m-0 rounded-0 d-block mx-auto">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#updateAdminPass" class="text-decoration-none"><strong>Update Password</strong></a>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- UPDATE ACCOUNT -->
    <div
        class="modal p-4 py-md-5 fade" data-bs-keyboard="false" id="updateAdminPass"
        tabindex="-1"
        role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4">
                    <h5 class="mb-0 text-center fw-bold mb-3 text-secondary-emphasis">Update Password</h5>
                    <hr>
                    <form id="updateAdminPassword" method="post" class="mt-3">
                        <input type="hidden" name="newAdminPassKey" value="<?php echo $updateAdminPassKey ?>" required>
                        <input type="hidden" name="newAdminPassToken" value="<?php echo $updateAdminPassToken ?>" required>
                        <input type="hidden" name="admin_id" value="<?php echo $user_id ?>" required>
                        <div class="form-floating">
                            <input type="password" name="oldAdminPassword" id="oldAdminPassword" class="form-control admin-update" placeholder="Old Password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." required autocomplete="off">
                            <label for="oldAdminPassword" class="form-label">Old Password</label>
                        </div>
                        <div class="form-floating my-3">
                            <input type="password" name="newAdminPassword" id="newAdminPassword" class="form-control admin-update" placeholder="New Password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." required autocomplete="off">
                            <label for="newAdminPassword" class="form-label">New Password</label>
                        </div>
                        <div class="form-floating">
                            <input type="password" name="confirmAdminPassword" id="confirmAdminPassword" class="form-control admin-update" placeholder="Confirm New Password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." required autocomplete="off">
                            <label for="confirmAdminPassword" class="form-label">Confirm New Password</label>
                        </div>
                        <div class="mt-3">
                            <input type="checkbox" class="form-check-input" id="showAdminPassword"> <label for="showAdminPassword"> Show Password</label>
                        </div>
                        <div class="flex-nowrap p-0">
                            <button
                                type="submit"
                                class="btn d-block mx-auto btn-link fs-6 text-decoration-none m-0 mt-3 rounded-0" id="saveNewPassBtn">
                                <strong>Change Password</strong>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <section class="home slate">
        <main class="container-fluid p-0 p-md-3 p-lg-4 pt-3 slate">
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px; cursor: pointer">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-end border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
                <div>
                    <h1 class="fw-bold text-primary-emphasis">Settings</h1>
                </div>
            </div>
            <div class="container-fluid px-4 px-md-0">
                <ul class="nav nav-underline" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation"><a href="#form" id="form-tab" class="nav-link active" data-bs-toggle="tab" role="tab" aria-controls="form" aria-selected="true">Form</a></li>
                    <li class="nav-item" role="presentation"><a href="#regions" id="regions-tab" class="nav-link" data-bs-toggle="tab" role="tab" aria-controls="regions" aria-selected="false">Regions</a></li>
                    <!-- <li class="nav-item" role="presentation"><a href="#dept" id="dept-tab" class="nav-link" data-bs-toggle="tab" role="tab" aria-controls="dept" aria-selected="false">Departments</a></li> -->
                    <li class="nav-item" role="presentation"><a href="#general" id="general-tab" class="nav-link" data-bs-toggle="tab" role="tab" aria-controls="general" aria-selected="false">General</a></li>
                </ul>
                <hr>
                <div class="container-fluid tab-content overflow-y-scroll overall-progress" style="max-height: 100vh;" id="myTabContent">
                    <div class="tab-pane active show fade col-md-7 active" id="form" role="tabpanel">
                        <!-- COMPANY -->
                        <div id="companyContainer">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis-emphasis">Companies</h3>
                                <!-- <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#companies">Trash</button> -->
                            </div>
                            <!-- <form id="addCompany" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="company" class="form-control" id="inputCompany" placeholder="Enter company" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required>
                                    </div>
                                    <button type="submit" name="addCompany" id="companyBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto"><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form> -->
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto overall-progress" style="height: 250px">
                                <?php

                                $companies = $conn->query("SELECT company_id, companyName FROM company WHERE removed = 0 ORDER BY companyName");
                                $companies->execute();

                                $fetchCompanies = $companies->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchCompanies) > 0) {
                                    foreach ($fetchCompanies as $company) {
                                        $id = $company->company_id;
                                        $company = $company->companyName;

                                        // ORIGINAL
                                        // echo '<li class="list-group-item list-group-item-primary"> ' . $company . '
                                        //     <div class="d-flex float-end gap-2">
                                        //         <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#rename_' . $id . '"></i></button>
                                        //         <button class="btn btn-sm btn-danger"><i class="bi bi-trash3 float-end remove-company" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove Company" style="cursor:pointer"></i></button>
                                        //     </div>
                                        // </li>';

                                        echo '<li class="list-group-item list-group-item-primary"> ' . $company . '</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No company</li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <hr>
                        <!-- PAYMENT CENTER -->
                        <div class="mt-5 mt-md-0" id="bankContainer">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Banks</h3>
                                <!-- <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#payment">Trash</button> -->
                            </div>
                            <!-- <form id="addBank" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="bank" class="form-control" id="inputBank" placeholder="Enter Bank" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required>
                                    </div>
                                    <button type="submit" id="addBankBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" id="bankBtn">
                                        <i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form> -->
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto overall-progress" style="height: 250px">
                                <?php

                                $banks = $conn->query("SELECT id, bankName FROM bank WHERE removed = 0 ORDER BY bankName");
                                $banks->execute();

                                $fetchBanks = $banks->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchBanks) > 0) {
                                    foreach ($fetchBanks as $bank) {
                                        $id = $bank->id;
                                        $bank = $bank->bankName;

                                        // ORIGINAL
                                        // echo '<li class="list-group-item list-group-item-primary">' . $bank . '
                                        //     <div class="d-flex float-end gap-2">
                                        //         <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#bank_' . $id . '"></i></button>
                                        //         <button class="btn btn-sm btn-danger"><i class="bi bi-trash3 remove-bank" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove Bank" style="cursor: pointer"></i></button>
                                        //     </div>
                                        // </li>';

                                        echo '<li class="list-group-item list-group-item-primary">' . $bank . '</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No company</li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <hr>
                        <!-- TELCO -->
                        <div class="mt-5 mt-md-0" id="telcoContainer">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Telco</h3>
                                <!-- <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#telco">Trash</button> -->
                            </div>
                            <!-- <form id="addTelco" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="telco" class="form-control" id="inputTelco" placeholder="Enter Telco" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required>
                                    </div>
                                    <button type="submit" id="addTelcoBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" id="telcoBtn"><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form> -->
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto overall-progress" style="height: 250px">
                                <?php

                                $telcos = $conn->query("SELECT id, telco FROM telco WHERE removed = 0 ORDER BY telco");
                                $telcos->execute();

                                $fetchtelcos = $telcos->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchtelcos) > 0) {
                                    foreach ($fetchtelcos as $telco) {
                                        $id = $telco->id;
                                        $telco = $telco->telco;

                                        // ORIGINAl
                                        // echo '<li class="list-group-item list-group-item-primary">' . $telco . '
                                        //     <div class="d-flex float-end gap-2">
                                        //         <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#telco_' . $id . '"></i></button>
                                        //         <button class="btn btn-sm btn-danger"><i class="bi bi-trash3 remove-telco" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove Telco" style="cursor: pointer"></i></buton>
                                        //     </div>
                                        // </li>';

                                        echo '<li class="list-group-item list-group-item-primary">' . $telco . '</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No company</li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <hr>
                        <!-- LIVELIHOOD -->
                        <div class="mt-5 mt-md-0" id="livelihoodContainer">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Livelihood</h3>
                                <!-- <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#livelihood">Trash</button> -->
                            </div>
                            <!-- <form id="addLivelihood" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <div class="input-group">
                                            <span class="input-group-text">Livelihood:</span>
                                            <input type="text" name="livelihood" class="form-control" id="inputLivelihood" placeholder="Enter Livelihood" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required>
                                        </div>
                                    </div>
                                    <button type="submit" id="addLivelihoodBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" id="livelihoodBtn"><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form> -->
                            <ul class="list-group list-group-flush mt-3 mt-md-2 gap-2 overflow-y-auto overall-progress" style="height: 250px">
                                <?php

                                try {

                                    $livelihood = $conn->prepare("SELECT id, livelihood FROM livelihood WHERE removed = 0 ORDER BY livelihood");
                                    $livelihood->execute();

                                    $fetchLivelihood = $livelihood->fetchAll(PDO::FETCH_OBJ);
                                    if ($fetchLivelihood) {
                                        foreach ($fetchLivelihood as $source) {
                                            $sourceId = $source->id;
                                            $sourceLivelihood = $source->livelihood;

                                            // ORIGINAL
                                            // echo '<li class="list-group-item list-group-item-primary">' . $sourceLivelihood . '
                                            //     <div class="float-end d-flex gap-2">
                                            //         <button type="button" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#livelihood_' . $sourceId . '"></i></button>
                                            //         <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash3 remove-livelihood" data-id=' . $sourceId . ' data-bs-toggle="tooltip" title="Remove Livelihood" style="cursor: pointer"></i></button>
                                            //     </div>
                                            // </li>';

                                            echo '<li class="list-group-item list-group-item-primary">' . $sourceLivelihood . '</li>';
                                        }
                                    }
                                } catch (PDOException $e) {
                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                }

                                ?>
                            </ul>
                        </div>
                        <hr>
                        <!-- TARGET MONTH -->
                        <div class="mt-5 mt-md-0" id="dateContainer">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Add Target Month</h3>
                                <!-- <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#targetMonth">Trash</button> -->
                            </div>
                            <!-- <form id="addDate" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="input-group">
                                        <select name="region" id="target_region" class="form-select col" style="width: 140px">
                                            <?php

                                            // $regionLists = $conn->prepare("SELECT region FROM regionlist ORDER BY region");
                                            // $regionLists->execute();

                                            // $fetchRegions = $regionLists->fetchAll(PDO::FETCH_OBJ);

                                            // if ($fetchRegions) {
                                            //     foreach ($fetchRegions as $reg) {
                                            //         $region = $reg->region;

                                            //         echo '<option value="' . $region . '">' . $region . '</option>';
                                            //     }
                                            // }
                                            ?>
                                        </select>
                                        <input type="number" class="form-select" name="month" id="month" value="2" min="2" max="50" oninput="validateInput(event)" required>
                                    </div>
                                    <button type="submit" name="addMonth" id="addDateBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto"><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form> -->
                            <!-- FOR DISPLAY ONLY -->
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto overall-progress" style="height: 250px">
                                <?php

                                $targetMonth = $conn->query("SELECT id, month_num, target_month, region FROM target_date WHERE removed = 0 ORDER BY region");
                                $targetMonth->execute();

                                $fetchtargetMonth = $targetMonth->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchtargetMonth) > 0) {
                                    foreach ($fetchtargetMonth as $month) {
                                        $id = $month->id;
                                        $month_num = $month->month_num;
                                        $month_target = $month->target_month;
                                        $region = $month->region;

                                        echo '<li class="list-group-item list-group-item-primary"> ' . $region . ' - ' . $month_num . ' ';
                                        if ($month_num > 1) {
                                            echo 'Months';
                                        } else {
                                            echo "Month";
                                        }
                                        // echo '<button class="btn btn-sm btn-danger float-end"><i class="bi bi-trash3 remove-target" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove Target Month" style="cursor: pointer"></i></button></li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No target month is set.</li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <hr>
                        <!-- COMPETITORS -->
                        <div class="mt-5 mt-md-0" id="competitorContainer">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Add Competitor</h3>
                                <!-- <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#competitor">Trash</button> -->
                            </div>
                            <!-- <form id="addCompetitor" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="competitor" class="form-control" id="inputCompetitor" placeholder="Enter Competitor" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required>
                                    </div>
                                    <button type="submit" id="addCompetitorBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" id="competitorBtn"><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form> -->
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto overall-progress" style="height: 250px">
                                <?php

                                $competitors = $conn->query("SELECT id, competitor FROM competitors WHERE removed = 0 ORDER BY competitor");
                                $competitors->execute();

                                $fetchCompetitors = $competitors->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchCompetitors) > 0) {
                                    foreach ($fetchCompetitors as $competitor) {
                                        $id = $competitor->id;
                                        $compe = $competitor->competitor;

                                        // ORIGINAL
                                        // echo '<li class="list-group-item list-group-item-primary">' . $compe . '
                                        //     <div class="d-flex float-end gap-2">
                                        //         <button type="button" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#competitor_' . $id . '"></i></button>
                                        //         <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash3 remove-competitor" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove Competitor" style="cursor: pointer"></i></buton>
                                        //     </div>
                                        // </li>';

                                        echo '<li class="list-group-item list-group-item-primary">' . $compe . '</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No competitor</li>';
                                }
                                ?>
                            </ul>

                        </div>
                        <hr>
                        <!-- LOT AND FRONTAGE AREA -->
                        <div class="pb-5" id="areaContainer">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Assign Lot &amp; Frontage Area</h3>
                                <!-- <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#targetArea">Trash</button> -->
                            </div>
                            <!-- <form id="addArea" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="input-group">
                                        <select name="region" id="region" class="form-select" style="width: 100px">
                                            <?php
                                            // $selectRegion = $conn->prepare("SELECT region FROM regionlist ORDER BY region");
                                            // $selectRegion->execute();
                                            // $fetchRegions = $selectRegion->fetchAll(PDO::FETCH_OBJ);
                                            // if (count($fetchRegions) > 0) {
                                            //     foreach ($fetchRegions as $item) {
                                            //         $region = $item->region;
                                            //         echo '<option value="' . $region . '">' . $region . '</option>';
                                            //     }
                                            // }
                                            ?>
                                        </select>
                                        <div class="form-control">
                                            <span>Lot</span>
                                        </div>
                                        <select name="lot" id="lot" class="form-select">
                                            <?php
                                            $lots = [
                                                '500',
                                                '600',
                                                '700',
                                                '800',
                                                '900',
                                                '1000',
                                                '1100',
                                                '1200',
                                                '1300',
                                                '1400',
                                                '1500',
                                                '1600',
                                                '1700',
                                                '1800',
                                                '1900',
                                                '2000',
                                                '2100',
                                                '2200',
                                                '2300',
                                                '2400',
                                                '2500',
                                                '2600',
                                                '2700',
                                                '2800',
                                                '2900',
                                                '3000',
                                            ];
                                            foreach ($lots as $lot) {
                                                echo '<option value="' . $lot . '">' . $lot . ' sqms.</option>';
                                            }
                                            ?>
                                        </select>
                                        <div class="form-control">
                                            <span>Frontage</span>
                                        </div>
                                        <select name="frontage" id="frontage" class="form-select">
                                            <?php
                                            $frontage = [
                                                '20',
                                                '30',
                                                '40',
                                                '50',
                                                '60',
                                                '70',
                                                '80',
                                                '90',
                                                '100'
                                            ];
                                            foreach ($frontage as $lot) {
                                                echo '<option value="' . $lot . '">' . $lot . ' sqms.</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <button type="submit" id="addAreaBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" id="bankBtn"><i class="bi bi-plus-lg"></i>Add</button>
                                </div>
                            </form> -->
                            <!-- FOR DISPLAY ONLY-->
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto overall-progress" style="height: 250px">
                                <?php

                                $areaLists = $conn->query("SELECT id, lot, frontage, region FROM area WHERE removed = 0 ORDER BY region");
                                $areaLists->execute();

                                $fetchAreaLists = $areaLists->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchAreaLists) > 0) {
                                    foreach ($fetchAreaLists as $bank) {
                                        $id = $bank->id;
                                        $lot = $bank->lot;
                                        $frontage = $bank->frontage;
                                        $region = $bank->region;

                                        // ORIGINAL
                                        // echo '<li class="list-group-item list-group-item-primary">' . $region . ': Lot - ' . $lot . ' sqm., Frontage - ' . $frontage . ' sqm.
                                        // <button class="btn btn-sm btn-danger float-end"><i class="bi bi-trash3 remove-area" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove" style="cursor: pointer"></i></button>
                                        // </li>';

                                        echo '<li class="list-group-item list-group-item-primary">' . $region . ': Lot - ' . $lot . ' sqm., Frontage - ' . $frontage . ' sqm.</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No company</li>';
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <!-- REGIONS -->
                    <div class="tab-pane fade col-md-6" id="regions" role="tabpanel" aria-labelledby="regions-tab">
                        <div class="min-vh-100" id="regionContainer">
                            <div class="mt-3 d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Regions</h3>
                            </div>
                            <!-- <form id="addRegion" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="region" class="form-control" id="inputRegion" placeholder="Enter region" maxlength="40" title="Only letters and white spaces are allowed." required oninput="handleRegion()">
                                    </div>
                                    <button type="submit" id="addRegionBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" disabled><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form> -->
                            <ul class="list-group list-group-flush mt-3 mt-md-2 gap-2 overflow-y-auto overall-progress" style="height: 250px">
                                <?php

                                $regions = $conn->query("SELECT id, region FROM regionlist ORDER BY region");
                                $regions->execute();

                                $fetchRegion = $regions->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchRegion) > 0) {
                                    foreach ($fetchRegion as $region) {
                                        $regionId = $region->id;
                                        $region_name = $region->region;

                                        // ORIGINAl
                                        // echo '<li class="list-group-item list-group-item-primary"> ' . $region_name . '<div class="float-end d-flex gap-2">
                                        // <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#region_' . $regionId . '"></i></button>
                                        // </div>
                                        // </li>';

                                        echo '<li class="list-group-item list-group-item-primary"> ' . $region_name . '</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No Region</li>';
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <!-- DEPARTMENTS -->
                    <div class="tab-pane fade col-md-6" id="dept" role="tabpanel" aria-labelledby="dept-tab">
                        <div class="min-vh-100" id="deptContainer">
                            <div class="mt-3 d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Departments</h3>
                            </div>
                            <!-- <form id="addDepartment" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="dept" class="form-control" id="inputDept" placeholder="Enter department" maxlength="40" title="Only letters and white spaces are allowed." required oninput="handleDept()">
                                    </div>
                                    <button type="submit" id="addDeptBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" disabled><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form> -->
                            <ul class="list-group list-group-flush mt-3 mt-md-2 gap-2 overflow-y-auto overall-progress" style="height: 250px">
                                <?php

                                $depts = $conn->query("SELECT id, departments FROM dept ORDER BY departments");
                                $depts->execute();

                                $fetchDept = $depts->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchDept) > 0) {
                                    foreach ($fetchDept as $dept) {
                                        $deptId = $dept->id;
                                        $dept_name = $dept->departments;

                                        // ORIGINAL
                                        // echo '<li class="list-group-item list-group-item-primary"> ' . $dept_name . '<div class="float-end d-flex gap-2">
                                        // <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#dept_' . $deptId . '"></i></button>
                                        // </div>
                                        // </li>';

                                        echo '<li class="list-group-item list-group-item-primary"> ' . $dept_name . '</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No Department</li>';
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <!-- GENERAL -->
                    <div class="tab-pane fade col-md-6" id="general" role="tabpanel" aria-labelledby="general-tab">
                        <div class="min-vh-100" id="logoutDurationContainer">
                            <div class="mt-3 d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Auto Logout Duration</h3>
                            </div>
                            <!-- <form id="addLogoutDuration" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <div class="input-group">
                                            <span class="input-group-text">Minutes: </span>
                                            <input type="number" name="duration" id="duration" class="form-control" step="1" min="1" required>
                                        </div>
                                    </div>
                                    <button type="submit" name="addDuration" id="durationBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto"><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form> -->
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </section>
    <!-- JQUERY -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- BOOTSTRAP -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- ALERTS -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <script src="js/sidebar.js"></script>
    <script src="js/time.js"></script>
    <!-- UPDATE ADMIN PASSWORD -->
    <script src="js/adminUpdatePassword.js"></script>
    <!-- AUTO LOGOUT AT MIDNIGHT -->
    <script src="js/autoLogout.js"></script>
    <!-- DATATABLES -->
    <script src="../lib/datatables/dataTables.js"></script>
    <!-- RENAME DATA -->
    <script src="js/renameSettings.js"></script>
    <!-- REMOVE SETTINGS -->
    <script src="js/remove_settings.js"></script>
    <!-- RESTORE SETTINGS -->
    <script src="js/restore_settings.js"></script>
    <!-- ADD DATA -->
    <script src="js/addSettings.js"></script>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="js/checkAdminInternetConnection.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="../script/customLogout.js"></script>

    <script>
        $(document).ready(function() {
            $("#myTable").DataTable();
        });

        $(document).ready(function() {
            $("#addLogoutDuration").submit(function(e) {
                e.preventDefault();

                var duration = $(this).serialize();

                const durationBtn = document.getElementById("durationBtn");
                durationBtn.disabled = true;

                $.ajax({
                    type: "POST",
                    url: "./function/setLogoutDuration.php",
                    data: duration,
                    success: function(res) {
                        switch (res) {
                            case "added":
                            case "updated":
                                Swal.fire({
                                    icon: "success",
                                    iconColor: "#28a745",
                                    title: "Success!",
                                    text: "Autologout duration has been added",
                                    confirmButtonColor: "#67CC65",
                                    confirmButtonText: "Continue",
                                    timer: 2000,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                    allowOutsideClick: false,
                                    willClose: () => {
                                        location.reload();
                                    },
                                    customClass: {
                                        popup: "small-alert",
                                        title: "small-title",
                                        content: "small-content",
                                    },
                                });
                                break;
                            default:
                                Swal.fire({
                                    icon: "error",
                                    title: res,
                                    confirmButtonText: "Try again",
                                    confirmButtonColor: "#d33",
                                    allowOutsideClick: false,
                                }).then(() => {
                                    location.reload();
                                });
                        }
                    },
                });
            });
        });

        function validateInput(event) {
            let input = event.target;
            let value = input.value;
            if (value.length === 1 && value === '0') {
                input.value = '';
                return;
            }
            input.value = value.replace(/[^0-9]/g, '');
            if (input.value[0] === '0' && input.value.length > 1) {
                input.value = input.value.slice(1);
            }
            if (parseInt(input.value) < 2) {
                input.value = '2';
            }
            if (input.value.length > 2) {
                input.value = input.value.slice(0, 2);
            }
        }

        const durationInput = document.getElementById("duration");
        if (durationInput) {
            durationInput.addEventListener("input", function() {
                let value = durationInput.value;
                if (value.length > 1 && value.startsWith("0")) {
                    value = value.replace(/^0+/, '');
                }
                if (value.length > 3) {
                    value = value.slice(0, 3);
                }
                if (parseInt(value) > 300) {
                    value = '300';
                }
                durationInput.value = value;
            });
        }

        function handleRegion() {
            const inputRegion = document.getElementById('inputRegion');
            processInput(inputRegion, 'addRegionBtn');
        }

        function handleDept() {
            const inputDept = document.getElementById('inputDept');
            processInput(inputDept, 'addDeptBtn');
        }

        function processInput(inputField, buttonId) {
            let inputValue = inputField.value.toUpperCase().replace(/[^A-Z\s&]/g, '');
            inputField.value = inputValue;

            const button = document.getElementById(buttonId);
            button.disabled = inputValue.trim() === '';
        }

        const companyBtn = document.getElementById('companyBtn');
        const companyInput = document.getElementById('inputCompany');
        const bankBtn = document.getElementById('addBankBtn');
        const bankInput = document.getElementById('inputBank');
        const telcoBtn = document.getElementById("addTelcoBtn");
        const telcoInput = document.getElementById('inputTelco');
        const compeInput = document.getElementById('inputCompetitor');
        const competitorBtn = document.getElementById("addCompetitorBtn")
        const livelihoodInput = document.getElementById("inputLivelihood")
        const livelihoodBtn = document.getElementById("addLivelihoodBtn")

        function checkInput() {
            if (companyInput.value.trim() === "") {
                companyBtn.disabled = true;
            } else {
                companyBtn.disabled = false;
            }

            if (bankInput.value.trim() === "") {
                bankBtn.disabled = true;
            } else {
                bankBtn.disabled = false;
            }

            if (telcoInput.value.trim() === "") {
                telcoBtn.disabled = true;
            } else {
                telcoBtn.disabled = false;
            }

            if (compeInput.value.trim() === "") {
                competitorBtn.disabled = true
            } else {
                competitorBtn.disabled = false
            }

            if (livelihoodInput.value.trim() === "") {
                livelihoodBtn.disabled = true
            } else {
                livelihoodBtn.disabled = false
            }
        }

        if (companyInput) {
            companyInput.addEventListener("input", checkInput);
            bankInput.addEventListener("input", checkInput);
            telcoInput.addEventListener("input", checkInput);
            compeInput.addEventListener("input", checkInput);
            livelihoodInput.addEventListener("input", checkInput);

            checkInput();
        }



        function restrictAndUppercaseInput(event) {
            const input = event.target;

            input.value = input.value.replace(/[^A-Za-z\s]/g, '');
        }

        const inputFields = document.querySelectorAll('.form-control'); // Select all inputs with the class 'form-control'

        inputFields.forEach(input => {
            if (input.id !== "duration") {
                input.addEventListener('input', restrictAndUppercaseInput);
            }
        });
    </script>
</body>

</html>