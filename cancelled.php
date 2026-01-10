<?php

include("config.php");

$updateKey = bin2hex(random_bytes(128));
$updateToken = hash_hmac('sha256', "For update", $updateKey);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $userName ?></title>
    <link href="lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <?php include("layout/header.php") ?>
    <style>
        .table-container {
            max-height: 75vh;
            overflow-y: auto;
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

        table thead {
            position: sticky;
            top: 0;
            z-index: 1;
            background-color: #f8f9fa
        }
    </style>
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
                    <?php
                    if ($region !== "LUZON"):
                    ?>
                        <li class="nav-link rounded-3">
                            <a href="drafts.php">
                                <i class="ms-3 bi bi-pencil-square fs-3 text-primary-emphasis"></i>
                                <span class="text text-primary ms-2">Drafts</span>
                            </a>
                        </li>
                    <?php
                    endif;
                    ?>
                    <li class="nav-link rounded-3 bg-primary-subtle">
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
                    <!-- <li class="nav-link rounded-3">
                        <a href="tasks.php" type="button">
                            <i class="ms-3 bi bi-person-lines-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Tasks</span>
                        </a>
                    </li> -->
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
        <main class="container-fluid p-0 p-md-3 p-lg-4 pt-3">
            <div class="d-block d-md-none menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px; cursor: pointer">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center border-bottom border-5 border-secondary mb-3 pb-3 mt-3 mx-3 mx-md-0 pe-3 pe-md-0">
                <h1 class="fw-bold ms-3 ms-md-0 text-primary-emphasis">Cancelled</h1>
                <button class="btn bg-primary-subtle text-primary-emphasis border-primary" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
                    <i class="bi bi-arrow-clockwise pb-1 d-md-none"></i> <span class="d-none d-md-block">Refresh</span>
                </button>
            </div>
            <div class="table-responsive table-responsive-lg px-3 px-md-0 table-container overall-progress">
                <table class="w-100 table-auto display shadow-sm text-start bg-light" id="myTable">
                    <thead class="text-primary-emphasis">
                        <tr>
                            <th>ID</th>
                            <th>Branch</th>
                            <th>Modified</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        if ($region === "LUZON") {
                            $form = $conn->prepare("SELECT id, branch, modified FROM form WHERE area IN ('SOUTHERN LUZON', 'NORTHERN LUZON', 'SOUTH NCR & CAVITE') AND cancelled = 1");
                            $form->execute();
                        } else {
                            $form = $conn->prepare("SELECT id, branch, modified FROM form WHERE user_id = $user_id AND cancelled = 1");
                            $form->execute();
                        }

                        $fetchForm = $form->fetchAll(PDO::FETCH_OBJ);

                        if (count($fetchForm) > 0) {
                            $rowCounter = 1;
                            foreach ($fetchForm as $user) {
                                $id = $user->id;
                                $file = $user->branch;
                                $modified = date('h:i A - M. j, Y', strtotime($user->modified));

                                echo '<tr>
                                    <td>' . $rowCounter . '</td>
                                    <td>' . $file . '</td>
                                    <td>' . $modified . '</td>
                                    <td>';
                                if ($region !== "LUZON") {
                                    echo '<i style="cursor: pointer" class="restore bi bi-recycle bg-success p-1 rounded-1 text-white" data-bs-toggle="tooltip" data-id="' . $id . '" data-user="' . $userName . '" data-branch="' . $file . '" title="Restore"></i>';
                                } else {
                                    echo '<button type="button" disabled class="btn btn-sm btn-success"><i class="restore bi bi-recycle bg-success rounded-1 text-white" data-bs-toggle="tooltip" title="Restore"></i></button>';
                                }
                                echo '</td>
                                </tr>';

                                $rowCounter++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <br />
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
    <!-- UPDATE PROFILE -->
    <script src="script/update.js"></script>
    <!-- AUTO LOGOUT AT MIDNIGHT -->
    <script src="script/autoLogout.js"></script>
    <script>
        const BASE_URL = "<?php echo "/bphub"; ?>";
    </script>
    <!-- AUTOLOGOUT FOR INACTIVE USER -->
    <script src="script/customLogout.js"></script>
    <script>
        $(document).ready(function() {
            $("#myTable").DataTable();

            $(".restore").click(function(e) {
                e.preventDefault();

                var file_id = $(this).attr('data-id');
                var user = $(this).attr("data-user");
                var branch = $(this).attr("data-branch");

                Swal.fire({
                    title: "Restore this proposal?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Restore",
                    confirmButtonColor: "#45eb45",
                    cancelButtonText: "Cancel",
                    cancelButtonColor: "#dc3545",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "GET",
                            url: "functions/restore.php",
                            data: {
                                id: file_id,
                                user,
                                branch
                            },
                            success: function(res) {
                                switch (res) {
                                    case "ok":
                                        Swal.fire({
                                            icon: "success",
                                            title: "Proposal has been restored",
                                            iconColor: "#28a745",
                                            confirmButtonColor: "#45eb45",
                                            confirmButtonText: "Okay",
                                        }).then(() => {
                                            location.reload();
                                        })
                                        break;
                                    case "no":
                                        Swal.fire({
                                            icon: "error",
                                            title: "Invalid",
                                            iconColor: "#dc3545",
                                            confirmButtonText: "Cancel",
                                        }).then(() => {
                                            location.reload();
                                        })
                                        break;
                                    default:
                                        Swal.fire({
                                            icon: "error",
                                            title: "Something went wrong!",
                                            iconColor: "#dc3545",
                                        }).then(() => {
                                            location.reload();
                                        })
                                }
                            }
                        })
                    }
                })
            })
        });

        // RESTRICT RIGHT CLICK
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