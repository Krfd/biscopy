<?php

include("config.php");

$updateKey = bin2hex(random_bytes(128));
$updateToken = hash_hmac('sha256', "For update", $updateKey);

$changePassKey = bin2hex(random_bytes(128));
$changePassToken = hash_hmac('sha256', "For first login", $changePassKey);

$recoveryPassKey = bin2hex(random_bytes(128));
$recoveryPassToken = hash_hmac('sha256', "For recovery questions", $recoveryPassKey);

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
    </style>
</head>

<body>
    <nav class="sidebar close h-auto">
        <header>
            <div class="image-text toggle">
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
                    <li class="nav-link rounded-3 bg-primary-subtle">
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
                <h1 class="fw-bold ms-3 ms-md-0 text-primary-emphasis">Drafts</h1>
                <button class="btn bg-primary-subtle border-primary text-primary-emphasis" onclick="location.reload()" data-bs-toggle="tooltip" title="Refresh">
                    <i class="bi bi-arrow-clockwise pb-1 d-md-none"></i> <span class="d-none d-md-block">Refresh</span>
                </button>
            </div>
            <div class="table-responsive table-responsive-md mx-3 mx-md-0 table-container overall-progress">
                <table class="w-100 table-auto display shadow-sm text-start bg-light" id="myTable">
                    <thead class="text-primary-emphasis">
                        <tr>
                            <th>ID</th>
                            <th>Branch</th>
                            <th>Type</th>
                            <th>Created</th>
                            <th>Modified</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php

                        $users = $conn->prepare("SELECT id, user_id, branch, branch_status, created, modified FROM drafts WHERE user_id = :user_id AND removed = 0 AND isProposal = 0 ORDER BY id");
                        $users->bindParam(":user_id", $user_id);
                        $users->execute();

                        $fetchForms = $users->fetchAll(PDO::FETCH_OBJ);

                        if ($fetchForms) {

                            $rowCounter = 1;

                            foreach ($fetchForms as $user) {

                                $id = $user->id;
                                $user_id = $user->user_id;
                                $file = $user->branch;
                                $state = $user->branch_status;
                                $created = date('h:i A - M. j, Y', strtotime($user->created));
                                $modified = date('h:i A - M. j, Y', strtotime($user->modified));

                                echo '<tr>
                                    <td>' . $rowCounter . '</td>
                                    <td>' . $file . '</td>
                                    <td>' . $state . '</td>
                                    <td>' . $created . '</td>
                                    <td>' . $modified . '</td>
                                <td>
                                    <div class="dropdown">
                                    <i class="bi bi-three-dots fs-5" data-bs-toggle="dropdown" style="cursor:pointer"></i>
                                        <ul class="dropdown-menu px-1 shadow">
                                        <li><a href="update_draft.php?draft_id=' . $id . '&user-id=' . $user_id . '" class="dropdown-item rounded-1 text-primary-emphasis">Open</a></li>    
                                        <li><a href="#" class="dropdown-item rounded-1 text-danger-emphasis remove" data-id="' . $id . '">Delete</a></li>    
                                        </ul>
                                    </div>
                                    </td>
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
    <!-- JQUERY -->
    <script src="lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- ALERTS -->
    <script src="lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- DATATABLES -->
    <script src="lib/datatables/dataTables.js"></script>
    <!-- BOOTSTRAP -->
    <script src="lib/js/bootstrap.bundle.min.js"></script>
    <!-- SIDEBAR -->
    <script src="script/sidebar.js"></script>
    <!-- TIME -->
    <script src="lib/js/time.js"></script>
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

            // REMOVE DRAFT
            $(".remove").click(function(e) {
                e.preventDefault();

                var draft_id = $(this).attr("data-id");

                Swal.fire({
                    title: "Remove this draft?",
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
                            url: "functions/remove_draft.php",
                            data: {
                                id: draft_id
                            },
                            success: function(res) {
                                switch (res) {
                                    case "success":
                                        Swal.fire({
                                            icon: "success",
                                            title: "Draft has been removed",
                                            iconColor: "#28a745",
                                            confirmButtonColor: "#45eb45",
                                            confirmButtonText: "Okay",
                                        }).then(() => {
                                            location.reload();
                                        });
                                        break;
                                    default:
                                        Swal.fire({
                                            icon: "error",
                                            title: "Something went wrong",
                                            iconColor: "#dc3545"
                                        }).then(() => function() {
                                            location.reload();
                                        });
                                }
                            }
                        })
                    }
                })
            })
        });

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