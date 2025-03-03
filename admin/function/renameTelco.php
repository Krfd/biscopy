<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

// RENAME TELCO
$telco_id = $_POST['telcoId'];
$currentTelco = $_POST['telco'];

try {
    $filterTelco = $conn->prepare("SELECT telco FROM telco WHERE telco = :telco");
    $filterTelco->bindParam(":telco", $currentTelco);
    $filterTelco->execute();

    if ($filterTelco->rowCount() > 0) {
        echo 'existed';
    }

    $renameTelco = $conn->prepare("UPDATE telco SET telco = :telco WHERE id = :id");
    $renameTelco->bindParam(":telco", $currentTelco);
    $renameTelco->bindParam(":id", $telco_id);
    $renameTelco->execute();

    echo 'updated';
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
