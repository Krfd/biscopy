<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

// RENAME BANK
$bank_id = $_POST['bankId'];
$currentBank = $_POST['bank'];

try {
    $filterBank = $conn->prepare("SELECT bankName FROM bank WHERE bankName = :bankName");
    $filterBank->bindParam(":bankName", $currentBank);
    $filterBank->execute();

    if ($filterBank->rowCount() > 0) {
        echo 'existed';
    }

    $renameBank = $conn->prepare("UPDATE bank SET bankName = :bankName WHERE id = :id");
    $renameBank->bindParam(":bankName", $currentBank);
    $renameBank->bindParam(":id", $bank_id);
    $renameBank->execute();

    echo 'updated';
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
