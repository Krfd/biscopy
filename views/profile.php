<?php

include("functions/config.php");

$updateKey = bin2hex(random_bytes(128));
$updateToken = hash_hmac('sha256', "For update", $updateKey);

$uploadKey = bin2hex(random_bytes(128));
$uploadToken = hash_hmac('sha256', "For upload profile", $uploadKey);


if (isset($_POST['upload'])) {
    if (isset($_FILES['profile'])) {

        $id = htmlspecialchars($_POST['user_id']);

        $profilePicture = $_FILES['profile']['name'];
        $profileTmpName = $_FILES['profile']['tmp_name'];
        $profileExt = strtolower(pathinfo($profilePicture, PATHINFO_EXTENSION));

        $format = array('jpg', 'png', 'jpeg');

        if (in_array($profileExt, $format)) {

            $uploadKey = htmlspecialchars($_POST['uploadKey']);
            $uploadToken = hash_hmac('sha256', 'For upload profile', $uploadKey);

            if ($_FILES['profile']['size'] > 5000000) {
                $_SESSION['exceed'] = "exceed";
                redirect("profile.php");
            }

            try {
                if (hash_equals($uploadToken, $_POST['uploadToken'])) {
                    try {
                        $dir = 'users/' . $id . ' - ' . $userName . '/profile/' . $profilePicture;
                        $subDir = "users/" . $id . ' - ' . $userName . '/profile/';

                        $select = $conn->prepare("SELECT profile FROM [user] WHERE user_id = :user_id");
                        $select->bindParam(":user_id", $id);
                        $select->execute();

                        $fetchProfile = $select->fetchAll(PDO::FETCH_OBJ);

                        if (count($fetchProfile) >= 1) {
                            foreach ($fetchProfile as $p) {

                                // CREATE A FOLDER
                                if (!file_exists($subDir)) {
                                    mkdir($subDir, 0777, true);
                                }

                                $img = $p->profile;

                                if (!empty($img)) {
                                    unlink($subDir . $img);
                                }

                                move_uploaded_file($profileTmpName, $dir);
                            }
                            $upload = $conn->prepare("UPDATE [user] SET profile = :profile WHERE user_id = :user_id");
                            $upload->bindParam(":profile", $profilePicture);
                            $upload->bindParam(":user_id", $id);
                            $upload->execute();
                            redirect("profile.php");
                        }
                    } catch (PDOException $e) {
                        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                        redirect("profile.php");
                    }
                }
            } catch (PDOException $e) {
                errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                $_SESSION['wrong'] = "wrong";
                redirect("profile.php");
            }
        } else {
            $_SESSION['invalid'] = 'invalid';
            redirect("profile.php");
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $userName ?></title>

    <?php include("layout/header.php") ?>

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

        .custom-file-input {
            position: relative;
            display: inline-block;
            overflow: hidden;
        }

        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .file-label {
            background-color: #007bff;
            color: white;
            /* padding: 10px 20px; */
            display: inline-block;
            cursor: pointer;
        }

        .file-name {
            margin-left: 10px;
            font-weight: bold;
        }
    </style>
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
                    <li class="nav-link rounded-3">
                        <a href="users.php">
                            <i class="ms-3 bi bi-people-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Users</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3">
                        <a href="settings.php">
                            <i class="ms-3 bi bi-gear-fill fs-3 text-primary-emphasis"></i>
                            <span class="text text-primary ms-2">Settings</span>
                        </a>
                    </li>
                    <li class="nav-link rounded-3 bg-primary-subtle">
                        <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#profile">
                            <i class="ms-3 bi bi-person-fill-gear fs-3 text-primary-emphasis"></i>
                            <span class="text ms-2 text-primary-emphasis">Profile</span>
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
    <section class="home h-auto">
        <main class="container-fluid p-0 p-md-3 p-lg-4 pt-3">
            <div class="d-block menu-box ms-3">
                <div class="rounded-5 bg-light p-2 d-md-none menu-toggler" style="max-width: 50px; cursor: pointer">
                    <div class="text-center">
                        <i class="bi bi-list fs-5"></i>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-end border-bottom border-5 border-secondary mb-3 pb-3 mx-3 mx-md-0 mt-3 pe-3 pe-md-0">
                <div>
                    <h1 class="fw-bold text-primary-emphasis">Profile</h1>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row mt-3 px-3 px-md-0 gap-3">
                <div class="col-xl-4">
                    <div class="card shadow-sm">
                        <div class="card-body pt-3">
                            <ul class="nav nav-underline align-items-center">
                                <li class="nav-item"><button data-bs-toggle="tab" data-bs-target="#profile-overview" class="nav-link active">Overview</button></li>
                                <li class="nav-item"><button data-bs-toggle="tab" data-bs-target="#profile-change-password" class="nav-link">Change Password</button></li>
                            </ul>
                            <div class="tab-content pt-4">
                                <!-- ACTIVE PANE -->
                                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                                    <div class="d-flex flex-column text-center">
                                        <?php

                                        $pp = $conn->prepare("SELECT profile FROM [user] WHERE user_id = :user_id");
                                        $pp->bindParam(":user_id", $user_id);
                                        $pp->execute();

                                        $picture = $pp->fetchColumn();

                                        $dir = "users/" . $user_id . ' - ' . $userName . "/profile/" . $picture;

                                        if (isset($picture) && !empty($picture)) {
                                            // RENDER THE IMAGE
                                            echo '<a href="' . $dir . '" target="_blank" class="d-block mx-auto">
                                            <img src="' . $dir . '" alt="" style="width: 100px; height: 100px; border-radius: 100%" class="d-block border border-3 border-primary p-1 object-fit-cover">
                                            </a>';
                                        } else {
                                            // RENDER THE DEFAULT IMAGE
                                            echo '<a href="icons\dummy-profile.jpg" target="_blank" class="d-block mx-auto"><img src="icons\dummy-profile.jpg" alt="" style="width: 100px; height: auto; border-radius: 100%" class="d-block border border-3 border-primary p-1"></a>';
                                        }

                                        ?>
                                        <form action="" method="post" enctype="multipart/form-data">
                                            <?php

                                            if (isset($_SESSION['invalid'])) {
                                                echo '<strong class="text-danger">Invalid image format.</strong>';
                                                unset($_SESSION['invalid']);
                                            } elseif (isset($_SESSION['exceed'])) {
                                                echo '<strong class="text-danger">Please upload image less than 5MB.</strong>';
                                                unset($_SESSION['exceed']);
                                            } else {
                                                if (isset($_SESSION['wrong'])) {
                                                    echo '<strong class="text-danger">Something went wrong.</strong>';
                                                    unset($_SESSION['wrong']);
                                                }
                                            }
                                            ?>
                                            <input type="hidden" name="uploadKey" value="<?php echo $uploadKey ?>">
                                            <input type="hidden" name="uploadToken" value="<?php echo $uploadToken ?>">
                                            <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
                                            <!-- Custom File Input Container -->
                                            <div class="custom-file-input mt-2">
                                                <!-- Hidden file input -->
                                                <input type="file" id="fileInput" accept=".png,.jpg,.jpeg" name="profile" class="file-input" required style="opacity: 0; position: absolute; left: -9999px;" />
                                                <!-- Button to trigger file input -->
                                                <label for="fileInput" class="btn btn-primary rounded-5 py-1 px-3 d-flex align-items-center gap-2"><i class="bi bi-upload"></i> Upload</label>
                                                <!-- File name display -->
                                                <span class="file-name">No file chosen</span>
                                            </div>
                                            <!-- Additional Buttons -->
                                            <div class="d-flex justify-content-center align-items-center gap-1">
                                                <button type="submit" class="btn btn-sm text-primary-emphasis border-primary bg-primary-subtle" name="upload" id="uploadBtn" disabled>
                                                    <i class="bi bi-upload" data-bs-toggle="tooltip" title="Upload"></i> Save
                                                </button>
                                                <button type="button"
                                                    <?php echo $profile == "" || $profile == NULL || empty($profile) ? "disabled" : '' ?>
                                                    class="btn btn-sm text-danger-emphasis border-danger bg-danger-subtle remove-profile" data-id="<?php echo $user_id ?>">
                                                    <i class="bi bi-trash3" data-bs-toggle="tooltip" title="Remove"></i> Remove
                                                </button>
                                            </div>
                                        </form>
                                        <h1 class="d-block offcanvas-title fw-bold text-secondary-emphasis mt-2"><?php echo $userName; ?></h1>
                                    </div>
                                </div>
                                <!-- UPDATE PASSWORD -->
                                <div class="tab-pane fade profile-change-password" id="profile-change-password">
                                    <form id="updateAccount" method="post">
                                        <input type="hidden" name="updateKey" value="<?php echo $updateKey ?>">
                                        <input type="hidden" name="updateToken" value="<?php echo $updateToken ?>">
                                        <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
                                        <div class="form-floating">
                                            <input type="password" class="form-control pass-field" name="oldpass" id="oldpass" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." placeholder="Old Password" required autocomplete="off" maxlength="20">
                                            <label for="oldpass" class="form-label">Old Password</label>
                                        </div>
                                        <div class="form-floating mt-3">
                                            <input type="password" class="form-control pass-field" name="pass" id="pass" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." placeholder="New Password" required autocomplete="off" maxlength="20">
                                            <label for="pass" class="form-label">New Password</label>
                                        </div>
                                        <div class="form-floating mt-3">
                                            <input type="password" class="form-control pass-field" name="confirm" id="confirm" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." placeholder="Confirm New Password" required autocomplete="off" maxlength="20">
                                            <label for="confirm" class="form-label">Confirm New Password</label>
                                        </div>
                                        <div class="mt-3">
                                            <input type="checkbox" class="form-check-input" id="show"> <label for="show">Show Password</label>
                                        </div>
                                        <button class="btn btn-primary mt-3 w-100" name="updateAccount" type="submit" id="save">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="card shadow-sm">
                        <div class="card-body pt-3">
                            <!-- <ul class="nav nav-underline align-items-center">
                                <li class="nav-item"><button data-bs-toggle="tab" data-bs-target="#proposal-overall" class="nav-link active">Overall</button></li>
                                <li class="nav-item"><button data-bs-toggle="tab" data-bs-target="#proposal-monthly" class="nav-link">Monthly</button></li>
                                <li class="nav-item"><button data-bs-toggle="tab" data-bs-target="#proposal-annual" class="nav-link">Annual</button></li>
                            </ul> -->
                            <h2 class="fw-semibold">Underdevelopment</h2>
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
    <!-- SIDEBAR -->
    <script src="js/sidebar.js"></script>
    <!-- TIME -->
    <script src="js/time.js"></script>
    <!-- UPDATE PROFILE -->
    <script src="js/update.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>
    <!-- CHECK CONNECTION -->
    <script src="js/checkInternetConnection.js"></script>
    <script>
        const BASE_URL = "<?php echo '/bphub'; ?>";
    </script>
    <script src="js/customLogoutBoss.js"></script>
    <script>
        $(document).ready(function() {
            const form = document.getElementById("updateAccount");
            const inputs = form.querySelectorAll("input");
            const saveBtn = document.getElementById("save");

            function checkForm() {
                let allFilled = true;

                inputs.forEach(input => {
                    if (input.value.trim() === "") {
                        allFilled = false;
                    }
                })
                saveBtn.disabled = !allFilled;
            }

            inputs.forEach(input => {
                input.addEventListener('input', checkForm);
            })

            checkForm();

            // SHOW PASSWORD
            const showChkbox = document.getElementById("show");

            showChkbox.addEventListener("click", show);

            function show() {
                var pass = document.getElementsByClassName("pass-field");
                for (i = 0; i < pass.length; i++) {
                    if (pass[i].type === "password") {
                        pass[i].type = "text";
                    } else {
                        pass[i].type = "password";
                    }
                }
            }

            // Handle file selection and display file name
            document.getElementById('fileInput').addEventListener('change', function(event) {
                const fileName = event.target.files.length > 0 ? event.target.files[0].name : 'No file chosen';
                document.querySelector('.file-name').textContent = fileName.slice(0, 15) + '...';
            });

            // Optional: Implement file removal logic
            function removeFile() {
                document.getElementById('fileInput').value = ''; // Clear file input
                document.querySelector('.file-name').textContent = 'No file chosen'; // Reset file name display
            }

            const fileInput = document.getElementById("fileInput");
            fileInput.addEventListener("change", function() {
                const uploadBtn = document.getElementById("uploadBtn");
                uploadBtn.disabled = false
            })

            $(".remove-profile").click(function(e) {
                e.preventDefault();

                var profile_id = $(this).attr('data-id');

                Swal.fire({
                    title: "Are you sure?",
                    text: "This will delete your profile picture.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Remove",
                    confirmButtonColor: "#45eb45",
                    cancelButtonText: "Cancel",
                    cancelButtonColor: "#dc3545",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "GET",
                            url: "functions/remove_profile.php",
                            data: {
                                id: profile_id
                            },
                            success: function(res) {
                                let message = (res === "ok") ? "Profile has been removed" : "Something went wrong!";
                                let icon = (res === "ok") ? "success" : "error";
                                let iconColor = (res === "ok") ? "#28a745" : "#dc3545";

                                Swal.fire({
                                    icon: icon,
                                    title: message,
                                    iconColor: iconColor,
                                    confirmButtonColor: "#45eb45",
                                    confirmButtonText: "Okay",
                                }).then(() => {
                                    window.location.reload(); // Reload the page
                                });
                            }
                        });
                    }
                });
            });
        })
    </script>
</body>

</html>