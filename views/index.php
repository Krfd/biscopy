<?php

$key = bin2hex(random_bytes(128));
$token = hash_hmac('sha256', 'For login viewer', $key);

$forgotKey = bin2hex(random_bytes(128));
$forgotToken = hash_hmac('sha256', 'For forgot password', $forgotKey);

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";

function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

set_error_handler("errorHandler");

try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password);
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
    <div class="container shadow rounded-1 pt-5 mt-5 mt-lg-0 pb-3">
        <div class="d-flex justify-content-center align-items-center gap-3">
            <div>
                <img src="../icons/logo.jpg" style="width: 50px; height: auto" class="rounded-2" alt="">
            </div>
            <div>
                <span class="text-primary-emphasis"><strong>BPHUB</strong> | Login</span>
                <br>
                <small><i>"Growth Through Expansion."</i></small>
            </div>
        </div>
        <form class="mx-auto d-block form border-1 p-3 mt-2 rounded" id="login" method="post">
            <div class="d-block mx-auto">
                <input type="hidden" name="key" value="<?php echo $key; ?>">
                <input type="hidden" name="token" value="<?php echo $token; ?>">
                <label for="rm" class="fw-semibold ">Username <span class="text-danger">*</span></label>
                <select name="viewer" id="viewer" class="form-select mt-1 w-100">
                    <?php

                    $viewers = $conn->prepare("SELECT rm FROM [user] WHERE region = 'HEAD OFFICE' AND admin = 0");
                    $viewers->execute();

                    $fetchViewer = $viewers->fetchAll(PDO::FETCH_OBJ);

                    if ($fetchViewer) {
                        foreach ($fetchViewer as $viewer) {
                            echo "<option value='" . $viewer->rm . "'>" . $viewer->rm . "</option>";
                        }
                    } else {
                        echo '<option selected disabled>No user</option>';
                    }

                    ?>
                </select>
                <label for="password" class="fw-semibold mt-2">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="mt-1 w-100 border rounded-sm ps-2 form-control" placeholder="Enter password" id="password" pattern="(?=.*[A-Z])[A-Za-z]{7,}" title="Password must be at least 7 characters long, contain at least one capital letter, and no special characters." maxlength="20" required>
                <div class="mt-2">
                    <input type="checkbox" class="form-check-input" onclick="showPass()" id="show"> <label for="show">Show Password</label>
                </div>
                <button type="submit" name="login" id="loginButton" class="btn-primary btn text-white mx-auto d-block w-100 mt-3 py-1">Login</button>
                <div class="text-center mt-3">
                    <a href="#" id="forgot" class="text-decoration-none">Forgot Password?</a>
                </div>
            </div>
        </form>
    </div>
</body>
<!-- JQUERY -->
<script src="../lib/jquery/jquery-3.7.1.min.js"></script>
<!-- ALERTS -->
<script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
<!-- BOOTSTRAP -->
<script src="../lib/js/bootstrap.bundle.min.js"></script>
<!-- LOGIN -->
<script src="js/login.js"></script>
<!-- PROMPT FOR PASSWORD RECOVERY -->
<script src="./../script/promptPassword.js"></script>

<script>
    // ADJUST TARGET DATE ON LOAD
    // document.addEventListener('DOMContentLoaded', function() {
    //     fetch('../api/extendTargetDate.php', {
    //             method: "GET",
    //             headers: {
    //                 "Content-Type": "application/json"
    //             }
    //         })
    //         .then(response => response.json())
    //         .then(result => {
    //             if (result.success && result.results) {
    //                 console.log("Target dates updated: \n", result.results);
    //             } else {
    //                 console.error("Error in the response:", result.message || "Unknown error");
    //             }
    //         })
    //         .catch(err => {
    //             console.error("Error updating target dates:", err);
    //         });
    // });
</script>

</html>