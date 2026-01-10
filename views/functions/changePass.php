<?php

include("../../config/conn.php");

if (!isset($_POST['new']) || !isset($_POST['confirmPassword']) || !isset($_POST['changePass_id']) || !isset($_POST['reset']) || !isset($_POST['changePassKey'])) {
    header("Location: config.php?logout=true");
    exit();
}

// Update form here
$new = htmlspecialchars($_POST['new']);
$confirmPassword = htmlspecialchars($_POST['confirmPassword']);
$user_id = htmlspecialchars($_POST['changePass_id']);
$reset = htmlspecialchars($_POST['reset']);
$changePassKey = htmlspecialchars($_POST['changePassKey']);

$changePassToken = hash_hmac('sha256', "For first login", $changePassKey);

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
