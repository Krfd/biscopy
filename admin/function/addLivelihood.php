<?php

include("../../config/conn.php");

// ADD TELCO
$livelihood = trim($_POST['livelihood']);
// $category = trim($_POST['category']);

try {

    $checkLivelihood = $conn->prepare("SELECT livelihood FROM livelihood WHERE livelihood = :livelihood");
    $checkLivelihood->bindParam(":livelihood", $livelihood);
    $checkLivelihood->execute();

    $fetchLivelihood = $checkLivelihood->fetchAll(PDO::FETCH_OBJ);

    if (count($fetchLivelihood) > 0) {
        echo 'exists';
    } else {
        $insertLivelihood = $conn->prepare("INSERT INTO livelihood (livelihood, removed) VALUES (:livelihood, 0)");
        $insertLivelihood->bindParam(":livelihood", $livelihood);
        $insertLivelihood->execute();
    }
    echo 'added';
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo "error";
}
