<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

// ADD BANK
$bank = trim($_POST['bank']);

$checkBnk = $conn->prepare("SELECT bankName FROM bank WHERE bankName = :bank");
$checkBnk->bindParam(":bank", $bank);
$checkBnk->execute();

$fetchBankName = $checkBnk->fetchAll(PDO::FETCH_OBJ);

if (count($fetchBankName) > 0) {
    echo "exists";
    exit();
} else {

    $insertBank = $conn->prepare("INSERT INTO bank (bankName, removed, def) VALUES (:bankName, 0, 0)");
    $insertBank->bindParam(":bankName", $bank);
    $insertBank->execute();
}
echo "added";
exit();
