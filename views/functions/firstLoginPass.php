<?php

include("../../config/conn.php");

if (!isset($_POST['newPassword']) || !isset($_POST['confirmPassword']) || !isset($_POST['viewerId']) || !isset($_POST['changePassKey']) || !isset($_POST['changePassToken'])) {
    header("Location: config.php?logout=true");
    exit();
}

// Update form here
$new = htmlspecialchars($_POST['newPassword']);
$confirmPassword = htmlspecialchars($_POST['confirmPassword']);
$viewerId = htmlspecialchars($_POST['viewerId']);
$changePassKey = htmlspecialchars($_POST['changePassKey']);

$changePassToken = hash_hmac('sha256', "For first login", $changePassKey);

try {
    if ($new != $confirmPassword) {
        echo "unmatched";
    } else {

        if (hash_equals($changePassToken, $_POST['changePassToken'])) {
            $query = $conn->prepare("SELECT pass FROM [user] WHERE user_id = :user_id");
            $query->bindParam(":user_id", $viewerId);
            $query->execute();

            $hashed = $query->fetchColumn();

            $hashed_new_pass = password_hash($new, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE [user] SET pass = :pass, firstLogin = 0 WHERE user_id = :user_id");
            $update->bindParam(":pass", $hashed_new_pass);
            $update->bindParam(":user_id", $viewerId);
            $update->execute();

            echo "changed";
        } else {
            echo "csrf";
        }
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "Error " . $e->getMessage();
    exit();
}
