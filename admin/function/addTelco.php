<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

// ADD TELCO
$telco = trim($_POST['telco']);

$checkTelco = $conn->prepare("SELECT telco FROM telco WHERE telco = :telco");
$checkTelco->bindParam(":telco", $telco);
$checkTelco->execute();

$fetchTelcoName = $checkTelco->fetchAll(PDO::FETCH_OBJ);

if (count($fetchTelcoName) > 0) {
    echo 'exists';
} else {

    $insertBank = $conn->prepare("INSERT INTO telco (telco, removed, def) VALUES (:telco, 0, 0)");
    $insertBank->bindParam(":telco", $telco);
    $insertBank->execute();
}
echo 'added';
