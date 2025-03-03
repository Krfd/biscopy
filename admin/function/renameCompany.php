<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

// RENAME COMPANY
$company_id = $_POST['companyId'];
$currentCompany = trim($_POST['company']);

try {
    $filterCompany = $conn->prepare("SELECT companyName FROM company WHERE companyName = :companyName");
    $filterCompany->bindParam(":companyName", $currentCompany);
    $filterCompany->execute();

    if ($filterCompany->rowCount() > 0) {
        echo 'existed';
    }

    $renameCompany = $conn->prepare("UPDATE company SET companyName = :companyName WHERE company_id = :company_id");
    $renameCompany->bindParam(":companyName", $currentCompany);
    $renameCompany->bindParam(":company_id", $company_id);
    $renameCompany->execute();

    echo "updated";
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
