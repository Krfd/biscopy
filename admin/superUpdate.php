<?php

include("../config/conn.php");

if (!isset($_POST['id']) || !isset($_POST['oldpass']) || !isset($_POST['pass']) || !isset($_POST['confirm'])) {
    header("location: super_config.php?logout=true");
    exit();
}

// Update form here
$user_id = htmlspecialchars($_POST['id']);
$oldpass = htmlspecialchars($_POST['oldpass']);
$pass = htmlspecialchars($_POST['pass']);
$confirm = htmlspecialchars($_POST['confirm']);

$updateKey = htmlspecialchars($_POST['updateKey']);
$updateToken = hash_hmac('sha256', "For update password", $updateKey);

try {
    if ($pass != $confirm) {
        echo "unmatched";
    } else {

        try {
            if (hash_equals($updateToken, $_POST['updateToken'])) {
                $query = $conn->prepare("SELECT password FROM admin WHERE id = :id");
                $query->bindParam(":id", $user_id);
                $query->execute();

                $fetchQuery = $query->fetchAll(PDO::FETCH_OBJ);

                foreach ($fetchQuery as $data) {
                    $password = $data->password;
                }

                if (!password_verify($oldpass, $password)) {
                    echo "invalid";
                    exit();
                } else {

                    $hashed_new_pass = password_hash($pass, PASSWORD_DEFAULT);

                    $update = $conn->prepare("UPDATE admin SET password = :password WHERE id = :id");
                    $update->bindParam(":password", $hashed_new_pass);
                    $update->bindParam(":id", $user_id);
                    $update->execute();

                    echo "success";
                    exit();
                }
            } else {
                echo "invalidcsrf";
                exit();
            }
        } catch (PDOException $e) {
            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        }
    }
} catch (PDOException $e) {
    echo "Error " . $e->getMessage();
    exit();
}
