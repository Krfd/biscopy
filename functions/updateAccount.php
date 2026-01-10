<?php

include("../config/conn.php");
include("functions/activityLog.php");
$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
$deviceInfo = $hostname;

// Update form here
$user_id = $_POST['user_id'];
$oldpass = $_POST['oldpass'];
$pass = $_POST['pass'];
$confirm = $_POST['confirm'];

$updateKey = htmlspecialchars($_POST['updateKey']);
$updateToken = hash_hmac('sha256', "For update", $updateKey);

try {
    if ($pass != $confirm) {
        echo "unmatched";
    } else {

        if (hash_equals($updateToken, $_POST['updateToken'])) {
            $query = $conn->prepare("SELECT pass FROM [user] WHERE user_id = :user_id");
            $query->bindParam(":user_id", $user_id);
            $query->execute();

            $hashed = $query->fetchColumn();

            if (!password_verify($oldpass, $hashed)) {
                echo "error";
            } else {

                $hashed_new_pass = password_hash($pass, PASSWORD_DEFAULT);

                $update = $conn->prepare("UPDATE [user] SET pass = :pass WHERE user_id = :user_id");
                $update->bindParam(":pass", $hashed_new_pass);
                $update->bindParam(":user_id", $user_id);
                $update->execute();

                actLog($deviceInfo, $userName, 'PASSWORD UPDATED');
                echo "success";
            }
        } else {
            echo "invalidcsrf";
        }
    }
} catch (PDOException $e) {
    echo "Error " . $e->getMessage();
}
