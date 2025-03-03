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
    die("Connection failed: " . $e->getMessage());
}

if (!isset($_POST['newPassword']) || !isset($_POST['confirmPassword']) || !isset($_POST['adminId']) || !isset($_POST['reset']) || !isset($_POST['changePassKey'])) {
    header("Location: ../user.php");
    exit();
}

// Update form here
$new = htmlspecialchars($_POST['newPassword']);
$confirmPassword = htmlspecialchars($_POST['confirmPassword']);
$user_id = htmlspecialchars($_POST['adminId']);
$reset = htmlspecialchars($_POST['reset']);
$changePassKey = htmlspecialchars($_POST['changePassKey']);

$changePassToken = hash_hmac('sha256', "Change password for first login of admin", $changePassKey);

try {
    if ($new != $confirmPassword) {
        echo "unmatched";
    } else {

        if (hash_equals($changePassToken, $_POST['changePassToken'])) {
            $query = $conn->prepare("SELECT pass FROM [user] WHERE user_id = :user_id");
            $query->bindParam(":user_id", $user_id);
            $query->execute();

            $hashed = $query->fetchColumn();

            $hashed_new_pass = password_hash($new, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE [user] SET pass = :pass, firstLogin = 0 WHERE user_id = :user_id");
            $update->bindParam(":pass", $hashed_new_pass);
            $update->bindParam(":user_id", $user_id);
            $update->execute();

            echo "changed";
        } else {
            echo "invalidcsrf";
        }
    }
} catch (PDOException $e) {
    echo "Error " . $e->getMessage();
}
