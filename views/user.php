<?php

include("functions/config.php");

if (!isset($_GET['user_id'])) {
    header("Location: functions/config.php?logout=true");
} else {
    $userId = $_GET['user_id'];
    $user = $conn->prepare("SELECT user_id, admin, rm, region, profile, modified FROM [user] WHERE user_id = :user_id");
    $user->bindParam(":user_id", $userId);
    $user->execute();

    $fetchUser = $user->fetchAll(PDO::FETCH_OBJ);

    if ($fetchUser) {
        foreach ($fetchUser as $person) {
            $personId = $person->user_id;
            $personAccess = $person->admin;
            $personName = $person->rm;
            $personRegion = $person->region;
            $created = $person->modified;
        }
    }

    $depts = $conn->prepare("SELECT departments FROM dept");
    $depts->execute();

    $departments = $depts->fetchAll(PDO::FETCH_COLUMN);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $personName ?></title>
    <link rel="icon" href="../icons/logo.jpg" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/sidebar_style.css" />
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../lib/datatables/dataTables.css" />
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
</head>

<body>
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
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="#">
                            <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary-emphasis ms-2">Users</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="settings.php">
                            <i class="ms-3 bi bi-gear-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Settings</span>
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
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px;; cursor: pointer">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-end border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
                <div>
                    <h1 class="fw-bold">
                        <a href="users.php" class="text-decoration-none text-primary-emphasis">Accounts </a> • <a href="#" class="text-decoration-none text-primary-emphasis"><?php echo $personName ?></a>
                    </h1>
                </div>
            </div>

            <?php

            if (in_array($personRegion, $departments)) {
                echo '<div class="d-flex flex-column flex-lg-row gap-1 gap-md-3 mt-3">
                    <div class="card shadow-sm col-12 col-lg-8">
                        <div class="card-body pt-3">
                            <div id="overallLine" style="height: 300px; width: 100%"></div>
                        </div>
                    </div>
                    <div class="card shadow-sm col">
                        <div class="card-body pt-3">
                            <h2 class="fw-bold text-secondary-emphasis">Overall Progress</h2>
                            <div>
                                <div id="overallBar" style="height: 290px; width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>';
            } else {
            ?>
                <div class="mt-3 mb-5 mb-md-0 d-flex flex-column flex-md-row gap-3 px-3 px-md-0">
                    <div class="col card shadow-sm">
                        <div class="card-body">
                            <div class="pt-4" id="annual" style="width: 100%; height: 400px"></div>
                        </div>
                    </div>
                    <div class="col card shadow-sm">
                        <div class="card-body">
                            <div class="pt-4" id="monthly" style="width: 100%; height: 400px"></div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </main>
    </section>
    <!-- JQUERY -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- BOOTSTRAP -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- ALERTS -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- DATATABLES -->
    <script src="../lib/datatables/dataTables.js"></script>
    <!-- SIDEBAR -->
    <script src="js/sidebar.js"></script>
    <!-- TIME -->
    <script src="js/time.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <!-- CHECK CONNECTION -->
    <script src="js/checkInternetConnection.js"></script>
    <!-- CHARTS -->
    <script src="../lib/echarts/echarts.min.js"></script>
    <script>
        const BASE_URL = "<?php echo '/bphub'; ?>";
        const dept_id = <?php echo json_encode($userId); ?>;
    </script>
    <script src="js/customLogoutBoss.js"></script>
    <script>
        // FOR ANALYTICS
        const userId = <?php echo json_encode($personId); ?>;

        // MONTHLY
        fetch(`../api/proposal_monthly.php?user_id=${userId}`)
            .then(response => {
                if (!response.ok) {
                    console.error('Network response was not ok:', response.statusText);
                    throw new Error(`Network response was not ok: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {

                if (data.error) {
                    console.error('Error in response data:', data.message);
                } else {
                    if (!Array.isArray(data) || data.length === 0) {
                        renderEmptyMonthlyChart("monthly");
                        return;
                    }

                    // Ensure data is properly structured
                    const months = data.map(item => item.month); // Get months (January, February, etc.)
                    const totals = data.map(item => item.total); // Get the total proposals for each month

                    // Initialize ECharts
                    const monthlyChart = echarts.init(document.getElementById('monthly'));

                    // Set chart options
                    const option = {
                        title: {
                            text: `Monthly Proposals in ${new Date().getFullYear()}`,
                            left: 'center',
                        },
                        tooltip: {
                            trigger: 'axis',
                        },
                        xAxis: {
                            type: 'category',
                            data: months, // Month names (e.g., ["February", "March"])
                        },
                        yAxis: {
                            type: 'value',
                            min: 0,
                        },
                        series: [{
                            data: totals, // Corresponding totals for each month
                            type: 'bar',
                            name: "Proposals per Month",
                            itemStyle: {
                                color: 'rgba(54, 162, 235, 1)',
                            },
                        }],
                    };

                    // Use the setOption method to set the options
                    monthlyChart.setOption(option);

                    // Resize chart when the window size changes
                    window.addEventListener("resize", function() {
                        monthlyChart.resize();
                    });
                }
            })
            .catch(error => {
                console.log("Error fetching data: ", error);
                renderEmptyMonthlyChart("monthly");
            });

        // ANNUAL
        fetch(`../api/proposal_annual.php?user_id=${userId}`)
            .then(response => {
                if (!response.ok) {
                    console.error('Network response was not ok:', response.statusText);
                    throw new Error(`Network response was not ok: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    console.error('Error in response data:', data.message);
                } else {
                    if (!Array.isArray(data) || data.length === 0) {
                        renderEmptyAnnualChart("annual")
                        return
                    }
                    // Map the data to years and totals
                    const year = data.map(item => item.year);
                    const total = data.map(item => item.total);

                    // Initialize ECharts
                    const annualChart = echarts.init(document.getElementById('annual'));

                    // Set chart options
                    const option = {
                        title: {
                            text: 'Annual Proposals',
                            left: 'center',
                        },
                        tooltip: {
                            trigger: 'axis',
                        },
                        xAxis: {
                            type: 'category',
                            data: year,
                        },
                        yAxis: {
                            type: 'value',
                            min: 0,
                        },
                        series: [{
                            data: total,
                            type: 'bar',
                            name: "Proposals per Year: ",
                            itemStyle: {
                                color: 'rgba(54, 162, 235, 1)',
                            },
                        }],
                    };

                    // Use the setOption method to set the options
                    annualChart.setOption(option);
                    window.addEventListener("resize", function() {
                        annualChart.resize();
                    });
                }
            })
            .catch(error => {
                console.error('Error fetching data:', error);
                renderEmptyAnnualChart("annual")
                return
            });
    </script>
    <script src="../script/analytics.js"></script>
    <script src="js/deptAnalytics.js"></script>
</body>

</html>