<?php

include("config.php");

// RECOVERY QUESTION DATA
$id = htmlspecialchars($_POST['user_id']);
$name = trim(htmlspecialchars($_POST['name']));
$q1 = trim(htmlspecialchars($_POST['q1']));
$q2 = trim(htmlspecialchars($_POST['q2']));
$q3 = trim(htmlspecialchars($_POST['q3']));
$recoveryPassKey = htmlspecialchars($_POST['recoveryPassKey']);

$recoveryPassToken = hash_hmac('sha256', "For recovery questions", $recoveryPassKey);

try {
    if (hash_equals($recoveryPassToken, $_POST['recoveryPassToken'])) {

        $valUser = $conn->prepare("SELECT user_id, name FROM questions WHERE user_id = :user_id AND name = :name");
        $valUser->bindParam(":user_id", $user_id);
        $valUser->bindParam(":name", $name);
        $valUser->execute();

        $rows = $valUser->fetchAll(PDO::FETCH_OBJ);

        if (count($rows) == 1) {

            try {

                $updateReset = $conn->prepare("UPDATE [user] SET reset = 0 WHERE user_id = :user_id");
                $updateReset->bindParam(":user_id", $user_id);
                $updateReset->execute();

                if ($updateReset) {
                    $updateRecovery = $conn->prepare("UPDATE questions SET q1 = :q1, q2 = :q2, q3 = :q3 WHERE user_id = :user_id");
                    $updateRecovery->bindParam(":q1", $q1);
                    $updateRecovery->bindParam(":q2", $q2);
                    $updateRecovery->bindParam(":q3", $q3);
                    $updateRecovery->bindParam(":user_id", $id);
                    $updateRecovery->execute();

                    if ($updateRecovery) {
                        echo "saved";
                        exit();
                    }
                }
            } catch (PDOException $e) {
                errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                exit();
            }
        } else {
            try {
                $updateReset = $conn->prepare("UPDATE [user] SET reset = 0 WHERE user_id = :user_id");
                $updateReset->bindParam(":user_id", $id);
                $updateReset->execute();

                if ($updateReset) {
                    $saveAnswers = $conn->prepare("INSERT INTO questions (user_id, name, q1, q2, q3) VALUES (:user_id, :name, :q1, :q2, :q3)");
                    $saveAnswers->bindParam(":user_id", $id);
                    $saveAnswers->bindParam(":name", $name);
                    $saveAnswers->bindParam(":q1", $q1);
                    $saveAnswers->bindParam(":q2", $q2);
                    $saveAnswers->bindParam(":q3", $q3);
                    $saveAnswers->execute();

                    if ($saveAnswers) {
                        echo "saved";
                        exit();
                    }
                }
            } catch (PDOException $e) {
                errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                exit();
            }
        }
    } else {
        echo "invalidcsrf";
        exit();
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "Error " . $e->getMessage();
    exit();
}
