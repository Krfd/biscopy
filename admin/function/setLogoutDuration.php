<?php

include("../../config/conn.php");

// ADD DURATION
$duration = trim($_POST['duration']);

try {
    $checkDuration = $conn->prepare("SELECT logoutDuration FROM autoLogout");
    $checkDuration->execute();

    $fetchDuration = $checkDuration->fetchAll(PDO::FETCH_OBJ);

    if (count($fetchDuration) > 0) {
        $updateDuration = $conn->prepare("UPDATE autoLogout SET logoutDuration = :logoutDuration");
        $updateDuration->bindParam(":logoutDuration", $duration);
        $updateDuration->execute();

        echo "updated";
    } else {
        $insertDept = $conn->prepare("INSERT INTO autoLogout (logoutDuration) VALUES (:logoutDuration)");
        $insertDept->bindParam(":logoutDuration", $duration);
        $insertDept->execute();

        echo "added";
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
