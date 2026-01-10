<?php

include("../config/conn.php");

if (!isset($_POST['newPassword']) || !isset($_POST['confirmPassword']) || !isset($_POST['adminId']) || !isset($_POST['changePassKey'])) {
    header("Location: ../user.php");
    exit();
}

// Update form here
$new = htmlspecialchars($_POST['newPassword']);
$confirmPassword = htmlspecialchars($_POST['confirmPassword']);
$user_id = htmlspecialchars($_POST['adminId']);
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
            exit;
        } else {
            echo "invalidcsrf";
            exit;
        }
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "Error " . $e->getMessage();
}
