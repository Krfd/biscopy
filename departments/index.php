<?php

$key = bin2hex(random_bytes(128));
$token = hash_hmac('sha256', 'For login supervisor', $key);

$forgotKey = bin2hex(random_bytes(128));
$forgotToken = hash_hmac('sha256', 'For forgot password', $forgotKey);

// connection configuration

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$password = "SB1Admin";

function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the error handler
set_error_handler("errorHandler");

// check connection
try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", "sa", $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <?php include("layout/header.php") ?>
    <link rel="stylesheet" href="../lib/css/form.css" />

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

        body {
            background-color: #e4e9f7;
        }

        .container {
            background-color: #fff;
        }
    </style>
</head>

<body>
    <div class="modal fade p-4" id="forgot">
        <div class="modal-dialog" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-body p-4">
                    <h5 class="text-center fw-bold">Forgot Password</h5>
                    <form id="forgotPassword" class="mt-3 mb-0" method="post">
                        <input type="hidden" name="forgotKey" value="<?php echo $forgotKey ?>">
                        <input type="hidden" name="forgotToken" value="<?php echo $forgotToken ?>">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="forgotrm" id="forgotrm" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" placeholder="Enter username" required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                            <label for="forgotrm" class="form-label">Enter username</label>
                        </div>
                        <div class="form-floating mt-3">
                            <input type="text" name="q1" id="q1" class="form-control" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" placeholder="What is your Mother's maiden name?" required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                            <label for="q1" class="form-label">What is your Mother's maiden name?</label>
                        </div>
                        <div class="form-floating mt-3">
                            <input type="text" class="form-control" name="q2" id="q2" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" placeholder="What was the name of your first pet?" required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                            <label for="q2" class="form-label">What was the name of your first pet?</label>
                        </div>
                        <div class="form-floating mt-3">
                            <input type="text" class="form-control" name="q3" id="q3" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" placeholder="What is your favorite food?" required autocomplete="off" oninput="convertToUppercase(this)" maxlength="20">
                            <label for="q3" class="form-label">What is your favorite food?</label>
                        </div>
                        <div class="flex nowrap p-0">
                            <button type="submit" class="btn d-block mx-auto btn-link fs-6 text-decoration-none m-0 mt-3 rounded-0" id="forgotBtn">
                                <strong>Submit</strong>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container shadow rounded-1 pt-5 mt-5 mt-md-0 pb-3">
        <div class="d-flex justify-content-center align-items-center gap-3">
            <div>
                <img src="../icons/logo.jpg" style="width: 50px; height: auto" class="rounded-2" alt="">
            </div>
            <div>
                <span class="text-primary-emphasis"><strong>BPHUB</strong> | Login</span>
                <br>
                <small>"Growth Through Expansion."</small>
            </div>
        </div>
        <form class="mx-auto d-block form border-1 p-3 mt-2 rounded" id="login" method="post">
            <div class="d-block mx-auto">
                <input type="hidden" name="key" value="<?php echo $key; ?>">
                <input type="hidden" name="token" value="<?php echo $token; ?>">
                <label for="rm" class="fw-semibold ">Department <span class="text-danger">*</span></label>
                <select name="dept" id="dept" class="form-select mt-1 w-100">
                    <?php

                    $department = $conn->prepare("SELECT departments FROM dept ORDER BY departments");
                    $department->execute();

                    $fetchDept = $department->fetchAll(PDO::FETCH_OBJ);

                    if ($fetchDept) {
                        foreach ($fetchDept as $dept) {
                            echo "<option value='" . $dept->departments . "'>" . $dept->departments . "</option>";
                        }
                    }
                    ?>
                </select>
                <label for="supervisor" class="fw-semibold mt-2">Username <span class="text-danger">*</span></label>
                <input type="text" name="supervisor" class="mt-1 w-100 border rounded-sm ps-2 form-control" placeholder="Enter username" id="supervisor" pattern="[A-Za-z\s]+" title="Only letters and white spaces are allowed" maxlength="20" oninput="convertToUppercase(this)" required>
                <label for="password" class="fw-semibold mt-2">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="mt-1 w-100 border rounded-sm ps-2 form-control" placeholder="Enter password" id="password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." maxlength="20" required>
                <div class="mt-2">
                    <input type="checkbox" class="form-check-input" onclick="showPass()" id="show"> <label for="show">Show Password</label>
                </div>
                <button type="submit" name="login" id="loginButton" class="btn-primary btn text-white mx-auto d-block w-100 mt-3 py-1">Login</button>
                <div class="text-center mt-3">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#forgot" class="text-decoration-none">Forgot Password?</a>
                </div>
            </div>
        </form>
</body>
<!-- JQUERY -->
<script src="../lib/jquery/jquery-3.7.1.min.js"></script>
<!-- ALERTS -->
<script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
<!-- BOOTSTRAP -->
<script src="../lib/js/bootstrap.bundle.min.js"></script>
<script src="js/login.js"></script>
<script src="js/forgotPassword.js"></script>

<!-- TO UPPER CASE -->
<script>
    function convertToUppercase(inputField) {
        // Make sure inputField is the input element and convert its value to uppercase
        if (inputField && inputField.value) {
            inputField.value = inputField.value.toUpperCase();
        }
    }

    function showPass() {
        let pass = document.getElementById("password");
        if (pass.type === "password") {
            pass.type = "text";
        } else {
            pass.type = "password";
        }
    }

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
</script>

</html>