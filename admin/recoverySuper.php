<?php

include("config.php");

// RECOVERY QUESTION DATA
$user_id = htmlspecialchars($_POST['recoveryPass_id']);
$username = htmlspecialchars($_POST['username']);
$pet = htmlspecialchars($_POST['pet']);
$place = htmlspecialchars($_POST['place']);
$recoveryPassKey = htmlspecialchars($_POST['recoveryPassKey']);

$recoveryPassToken = hash_hmac('sha256', "For recovery questions", $recoveryPassKey);

try {
    if (hash_equals($recoveryPassToken, $_POST['recoveryPassToken'])) {

        $updateReset = $conn->prepare("UPDATE [user] SET reset = 0 WHERE user_id = :user_id");
        $updateReset->bindParam("user_id", $user_id);
        $updateReset->execute();

        $saveAnswers = $conn->prepare("INSERT INTO questions (user_id, name, q1, q2, q3) VALUES (:user_id, :name, :q1, :q2, :q3)");
        $saveAnswers->bindParam(":user_id", $user_id);
        $saveAnswers->bindParam(":name", $name);
        $saveAnswers->bindParam(":q1", $maiden);
        $saveAnswers->bindParam(":q2", $pet);
        $saveAnswers->bindParam(":q3", $food);
        $saveAnswers->execute();

        if ($saveAnswers) {
            echo "saved";
        }
    } else {
        echo "invalidcsrf";
    }
} catch (PDOException $e) {
    echo "Error " . $e->getMessage();
}
