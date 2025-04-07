<?php

include("config.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $userName ?></title>

    <?php include("layout/header.php") ?>

    <!-- BOOTSTRAP ICONS -->
    <link href="lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="lib/css/bootstrap.min.css" />
</head>

<body>
    <nav class="sidebar close" style="height: 100%">
        <header>
            <div class="image-text toggle">
                <span class="image">
                    <?php

                    if (isset($profile) && !empty($profile)) {
                        echo '<img src="users\\' . $user_id . ' - ' . $userName . '\profile\\' . $profile . '" alt="' . $userName . '" class="fs-3 ms-4 shadow-sm border border-3 border-primary object-fit-cover" style="border-radius: 50%; min-height: 40px; height: 40px; width: 40px; min-width: 40px">';
                    } else {
                        echo '<img src="icons\dummy-profile.jpg" alt="' . $userName . '" class="fs-3 ms-4 rounded-5 shadow-sm border border-3 border-primary">';
                    }

                    ?>

                </span>
                <div class="text logo-text ms-4 text-primary-emphasis">
                    <span class="name">RM DASHBOARD</span>
                    <span class="profession" style="font-size: <?php echo strlen($userName) > 18 ? '13px' : '16px'; ?>"><?php echo $userName ?></span>
                </div>
            </div>
        </header>
        <div class="menu-bar">
            <div class="menu">
                <hr>
                <ul class="menu-links">
                    <li class="nav-link rounded-3">
                        <a href="home.php">
                            <i class="ms-3 bi bi-file-earmark-plus-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Proposals</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="drafts.php">
                            <i class="ms-3 bi bi-pencil-square fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Drafts</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="cancelled.php">
                            <i class="ms-3 bi bi-archive-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Cancelled</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="profile.php" type="button">
                            <i class="ms-3 bi bi-person-circle fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Profile</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="tasks.php" type="button">
                            <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Tasks</span>
                        </a>
                    </li>
                    <hr>
                    <li class="nav-link rounded-3">
                        <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#logout">
                            <i class="ms-3 bi bi-door-closed-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="bottom-content text-primary-emphasis py-3 mt-3 mt-md-0">
                <li>
                    <div class="text-start ms-2 mb-3">
                        <small id="date"></small>
                        <br>
                        <small id="time"></small>
                    </div>
                </li>
                <?php include("version.php") ?>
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
    <section class="home" style="height: auto;">
        <main class="container-fluid p-0 p-md-3 p-lg-5 pt-3">
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-end border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 pe-3 pe-md-0">
                <h1 class="fw-bold text-primary-emphasis ms-3 ms-md-0 mt-3">Tasks</h1>
            </div>
            <div class="d-flex flex-column flex-md-row mt-3 px-3 px-md-0 gap-3">
                <div class="d-flex flex-column gap-3 col-xl-4">
                    <div class="card shadow-sm">
                        <div class="card-body pt-3">
                            <h2 class="fw-semibold">Overall Status</h2>
                            <div id="proposalStatus" style="width: 100%; min-height: 400px; height: 400px" class="echart"></div>
                        </div>
                    </div>
                    <div class="card shadow-sm">
                        <div class="card-body pt-3">
                            <h2 class="fw-semibold">Overall Progress</h2>
                            <div class="d-flex flex-column gap-2 accordion accordion-flush" id="overall">
                                <?php

                                $proposals = $conn->prepare("SELECT DISTINCT branch FROM form WHERE manager = :manager AND status = 'Approved' AND (target_date IS NOT NULL OR target_date != '') ORDER BY branch");
                                $proposals->bindParam(":manager", $userName);
                                $proposals->execute();

                                $fetchProposals = $proposals->fetchAll(PDO::FETCH_OBJ);

                                if ($fetchProposals) {
                                    foreach ($fetchProposals as $prop) {
                                        $proposed_branch = $prop->branch;

                                        try {
                                            $overallProgress = $conn->prepare("SELECT branch, MIN(id) AS id, COUNT(*)
                                            AS total_tasks, SUM(status) AS total_status, AVG(status) 
                                            AS avg_status FROM tasks WHERE branch = :branch AND removed = 0 GROUP BY branch ORDER BY id");
                                            $overallProgress->bindParam(":branch", $proposed_branch);
                                            $overallProgress->execute();

                                            $fetchProgress = $overallProgress->fetchAll(PDO::FETCH_OBJ);

                                            if ($fetchProgress) {
                                                foreach ($fetchProgress as $progress) {
                                                    $prop_id = $progress->id;
                                                    $proposal = $progress->branch;
                                                    $total_tasks = $progress->total_tasks;
                                                    $total_status = $progress->total_status;
                                                    $avg_tasks = $progress->avg_status;

                                                    $target = 100 - $avg_tasks;

                                                    if (isset($avg_tasks)) {
                                                        if ($avg_tasks <= 33) {
                                                            $subContentBackground = "bg-light";
                                                            $bg = 'bg-danger';
                                                        } else if ($avg_tasks <= 66) {
                                                            $subContentBackground = "bg-light";
                                                            $bg = 'bg-warning';
                                                        } else {
                                                            if ($avg_tasks == 100) {
                                                                $subContentBackground = "bg-success-subtle";
                                                                $bg = 'bg-success';
                                                            } else {
                                                                $subContentBackground = "bg-light";
                                                                $bg = 'bg-primary';
                                                            }
                                                        }
                                                    }

                                                    echo '<div class="accordion-item">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#proposal_' . $prop_id . '" aria-expanded="false" aria-controls="proposal_' . $prop_id . '">
                                                                <span class="fw-bold">' . $proposed_branch . '</span>
                                                            </button>
                                                        </h2>
                                                        <div id="proposal_' . $prop_id . '" class="accordion-collapse collapse" data-bs-parent="#overall">
                                                                <div class="d-flex align-items-center p-2 my-2 rounded-1 shadow-sm ' . $subContentBackground . '">
                                                                    <small class="mr-2 mb-0">Progress:</small>
                                                                    <div class="progress mb-0 ms-2" role="progressbar" aria-label="Animated striped example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" id="progress-bar" style="flex-grow: 1;">
                                                                        <div class="progress-bar progress-bar-striped progress-bar-animated ' . $bg . '" style="width: ' . $avg_tasks . '%;">' . ($avg_tasks == 100 ? 'Complete ' . $avg_tasks : $avg_tasks) . '%</div>
                                                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: ' . $target . '%"> Remaining ' . $target . '%</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>';
                                                }
                                            }
                                        } catch (PDOException $e) {
                                            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                        }
                                    }
                                } else {
                                    echo '<div class="bg-light rounded-1 shadow-sm p-3">
                                        <span class="fw-semibold text-secondary">No approved proposals.</span>
                                    </div>';
                                }

                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 mb-5 mb-md-0">
                    <div class="card shadow-sm">
                        <div class="card-body pt-3">
                            <h2 class="fw-semibold">Tasks per Branch</h2>
                            <div class="accordion accordion-flush" id="proposals">
                                <?php

                                $branches = $conn->prepare("SELECT id, branch FROM form WHERE user_id = :user_id AND status = 'Approved' AND target_date IS NOT NULL ORDER BY branch");
                                $branches->bindParam(":user_id", $user_id);
                                $branches->execute();

                                $fetchBranches = $branches->fetchAll(PDO::FETCH_OBJ);

                                if ($fetchBranches) {
                                    foreach ($fetchBranches as $branch) {
                                        $proposal_id = $branch->id;
                                        $proposal = $branch->branch;

                                        echo '<div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed fs-4" type="button" data-bs-toggle="collapse" data-bs-target="#branch_' . $proposal_id . '" aria-expanded="false" aria-controls="branch_' . $proposal_id . '">
                                                    <span class="fw-bold">' . $proposal . '</span>
                                                </button>
                                            </h2>
                                            <div id="branch_' . $proposal_id . '" class="accordion-collapse collapse" data-bs-parent="#proposals">
                                                <div class="accordion-body px-0 d-flex flex-column gap-2">';
                                        $deptLists = $conn->prepare("SELECT DISTINCT department FROM tasks WHERE branch = :branch AND removed = 0 ORDER BY department");
                                        $deptLists->bindParam(":branch", $proposal);
                                        $deptLists->execute();

                                        $fetchDept = $deptLists->fetchAll(PDO::FETCH_OBJ);

                                        if ($fetchDept) {
                                            echo '<div class="rounded-1 shadow-sm">
                                                        <ul class="list-group list-group-flush">
                                                            <li class="list-group-item">';
                                            foreach ($fetchDept as $department) {
                                                $dept = $department->department;

                                                echo '<div class="fw-semibold my-2">Department: ' . $dept . '</div>';

                                                try {

                                                    $taskLists = $conn->prepare("SELECT tasks, description, status, modified FROM tasks WHERE branch = :branch AND department = :department");
                                                    $taskLists->bindParam(":branch", $proposal);
                                                    $taskLists->bindParam(":department", $dept);
                                                    $taskLists->execute();

                                                    $fetchTasks = $taskLists->fetchAll(PDO::FETCH_OBJ);

                                                    if ($fetchTasks) {
                                                        foreach ($fetchTasks as $tasks) {
                                                            $task = $tasks->tasks;
                                                            $desc = $tasks->description;
                                                            $stat = $tasks->status;
                                                            $modified = $tasks->modified;
                                                            $modified = date("M. j, Y", strtotime($modified));

                                                            $remaining = 100 - $stat;

                                                            if (isset($stat)) {
                                                                if ($stat <= 33) {
                                                                    $contentBackground = "bg-light";
                                                                    $bg = 'bg-danger';
                                                                } else if ($stat <= 66) {
                                                                    $contentBackground = "bg-light";
                                                                    $bg = 'bg-warning';
                                                                } else {
                                                                    if ($stat == 100) {
                                                                        $contentBackground = "bg-success-subtle";
                                                                        $bg = "bg-success";
                                                                    } else {
                                                                        $contentBackground = "bg-light";
                                                                        $bg = 'bg-primary';
                                                                    }
                                                                }
                                                            }

                                                            echo '<div class="shadow-sm ms-md-3 mb-2 rounded-1 ' . $contentBackground . '">
                                                                        <div class="shadow-sm p-3">
                                                                            <div class="d-flex justify-content-between align-items-center">
                                                                                <div class="text-dark fw-semibold">Task: ' . $task . '</div>
                                                                                <small class="text-secondary">Modified: ' . $modified . '</small>
                                                                            </div>
                                                                            
                                                                            <small class="fw-light text-secondary">Description: ' . $desc . '</small>
                                                                            <div class="d-flex col my-2">
                                                                                <small class="mr-2 mb-0">Status: </small>
                                                                                <div class="progress mb-0 ms-2" role="progressbar" aria-label="Animated striped example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" id="progress-bar" style="flex-grow: 1;">
                                                                                    <div class="progress-bar progress-bar-striped progress-bar-animated ' . $bg . '" style="width: ' . $stat . '%;">' . ($stat == 100 ? 'Complete ' . $stat : $stat) . '%</div>
                                                                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: ' . $remaining . '%"> Remaining ' . $remaining . '%</div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>';
                                                        }
                                                    }
                                                } catch (PDOException $e) {
                                                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                                                }
                                            }
                                            echo '</li></ul></div>';
                                        } else {
                                            echo '<div class="rounded-1 shadow">
                                                        <ul class="list-group list-group-flush">
                                                            <li class="list-group-item">
                                                                <span class="fw-semibold text-secondary">No task for this proposal.</span>
                                                            </li>
                                                        </ul>
                                                    </div>';
                                        }
                                        echo '</div></div></div>';
                                    }
                                } else {
                                    echo '<div class="bg-light rounded-1 shadow-sm p-3">
                                        <span class="fw-semibold text-secondary">No approved proposals.</span>
                                    </div>';
                                }

                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            </div>
        </main>
    </section>
    <!-- CHECK INTERNET CONNECTION -->
    <script src="script/checkInternetConnection.js"></script>
    <!-- JQUERY -->
    <script src="lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- DATATABLES -->
    <script src="lib/datatables/dataTables.js"></script>
    <!-- BOOTSTRAP -->
    <script src="lib/js/bootstrap.bundle.min.js"></script>
    <!-- ALERTS -->
    <script src="lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- SIDEBAR -->
    <script src="script/sidebar.js"></script>
    <!-- TIME -->
    <script src="lib/js/time.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="script/autoLogout.js"></script>
    <!-- ECHART -->
    <script src="lib/echarts/echarts.min.js"></script>

    <script>
        $(document).ready(function() {
            $("#myTable").DataTable();

            // // RESTRICT RIGHT CLICK
            document.addEventListener("contextmenu", function(e) {
                e.preventDefault();
            });

            document.onkeydown = function(e) {
                if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && e.keyCode == 73)) { // F12 or Ctrl+Shift+I
                    return false;
                }
            };
        })

        document.addEventListener("DOMContentLoaded", async () => {
            try {
                // Fetch data from your API
                const response = await fetch(
                    `charts/proposalStatus.php?user=<?php echo $userName ?>`
                );
                const data = await response.json();

                // Validate that data is an array
                if (!Array.isArray(data) || data.length === 0) {
                    console.warn("No data received from API. Displaying placeholder chart.");
                    renderEmptyChart();
                    return;
                }

                // Transform API response to match ECharts format
                const chartData = data.map((item) => ({
                    value: item.avgStatus, // Use avgStatus as the value
                    name: item.branch, // Use branch as the label
                }));

                renderChart(chartData);
            } catch (error) {
                console.error("Error fetching or rendering data:", error);
                renderEmptyChart();
            }
        });

        // Function to render the chart with real data
        function renderChart(chartData) {
            const chartDom = document.getElementById("proposalStatus");
            if (!chartDom) {
                console.error("Chart container not found");
                return;
            }

            const myChart = echarts.init(chartDom);

            const option = {
                title: {
                    text: "Status per Branch",
                    left: "center",
                },
                tooltip: {
                    trigger: "item",
                    formatter: "{b}: {c} ({d}%)",
                },
                legend: {
                    orient: "vertical",
                    left: "left",
                },
                series: [{
                    name: "Avg Status",
                    type: "pie",
                    radius: ["50%", "70%"],
                    avoidLabelOverlap: false,
                    label: {
                        show: false,
                        position: "center",
                    },
                    emphasis: {
                        label: {
                            show: true,
                            fontSize: "15",
                            fontWeight: "bold",
                        },
                    },
                    labelLine: {
                        show: false,
                    },
                    data: chartData,
                    itemStyle: {
                        borderRadius: 10,
                        borderColor: "#fff",
                        borderWidth: 2,
                    },
                }, ],
            };

            myChart.setOption(option);
        }

        // Function to render a placeholder chart when no data is available
        function renderEmptyChart() {
            const chartDom = document.getElementById("proposalStatus");
            if (!chartDom) return;

            const myChart = echarts.init(chartDom);

            const option = {
                title: {
                    text: "No Data Available",
                    left: "center",
                },
                tooltip: {
                    show: false,
                },
                series: [{
                    name: "No Data",
                    type: "pie",
                    radius: ["50%", "70%"],
                    data: [{
                        value: 1,
                        name: "No Data",
                    }, ],
                    label: {
                        show: true,
                        position: "center",
                        fontSize: 15,
                        fontWeight: "bold",
                        formatter: "No Data",
                    },
                    itemStyle: {
                        color: "#ccc", // Light gray to indicate no data
                    },
                }, ],
            };

            myChart.setOption(option);
        }
    </script>
</body>

</html>