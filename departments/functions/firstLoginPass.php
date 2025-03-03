<?php

session_start();

function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the error handler
set_error_handler("errorHandler");

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);
try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

if (!isset($_POST['newPassword']) || !isset($_POST['confirmPassword']) || !isset($_POST['svId']) || !isset($_POST['changePassKey']) || !isset($_POST['changePassToken'])) {
    header("Location: config.php?logout=true");
}

// Update form here
$new = htmlspecialchars($_POST['newPassword']);
$confirmPassword = htmlspecialchars($_POST['confirmPassword']);
$svId = htmlspecialchars($_POST['svId']);
$changePassKey = htmlspecialchars($_POST['changePassKey']);

$changePassToken = hash_hmac('sha256', "For first login", $changePassKey);

try {
    if ($new != $confirmPassword) {
        echo "unmatched";
    } else {
        try {
            if (hash_equals($changePassToken, $_POST['changePassToken'])) {
                $query = $conn->prepare("SELECT pass FROM [user] WHERE user_id = :user_id");
                $query->bindParam(":user_id", $svId);
                $query->execute();

                $hashed = $query->fetchColumn();

                $hashed_new_pass = password_hash($new, PASSWORD_DEFAULT);

                $update = $conn->prepare("UPDATE [user] SET pass = :pass, firstLogin = 0 WHERE user_id = :user_id");
                $update->bindParam(":pass", $hashed_new_pass);
                $update->bindParam(":user_id", $svId);
                $update->execute();

                echo "changed";
                exit();
            } else {
                echo "csrf";
                exit();
            }
        } catch (PDOException $e) {
            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
            echo "Error " . $e->getMessage();
            exit();
        }
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "Error " . $e->getMessage();
    exit();
}
