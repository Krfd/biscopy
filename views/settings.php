<?php

include("functions/config.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Settings</title>
    <link rel="icon" href="../icons/logo.jpg" />
    <link rel="stylesheet" href="css/sidebar_style.css" />
    <link rel="stylesheet" href="css/shadow.css" />
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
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
                                echo '<li class="list-group-item list-group-item-danger"> ' . $target_region . ' - ' . $target_month . '</li>';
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
    <nav class="sidebar close">
        <header>
            <div class="image-text toggle" style="cursor: pointer">
                <span class="image">
                    <?php

                    if (isset($profile) && !empty($profile)) {
                        echo '<img src="users\\' . $user_id . ' - ' . $userName . '\profile\\' . $profile . '" alt="' . $userName . '" class="fs-3 ms-4 shadow-sm border border-3 border-primary object-fit-cover" style="border-radius: 50%; min-height: 40px; height: 40px; min-width: 40px; width: 40px">';
                    } else {
                        echo '<img src="icons\dummy-profile.jpg" alt="' . $userName . '" class="fs-3 ms-4 rounded-5 shadow-sm border border-3 border-primary">';
                    }

                    ?>
                </span>
                <div class="text logo-text ms-4 text-primary-emphasis">
                    <span class="name">RM DASHBOARD</span>
                    <span class="profession"><?php echo $userName ?></span>
                </div>
            </div>
        </header>
        <div class="menu-bar">
            <div class="menu">
                <hr>
                <ul class="menu-links">
                    <li class="nav-link rounded-3">
                        <a href="proposals.php">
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
                        <a href="#">
                            <i class="ms-3 bi bi-gear-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Settings</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="profile.php" type="button">
                            <i class="ms-3 bi bi-person-fill-gear fs-3 text-primary-emphasis"></i>
                            <span class="text ms-2 text-primary">Profile</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="overall_tasks.php" type="button">
                            <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Overall Tasks</span>
                        </a>
                    </li>
                    <hr>
                    <li class="nav-link rounded-3">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#logout">
                            <i class="ms-3 bi bi-door-closed-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="bottom-content gap-5 d-flex flex-column gap-5 gap-md-3">
                <li>
                    <div class="text-start ms-2 text-primary-emphasis">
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
                        <a href="functions/config.php?logout=true" class="text-decoration-none"><strong>Logout</strong></a>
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
                    <li class="nav-item" role="presentation"><a href="#dept" id="dept-tab" class="nav-link" data-bs-toggle="tab" role="tab" aria-controls="dept" aria-selected="false">Departments</a></li>
                </ul>
                <hr>
                <div class="container-fluid tab-content overflow-y-scroll overall-progress" style="max-height: 100vh;" id="myTabContent">
                    <div class="tab-pane active show fade col-md-6 active" id="form" role="tabpanel">
                        <!-- COMPANY -->
                        <div>
                            <div class="mt-3 d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis-emphasis">Companies</h3>
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#companies">Trash</button>
                            </div>
                            <ul class="list-group list-group-flush mt-2 gap-2 overflow-y-scroll overall-progress" style="height: 250px">
                                <?php

                                $companies = $conn->query("SELECT company_id, companyName FROM company WHERE removed = 0 ORDER BY companyName");
                                $companies->execute();

                                $fetchCompanies = $companies->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchCompanies) > 0) {
                                    foreach ($fetchCompanies as $company) {
                                        $id = $company->company_id;
                                        $company = $company->companyName;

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
                        <div class="mt-5 mt-md-0">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Payment Center</h3>
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#payment">Trash</button>
                            </div>
                            <ul class="list-group list-group-flush mt-2 gap-2 overflow-y-scroll overall-progress" style="height: 250px">
                                <?php

                                $banks = $conn->query("SELECT id, bankName FROM bank WHERE removed = 0 ORDER BY bankName");
                                $banks->execute();

                                $fetchBanks = $banks->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchBanks) > 0) {
                                    foreach ($fetchBanks as $bank) {
                                        $id = $bank->id;
                                        $bank = $bank->bankName;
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
                        <div class="mt-5 mt-md-0">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Telco</h3>
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#telco">Trash</button>
                            </div>
                            <ul class="list-group list-group-flush mt-2 gap-2 overflow-y-scroll overall-progress" style="height: 250px">
                                <?php

                                $telcos = $conn->query("SELECT id, telco FROM telco WHERE removed = 0 ORDER BY telco");
                                $telcos->execute();

                                $fetchtelcos = $telcos->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchtelcos) > 0) {
                                    foreach ($fetchtelcos as $telco) {
                                        $id = $telco->id;
                                        $telco = $telco->telco;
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
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#livelihood">Trash</button>
                            </div>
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
                        <div class="mt-5 mt-md-0">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Target Month</h3>
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#targetMonth">Trash</button>
                            </div>
                            <ul class="list-group list-group-flush mt-2 gap-2 overflow-y-scroll overall-progress" style="height: 250px">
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
                                        echo '</li>';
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
                                <h3 class="fw-bold text-secondary-emphasis">Competitor</h3>
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#competitor">Trash</button>
                            </div>
                            <ul class="list-group list-group-flush mt-5 mt-md-2 gap-2 overflow-y-auto overall-progress" style="height: 250px">
                                <?php

                                $competitors = $conn->query("SELECT id, competitor FROM competitors WHERE removed = 0 ORDER BY competitor");
                                $competitors->execute();

                                $fetchCompetitors = $competitors->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchCompetitors) > 0) {
                                    foreach ($fetchCompetitors as $competitor) {
                                        $id = $competitor->id;
                                        $compe = $competitor->competitor;
                                        echo '<li class="list-group-item list-group-item-primary">' . $compe . '</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No competitor</li>';
                                }
                                ?>
                            </ul>

                        </div>
                        <hr>
                        <!-- LOT AND FLOOR AREA -->
                        <div class="pb-5">
                            <div class="d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Assign Lot &amp; Floor Area</h3>
                                <button class="btn btn-sm bg-danger-subtle btn-danger text-danger-emphasis" data-bs-toggle="modal" data-bs-target="#targetArea">Trash</button>
                            </div>
                            <!-- FOR DISPLAY ONLY-->
                            <ul class="list-group list-group-flush mt-2 gap-2 overflow-y-scroll overall-progress" style="height: 250px">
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
                                        echo '<li class="list-group-item list-group-item-primary">' . $region . ': Lot - ' . $lot . ' sqm., Frontage - ' . $frontage . ' sqm.</li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No assigned lot and floor area</li>';
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <!-- REGIONS -->
                    <div class="tab-pane fade col-md-6" id="regions" role="tabpanel" aria-labelledby="regions-tab">
                        <div id="regionContainer">
                            <div class="mt-3 d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Regions</h3>
                            </div>
                            <ul class="list-group list-group-flush mt-3 mt-md-2 gap-2 overflow-y-scroll overall-progress" style="height: 250px">
                                <?php

                                $regions = $conn->query("SELECT id, region FROM regionlist ORDER BY region");
                                $regions->execute();

                                $fetchRegion = $regions->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchRegion) > 0) {
                                    foreach ($fetchRegion as $region) {
                                        $regionId = $region->id;
                                        $region_name = $region->region;

                                        echo '<li class="list-group-item list-group-item-primary"> ' . $region_name . '<div class="float-end d-flex gap-2">
                                        </div>
                                        </li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No Region</li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <hr>
                    </div>
                    <!-- DEPARTMENTS -->
                    <div class="tab-pane fade col-md-6" id="dept" role="tabpanel" aria-labelledby="dept-tab">
                        <div id="deptContainer">
                            <div class="mt-3 d-flex justify-content-between align-items-baseline pb-2 mb-3">
                                <h3 class="fw-bold text-secondary-emphasis">Departments</h3>
                            </div>
                            <ul class="list-group list-group-flush mt-3 mt-md-2 gap-2 overflow-y-scroll">
                                <?php

                                $depts = $conn->query("SELECT id, departments FROM dept ORDER BY departments");
                                $depts->execute();

                                $fetchDept = $depts->fetchAll(PDO::FETCH_OBJ);

                                if (count($fetchDept) > 0) {
                                    foreach ($fetchDept as $dept) {
                                        $deptId = $dept->id;
                                        $dept_name = $dept->departments;

                                        echo '<li class="list-group-item list-group-item-primary"> ' . $dept_name . '<div class="float-end d-flex gap-2"></div></li>';
                                    }
                                } else {
                                    echo '<li class="list-group-item list-group-item-secondary">No Department</li>';
                                }
                                ?>
                            </ul>
                        </div>
                        <hr>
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
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <script>
        const BASE_URL = "<?php echo '/bphub'; ?>";
    </script>
    <script src="js/customLogoutBoss.js"></script>
</body>

</html>