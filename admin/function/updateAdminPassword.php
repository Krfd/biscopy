<?php

include("../../config/conn.php");

// Update form here
$admin_id = htmlspecialchars($_POST['admin_id']);
$oldAdminPassword = htmlspecialchars($_POST['oldAdminPassword']);
$newAdminPassword = htmlspecialchars($_POST['newAdminPassword']);
$confirmAdminPassword = htmlspecialchars($_POST['confirmAdminPassword']);

$updateAdminPassKey = htmlspecialchars($_POST['newAdminPassKey']);
$updateAdminPassToken = hash_hmac('sha256', "For update admin password", $updateAdminPassKey);

try {
    if ($newAdminPassword != $confirmAdminPassword) {
        echo "unmatched";
    } else {

        if (hash_equals($updateAdminPassToken, $_POST['newAdminPassToken'])) {
            $query = $conn->prepare("SELECT pass FROM [user] WHERE user_id = :user_id");
            $query->bindParam(":user_id", $admin_id);
            $query->execute();

            $hashed = $query->fetchColumn();

            if (!password_verify($oldAdminPassword, $hashed)) {
                echo "error";
                exit();
            } else {

                $hashed_new_pass = password_hash($newAdminPassword, PASSWORD_DEFAULT);

                $update = $conn->prepare("UPDATE [user] SET pass = :pass WHERE user_id = :user_id");
                $update->bindParam(":pass", $hashed_new_pass);
                $update->bindParam(":user_id", $admin_id);
                $update->execute();

                echo "changed";
                exit();
            }
        } else {
            echo "invalidcsrf";
            exit();
        }
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "Error " . $e->getMessage();
    exit();
}
