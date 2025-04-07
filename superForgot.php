<?php

session_start();

$servername = "192.168.101.68";
$db = "BPHUB_TEST";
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

if (!isset($_POST['forgotusername']) || !isset($_POST['q1']) || !isset($_POST['q2'])) {
    header("Location: user.php");
    exit();
}

$forgotusername = htmlspecialchars($_POST['forgotusername']);
$q1 = htmlspecialchars($_POST['q1']);
$q2 = htmlspecialchars($_POST['q2']);

$superForgotKey = htmlspecialchars($_POST['forgotKey']);
$superForgotToken = hash_hmac('sha256', 'For super forgot password', $superForgotKey);

try {
    if (hash_equals($superForgotToken, $_POST['forgotToken'])) {

        $validate = $conn->prepare("SELECT id, username FROM admin WHERE username = :username");
        $validate->bindParam(":username", $forgotusername);
        $validate->execute();

        $rows = $validate->fetchAll(PDO::FETCH_OBJ);

        if ($rows) {
            try {
                foreach ($rows as $row) {
                    $user_id = $row->id;
                    $username = $row->username;

                    $fetchUser = $conn->prepare("SELECT admin_id, username, q1, q2 FROM admin_recovery WHERE admin_id = :admin_id AND username = :username AND q1 = :q1 AND q2 = :q2");
                    $fetchUser->bindParam(":admin_id", $user_id);
                    $fetchUser->bindParam(":username", $username);
                    $fetchUser->bindParam(":q1", $q1);
                    $fetchUser->bindParam(":q2", $q2);
                    $fetchUser->execute();

                    $updateLoginStatus = $conn->prepare("UPDATE admin SET firstLogin = 1 WHERE id = :id");
                    $updateLoginStatus->bindParam(":id", $user_id);
                    $updateLoginStatus->execute();

                    $loginStatus = $fetchUser->fetchAll(PDO::FETCH_OBJ);

                    if (count($loginStatus) == 1) {
                        $_SESSION['id'] = $user_id;
                        echo "yes";
                        exit();
                    } else {
                        echo "unknown";
                        exit();
                    }
                }
            } catch (PDOException $e) {
                errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                echo $e->getMessage();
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
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo $error->getMessage();
}
