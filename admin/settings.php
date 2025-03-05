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
    <!-- Icon -->
    <link rel="icon" href="icons/logo.jpg" />

    <!-- CSS -->
    <link rel="stylesheet" href="css/sidebar_style.css" />

    <!-- INPUT SHADOW CSS -->
    <link rel="stylesheet" href="css/shadow.css" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />

    <!-- Datatables CSS -->
    <link rel="stylesheet" href="../lib/datatables/dataTables.css" />

    <!-- Alerts -->
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />

    <!-- BOOTSTRAP ICONS -->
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

        #myTabContent::-webkit-scrollbar {
            width: 10px;
        }

        #myTabContent::-webkit-scrollbar-track {
            background: #CECEFE;
            border-radius: 50px;
        }

        #myTabContent::-webkit-scrollbar-thumb {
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
    ?>
    <nav class="sidebar close h-auto">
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
                    <li class="nav-link rounded-3">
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
                </ul>
            </div>
            <hr>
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
                <small class="ms-2" style="font-weight: 400; font-size: .7rem; color: darkgrey">BPHUB Version 1.0</small>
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
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px">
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
                    <li class="nav-item" role="presentation"><a href="#departments" id="departments-tab" class="nav-link" data-bs-toggle="tab" role="tab" aria-controls="departments" aria-selected="false">Departments</a></li>
                </ul>
                <hr>
                <div class="container-fluid tab-content overflow-y-scroll" style="max-height: 100vh;" id="myTabContent">
                    <!-- FORM -->
                    <div class="tab-pane active show fade col-md-7 active" id="form" role="tabpanel">
                        <!-- COMPANY -->
                        <div id="companyContainer">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis-emphasis">Companies</h3>
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#companies">Trash</button>
                            </div>
                            <form action="config.php" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="company" class="form-control" id="inputCompany" placeholder="Enter company" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required>
                                    </div>
                                    <button type="submit" name="addCompany" id="companyBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto"><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form>
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto" style="height: 250px">
                                <?php

                                $companies = $conn->query("SELECT company_id, companyName FROM company WHERE removed = 0 ORDER BY companyName");
                                $companies->execute();

                                $fetchCompanies = $companies->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchCompanies) > 0) {
                                    foreach ($fetchCompanies as $company) {
                                        $id = $company->company_id;
                                        $company = $company->companyName;

                                        echo '<li class="list-group-item list-group-item-primary"> ' . $company . '<div class="d-flex float-end gap-2">
                                <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#rename_' . $id . '"></i></button>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash3 float-end remove-company" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove Company" style="cursor:pointer"></i></button>
                                </div></li>';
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
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#payment">Trash</button>
                            </div>
                            <form action="config.php" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="bank" class="form-control" id="inputBank" placeholder="Enter Bank" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required>
                                    </div>
                                    <button type="submit" id="addBankBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" id="bankBtn">
                                        <i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form>
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto" style="height: 250px">
                                <?php

                                $banks = $conn->query("SELECT id, bankName FROM bank WHERE removed = 0 ORDER BY bankName");
                                $banks->execute();

                                $fetchBanks = $banks->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchBanks) > 0) {
                                    foreach ($fetchBanks as $bank) {
                                        $id = $bank->id;
                                        $bank = $bank->bankName;
                                        echo '<li class="list-group-item list-group-item-primary">' . $bank . '<div class="d-flex float-end gap-2">
                                <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#bank_' . $id . '"></i></button>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash3 remove-bank" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove Bank" style="cursor: pointer"></i></button>
                                </div>
                                </li>';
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
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#telco">Trash</button>
                            </div>
                            <form action="config.php" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="telco" class="form-control" id="inputTelco" placeholder="Enter Telco" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required>
                                    </div>
                                    <button type="submit" id="addTelcoBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" id="telcoBtn"><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form>
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto" style="height: 250px">
                                <?php

                                $telcos = $conn->query("SELECT id, telco FROM telco WHERE removed = 0 ORDER BY telco");
                                $telcos->execute();

                                $fetchtelcos = $telcos->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchtelcos) > 0) {
                                    foreach ($fetchtelcos as $telco) {
                                        $id = $telco->id;
                                        $telco = $telco->telco;
                                        echo '<li class="list-group-item list-group-item-primary">' . $telco . '<div class="d-flex float-end gap-2">
                                <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#telco_' . $id . '"></i></button>
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash3 remove-telco" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove Telco" style="cursor: pointer"></i></buton>
                                </div></li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No company</li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <hr>
                        <!-- TARGET MONTH -->
                        <div class="mt-5 mt-md-0" id="dateContainer">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Add Target Month</h3>
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#targetMonth">Trash</button>
                            </div>
                            <form id="addDate" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="input-group">
                                        <select name="region" id="target_region" class="form-select col" style="width: 140px">
                                            <?php

                                            $regionLists = $conn->prepare("SELECT region FROM regionlist ORDER BY region");
                                            $regionLists->execute();

                                            $fetchRegions = $regionLists->fetchAll(PDO::FETCH_OBJ);

                                            if ($fetchRegions) {
                                                foreach ($fetchRegions as $reg) {
                                                    $region = $reg->region;

                                                    echo '<option value="' . $region . '">' . $region . '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                        <input type="number" class="form-select" name="month" id="month" value="3" min="3" max="50" oninput="validateInput(event)" required>
                                    </div>
                                    <button type="submit" name="addMonth" id="monthBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto"><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form>
                            <!-- FOR DISPLAY ONLY -->
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto" style="height: 250px">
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

                                        // Display the region and the target month number
                                        echo '<li class="list-group-item list-group-item-primary"> ' . $region . ' - ' . $month_num . ' ';
                                        if ($month_num > 1) {
                                            echo 'Months';
                                        } else {
                                            echo "Month";
                                        }
                                        echo '<button class="btn btn-sm btn-danger float-end"><i class="bi bi-trash3 remove-target" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove Target Month" style="cursor: pointer"></i></button></li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No target month is set.</li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <hr>
                        <!-- LOT AND FRONTAGE AREA -->
                        <div class="pb-5" id="areaContainer">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Assign Lot &amp; Frontage Area</h3>
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#targetArea">Trash</button>
                            </div>
                            <form id="addArea" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="input-group">
                                        <select name="region" id="region" class="form-select" style="width: 100px">
                                            <?php
                                            $selectRegion = $conn->prepare("SELECT region FROM regionlist ORDER BY region");
                                            $selectRegion->execute();
                                            $fetchRegions = $selectRegion->fetchAll(PDO::FETCH_OBJ);
                                            if (count($fetchRegions) > 0) {
                                                foreach ($fetchRegions as $item) {
                                                    $region = $item->region;
                                                    echo '<option value="' . $region . '">' . $region . '</option>';
                                                }
                                            }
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
                                    <button type="submit" name="addArea" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" id="bankBtn"><i class="bi bi-plus-lg"></i>Add</button>
                                </div>
                            </form>
                            <!-- FOR DISPLAY ONLY-->
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto" style="height: 250px">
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
                                        echo '<li class="list-group-item list-group-item-primary">' . $region . ': Lot - ' . $lot . ' sqm., Frontage - ' . $frontage . ' sqm.<button class="btn btn-sm btn-danger float-end"><i class="bi bi-trash3 remove-area" data-id=' . $id . ' data-bs-toggle="tooltip" title="Remove" style="cursor: pointer"></i></button></li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No company</li>';
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <!-- REGIONS -->
                    <!-- <div class="tab-pane fade col-md-6" id="regions" role="tabpanel" aria-labelledby="regions-tab">
                        <div>
                            <div class="mt-3 d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Regions</h3>
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#regions">Trash</button>
                            </div>
                            <form action="config.php" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="region" class="form-control" id="inputRegion" placeholder="Enter region" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed." required>
                                    </div>
                                    <button type="submit" name="addRegion" id="regionBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto"><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form>
                            <ul class="list-group list-group-flush mt-3 mt-md-2 gap-2 overflow-y-auto" style="height: 250px">
                                <?php

                                // $regions = $conn->query("SELECT region FROM regionlist ORDER BY region");
                                // $regions->execute();

                                // $fetchRegion = $regions->fetchAll(PDO::FETCH_OBJ);

                                // if (count($fetchRegion) > 0) {
                                //     foreach ($fetchRegion as $region) {
                                //         $region = $region->region;

                                //         echo '<li class="list-group-item list-group-item-primary"> ' . $region . '<div class="float-end d-flex gap-2">
                                //         <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#rename_"></i></button>
                                //         <button class="btn btn-sm btn-danger"><i class="bi bi-trash3 remove-region" style="cursor: pointer" data-id="" data-bs-toggle="tooltip" title="Remove"></i></button>
                                //         </div>
                                //         </li>';
                                //     }
                                // } else {
                                //     echo '<li class="list-group-item list-group-item-secondary">No Region</li>';
                                // }
                                ?>
                            </ul>
                        </div>
                        <hr>
                    </div> -->
                    <!-- REGIONS -->
                    <div class="tab-pane fade col-md-6" id="regions" role="tabpanel" aria-labelledby="regions-tab">
                        <div class="min-vh-100" id="regionContainer">
                            <div class="mt-3 d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Regions</h3>
                            </div>
                            <form id="addRegion" method="post">
                                <div class="d-block d-md-flex justify-content-start align-items-baseline gap-2">
                                    <div class="col">
                                        <input type="text" name="region" class="form-control" id="inputRegion" placeholder="Enter region" maxlength="40" title="Only letters and white spaces are allowed." required oninput="handleRegion()">
                                    </div>
                                    <button type="submit" id="addRegionBtn" class="btn btn-primary mt-3 mt-md-0 col-12 col-md-auto ms-auto" disabled><i class="bi bi-plus-lg"></i> Add</button>
                                </div>
                            </form>
                            <ul class="list-group list-group-flush mt-3 mt-md-2 gap-2 overflow-y-auto" style="height: 250px">
                                <?php

                                $regions = $conn->query("SELECT id, region FROM regionlist ORDER BY region");
                                $regions->execute();

                                $fetchRegion = $regions->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchRegion) > 0) {
                                    foreach ($fetchRegion as $region) {
                                        $regionId = $region->id;
                                        $region_name = $region->region;

                                        echo '<li class="list-group-item list-group-item-primary"> ' . $region_name . '<div class="float-end d-flex gap-2">
                                        <button class="btn btn-sm btn-primary"><i class="bi bi-pencil-square" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#region_' . $regionId . '"></i></button>
                                        </div>
                                        </li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No Region</li>';
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <!-- DEPARTMENTS -->
                    <div class="tab-pane fade" id="departments" role="tabpanel" aria-labelledby="departments-tab">
                        <div class="table-responsive-sm min-vh-100">
                            <table class="w-100 table table-striped table-auto shadow-sm table-light" id="myTable">
                                <thead class="text-primary-emphasis">
                                    <tr>
                                        <th>Supervisor</th>
                                        <th>Profile</th>
                                        <th>Department</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $dept = $conn->prepare("SELECT departments FROM dept");
                                    $dept->execute();

                                    $fetchDept = $dept->fetchAll(PDO::FETCH_COLUMN);

                                    if (count($fetchDept) > 0) {

                                        $placeholders = implode(',', array_fill(0, count($fetchDept), '?'));

                                        $supervisors = $conn->prepare("SELECT user_id, rm, region, profile FROM [user] WHERE region IN ($placeholders)");
                                        $supervisors->execute($fetchDept);

                                        $supervisorList = $supervisors->fetchAll(PDO::FETCH_OBJ);

                                        if ($supervisorList) {
                                            foreach ($supervisorList as $sup) {
                                                $sup_id = $sup->user_id;
                                                $supervisor = $sup->rm;
                                                $department = $sup->region;
                                                $dp = $sup->profile;

                                                if ($dp != "" || !empty($dp)) {
                                                    $pp = "../departments/users/" . $sup_id . " - " . $supervisor . "/profile/" . $dp;
                                                } else {
                                                    $pp = "../icons/dummy-profile.jpg";
                                                }

                                                echo '<tr>
                                                    <td><a href="department.php?user_id=' . $sup_id . '" class="text-decoration-none">' . $supervisor . '</a></td>
                                                    <td><a href="' . $pp . '" target="_blank"><img src="' . $pp . '" alt="' . $dp . '" style="width: 40px; height: 40px; border-radius: 100%" class="object-fit-cover border border-2 border-danger" data-bs-toggle="tooltip" title="' . $supervisor . '"></a></td>
                                                    <td>' . $department . '</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <i class="bi bi-three-dots fs-5 mt-2" type="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                                                            <ul class="dropdown-menu px-1 shadow">
                                                                <li><a class="dropdown-item text-primary-emphasis bg-light-subtle" href="department.php?user_id=' . $sup_id . '">View Profile</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>';
                                            }
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </section>
    <!-- JQuery -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JavaScript -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- Alerts -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <script src="js/sidebar.js"></script>
    <script src="js/time.js"></script>
    <!-- UPDATE ADMIN PASSWORD -->
    <script src="js/adminUpdatePassword.js"></script>
    <!-- AUTO LOGOUT -->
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

    <script>
        $(document).ready(function() {
            $("#myTable").DataTable();
        });

        function validateInput(event) {
            let input = event.target;

            let value = input.value;

            if (value.length === 1 && value === '0') {
                input.value = ''; // Remove leading zero if input is only '0'
                return;
            }

            input.value = value.replace(/[^0-9]/g, '');

            if (input.value[0] === '0' && input.value.length > 1) {
                input.value = input.value.slice(1); // Remove leading zero if followed by other digits
            }

            // Truncate to 2 characters if more are entered
            if (input.value.length > 2) {
                input.value = input.value.slice(0, 2);
            }
        }

        function handleRegion() {
            const inputField = document.getElementById('inputRegion');
            let inputValue = inputField.value;

            inputValue = inputValue.toUpperCase();

            const validInput = /^[A-Z\s&]*$/;

            inputValue = inputValue.replace(/[^A-Z\s&]/g, '');

            inputField.value = inputValue;

            const regionBtn = document.getElementById('addRegionBtn');
            if (inputValue.trim() !== '') {
                regionBtn.disabled = false;
            } else {
                regionBtn.disabled = true;
            }
        }

        const companyBtn = document.getElementById('companyBtn');
        const companyInput = document.getElementById('inputCompany');
        const bankBtn = document.getElementById('addBankBtn');
        const bankInput = document.getElementById('inputBank');
        const telcoBtn = document.getElementById("addTelcoBtn");
        const telcoInput = document.getElementById('inputTelco');

        function checkCompanyInput() {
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
        }

        companyInput.addEventListener("input", checkCompanyInput);
        bankInput.addEventListener("input", checkCompanyInput);
        telcoInput.addEventListener("input", checkCompanyInput);

        checkCompanyInput();

        // Function to restrict input to only letters and whitespace, and convert to uppercase
        function restrictAndUppercaseInput(event) {
            const input = event.target;

            // Replace any non-letter and non-space characters with an empty string
            input.value = input.value.replace(/[^A-Za-z\s]/g, '');
        }

        // Attach the event listeners to your inputs
        const inputFields = document.querySelectorAll('.form-control'); // Select all inputs with the class 'form-control'

        inputFields.forEach(input => {
            input.addEventListener('input', restrictAndUppercaseInput); // Listen for user input
        });
    </script>
</body>

</html>