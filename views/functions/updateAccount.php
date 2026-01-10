<?php

include("../../config/conn.php");

// Update form here
$user_id = htmlspecialchars($_POST['user_id']);
$oldpass = htmlspecialchars($_POST['oldpass']);
$pass = htmlspecialchars($_POST['pass']);
$confirm = htmlspecialchars($_POST['confirm']);

$updateKey = htmlspecialchars($_POST['updateKey']);
$updateToken = hash_hmac('sha256', "For update", $updateKey);

try {
    if ($pass != $confirm) {
        echo "unmatched";
        exit();
    } else {

        if (hash_equals($updateToken, $_POST['updateToken'])) {
            $query = $conn->prepare("SELECT pass FROM [user] WHERE user_id = :user_id");
            $query->bindParam(":user_id", $user_id);
            $query->execute();

            $hashed = $query->fetchColumn();

            if (!password_verify($oldpass, $hashed)) {
                echo "error";
                exit();
            } else {

                $hashed_new_pass = password_hash($pass, PASSWORD_DEFAULT);

                $update = $conn->prepare("UPDATE [user] SET pass = :pass WHERE user_id = :user_id");
                $update->bindParam(":pass", $hashed_new_pass);
                $update->bindParam(":user_id", $user_id);
                $update->execute();

                echo "success";
                exit();
            }
        } else {
            echo "csrf";
            exit();
        }
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo $e->getMessage();
    exit();
}
