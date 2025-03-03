<?php

session_start();

if (!isset($_POST['viewer']) || !isset($_POST['password']) || !isset($_POST['key']) || !isset($_POST['token'])) {
    header("Location: config.php?logout=true");
}

function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the error handler
set_error_handler("errorHandler");

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$password = "SB1Admin";

try {
    $conn = new PDO("sqlsrv:server=$servername;database=IAP_BPHUB;TrustServerCertificate=true", "sa", $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

$viewer = trim(htmlspecialchars($_POST['viewer']));
$pass = trim(htmlspecialchars($_POST['password']));
$key = trim(htmlspecialchars($_POST['key']));
$token = hash_hmac('sha256', 'For login viewer', $key);
try {
    $user = $conn->prepare("SELECT user_id, rm, pass, disabled FROM [user] WHERE rm = :rm");
    $user->bindParam(":rm", $viewer);
    $user->execute();

    $row = $user->fetch(PDO::FETCH_OBJ);

    if (hash_equals($token, htmlspecialchars($_POST['token']))) {
        if ($row) {
            if (password_verify($pass, $row->pass)) {
                if ($row->disabled == 1) {
                    echo "disabled";
                    exit();
                } else {
                    if ($row->rm == $viewer) {
                        $_SESSION['id'] = $row->user_id;
                        echo "authenticate";
                        exit();
                    } else {
                        echo "invalid";
                        exit();
                    }
                }
            } else {
                echo "invalid";
                exit();
            }
        } else {
            echo "unknown";
            exit();
        }
    } else {
        echo 'csrf';
        exit();
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
}
