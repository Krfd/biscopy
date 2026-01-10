<?php

include("../config/conn.php");

if (!isset($_POST['recoveryPass_id']) || !isset($_POST['username']) || !isset($_POST['name']) || !isset($_POST['q1']) || !isset($_POST['q2'])) {
    header("location: super_config.php?logout=true");
    exit();
}

// RECOVERY QUESTION DATA
$id = htmlspecialchars($_POST['recoveryPass_id']);
$username = trim(htmlspecialchars($_POST['username']));
$name = trim(htmlspecialchars($_POST['name']));
$q1 = htmlspecialchars($_POST['q1']);
$q2 = htmlspecialchars($_POST['q2']);
$recoveryPassKey = htmlspecialchars($_POST['recoveryPassKey']);

$recoveryPassToken = hash_hmac('sha256', "For recovery questions", $recoveryPassKey);

try {
    if (hash_equals($recoveryPassToken, $_POST['recoveryPassToken'])) {

        if ($username == $name) {

            $valUser = $conn->prepare("SELECT id, username FROM admin WHERE id = :id AND username = :username");
            $valUser->bindParam(":id", $id);
            $valUser->bindParam(":username", $username);
            $valUser->execute();

            $rows = $valUser->fetchAll(PDO::FETCH_OBJ);

            if (count($rows) == 1) {
                try {
                    $updateReset = $conn->prepare("UPDATE admin SET reset = 0, q1 = :q1, q2 = :q2 WHERE id = :id");
                    $updateReset->bindParam(":q1", $q1);
                    $updateReset->bindParam(":q2", $q2);
                    $updateReset->bindParam(":id", $id);
                    $updateReset->execute();

                    echo "saved";
                    exit();
                } catch (PDOException $e) {
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                }
            } else {
                try {
                    $updateReset = $conn->prepare("UPDATE admin SET reset = 0, q1 = :q1, q2 = :q2 WHERE id = :id");
                    $updateReset->bindParam(":q1", $q1);
                    $updateReset->bindParam(":q2", $q2);
                    $updateReset->bindParam(":id", $id);
                    $updateReset->execute();

                    echo "saved";
                    exit();
                } catch (PDOException $e) {
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                }
            }
        } else {
            echo "unknown";
            exit();
        }
    } else {
        echo "invalidcsrf";
    }
} catch (PDOException $e) {
    echo "Error " . $e->getMessage();
}
