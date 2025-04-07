<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

// ADD COMPANY
$company = trim($_POST['addCompany'] && $_SERVER['HTTP_REFERER']);

$checkCompany = $conn->prepare("SELECT companyName FROM company WHERE companyName = :companyName");
$checkCompany->bindParam(":companyName", $company);
$checkCompany->execute();

$fetchCompanyName = $checkCompany->fetchAll(PDO::FETCH_OBJ);

if (count($fetchCompanyName) > 0) {
    echo "exists";
    exit();
} else {

    $insertCompany = $conn->prepare("INSERT INTO company (companyName, removed, def) VALUES (:companyName, 0, 0)");
    $insertCompany->bindParam(":companyName", $company);
    $insertCompany->execute();
}
echo "added";
exit();
