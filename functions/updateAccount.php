<?php

session_start();

$servername = "192.168.101.68";
$db = "BPHUB_TEST";
$username = "sa";
$password = "SB1Admin";

// check connection
try {
    $conn = new PDO("sqlsrv:server=$servername;database=BPHUB_TEST;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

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

                echo "success";
            }
        } else {
            echo "invalidcsrf";
        }
    }
} catch (PDOException $e) {
    echo "Error " . $e->getMessage();
}
