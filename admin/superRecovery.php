<?php

session_start();

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";

function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the error handler
set_error_handler("errorHandler");

// check connection
try {
    $conn = new PDO("sqlsrv:server=$servername;database=IAP_BPHUB;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

if (!isset($_POST['recoveryPass_id']) || !isset($_POST['username']) || !isset($_POST['name']) || !isset($_POST['q1']) || !isset($_POST['q2'])) {
    header("location: super_config.php?logout=true");
    exit();
}

// RECOVERY QUESTION DATA
$id = htmlspecialchars($_POST['recoveryPass_id']);
$username = trim(htmlspecialchars($_POST['username']));
$name = trim(htmlspecialchars($_POST['name']));
$q1 = htmlspecialchars($_POST['q1']);
$q2 = htmlspecialchars($_POST['q2']);
$recoveryPassKey = htmlspecialchars($_POST['recoveryPassKey']);

$recoveryPassToken = hash_hmac('sha256', "For recovery questions", $recoveryPassKey);

try {
    if (hash_equals($recoveryPassToken, $_POST['recoveryPassToken'])) {

        if ($username == $name) {

            $valUser = $conn->prepare("SELECT admin_id, username FROM admin_recovery WHERE admin_id = :admin_id AND username = :username");
            $valUser->bindParam(":admin_id", $id);
            $valUser->bindParam(":username", $username);
            $valUser->execute();

            $rows = $valUser->fetchAll(PDO::FETCH_OBJ);

            if (count($rows) == 1) {
                try {
                    $updateReset = $conn->prepare("UPDATE admin SET reset = 0 WHERE id = :id");
                    $updateReset->bindParam(":id", $id);
                    $updateReset->execute();

                    if ($updateReset) {
                        $updateRecovery = $conn->prepare("UPDATE admin_recovery SET q1 = :q1, q2 = :q2 WHERE admin_id = :admin_id");
                        $updateRecovery->bindParam(":q1", $q1);
                        $updateRecovery->bindParam(":q2", $q2);
                        $updateRecovery->bindParam(":admin_id", $id);
                        $updateRecovery->execute();

                        if ($updateRecovery) {
                            echo "saved";
                            exit();
                        }
                    }
                } catch (PDOException $e) {
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                }
            } else {
                try {
                    $updateReset = $conn->prepare("UPDATE admin SET reset = 0 WHERE id = :id");
                    $updateReset->bindParam(":id", $id);
                    $updateReset->execute();

                    if ($updateReset) {

                        $saveAnswers = $conn->prepare("INSERT INTO admin_recovery (admin_id, username, q1, q2) VALUES (:admin_id, :username, :q1, :q2)");
                        $saveAnswers->bindParam(":admin_id", $id);
                        $saveAnswers->bindParam(":username", $username);
                        $saveAnswers->bindParam(":q1", $q1);
                        $saveAnswers->bindParam(":q2", $q2);
                        $saveAnswers->execute();

                        if ($saveAnswers) {
                            echo "saved";
                            exit();
                        }
                    }
                } catch (PDOException $e) {
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                }
            }
        } else {
            echo "unknown";
            exit();
        }
    } else {
        echo "invalidcsrf";
    }
} catch (PDOException $e) {
    echo "Error " . $e->getMessage();
}
