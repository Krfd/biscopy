<?php

session_start();

// connection configuration

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";

// check connection
try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

if (!isset($_POST['new']) || !isset($_POST['confirmPassword']) || !isset($_POST['changePass_id']) || !isset($_POST['reset']) || !isset($_POST['changePassKey'])) {
    header("Location: ../user.php");
    exit();
}

// Update form here
$new = htmlspecialchars($_POST['new']);
$confirmPassword = htmlspecialchars($_POST['confirmPassword']);
$user_id = htmlspecialchars($_POST['changePass_id']);
$reset = htmlspecialchars($_POST['reset']);
$changePassKey = htmlspecialchars($_POST['changePassKey']);

$changePassToken = hash_hmac('sha256', "For first login of super admin", $changePassKey);

try {
    if ($new != $confirmPassword) {
        echo "unmatched";
    } else {

        if (hash_equals($changePassToken, $_POST['changePassToken'])) {
            $query = $conn->prepare("SELECT password FROM admin WHERE id = :id");
            $query->bindParam(":id", $user_id);
            $query->execute();

            $hashed = $query->fetchColumn();

            $hashed_new_pass = password_hash($new, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE admin SET password = :password, firstLogin = 0 WHERE id = :id");
            $update->bindParam(":password", $hashed_new_pass);
            $update->bindParam(":id", $user_id);
            $update->execute();

            echo "changed";
        } else {
            echo "invalidcsrf";
        }
    }
} catch (PDOException $e) {
    echo "Error " . $e->getMessage();
}
