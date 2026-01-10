<?php

session_start();

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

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
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

if (!isset($_POST['forgotrm']) || !isset($_POST['q1']) || !isset($_POST['q2']) || !isset($_POST['q3'])) {
    header("Location: config.php?logout=true");
    exit();
}

$forgotrm = trim($_POST['forgotrm']);
$q1 = trim($_POST['q1']);
$q2 = trim($_POST['q2']);
$q3 = trim($_POST['q3']);

$forgotKey = htmlspecialchars($_POST['forgotKey']);
$forgotToken = hash_hmac('sha256', 'For forgot password', $forgotKey);

try {
    if (hash_equals($forgotToken, $_POST['forgotToken'])) {

        $validate = $conn->prepare("SELECT user_id, rm, admin, disabled FROM [user] WHERE rm = :rm");
        $validate->bindParam(":rm", $forgotrm);
        $validate->execute();

        $fetch = $validate->fetchAll(PDO::FETCH_OBJ);

        if (count($fetch) == 1) {
            try {
                foreach ($fetch as $val) {
                    $user_id = $val->user_id;
                    $admin = $val->admin;
                    $disabled = $val->disabled;

                    if ($disabled == 1) {
                        echo "disabled";
                        exit();
                    }

                    $fetchUser = $conn->prepare("SELECT user_id, q1, q2, q3 FROM [user] WHERE user_id = :user_id AND rm = :rm AND q1 = :q1 AND q2 = :q2 AND q3 = :q3");
                    $fetchUser->bindParam(":user_id", $user_id);
                    $fetchUser->bindParam(":rm", $forgotrm);
                    $fetchUser->bindParam(":q1", $q1);
                    $fetchUser->bindParam(":q2", $q2);
                    $fetchUser->bindParam(":q3", $q3);
                    $fetchUser->execute();

                    $fetchPerson = $fetchUser->fetchAll(PDO::FETCH_OBJ);

                    $updateLoginStatus = $conn->prepare("UPDATE [user] SET firstLogin = 1 WHERE user_id = :user_id");
                    $updateLoginStatus->bindParam(":user_id", $user_id);
                    $updateLoginStatus->execute();

                    if (count($fetchPerson) == 1) {
                        $_SESSION['id'] = $user_id;
                        if ($admin != 1) {
                            echo "user";
                            exit();
                        } else {
                            echo "admin";
                            exit();
                        }
                    } else {
                        echo "unknown";
                        exit();
                    }
                }
            } catch (PDOException $e) {
                errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                echo "unrecognized";
                exit();
            }
        } else {
            echo "invalid";
            exit();
        }
    } else {
        echo "csrf";
        exit();
    }
} catch (PDOException $error) {
    errorHandler(E_WARNING, $error->getMessage(), $error->getFile(), $error->getLine());
    echo "error:" . $error->getMessage();
    exit();
}
