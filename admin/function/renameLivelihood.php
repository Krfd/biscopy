<?php

include("../../config/conn.php");

// RENAME TELCO
$livelihoodId = $_POST['livelihoodId'];
$currentLivelihood = $_POST['livelihood'];

try {
    $filterLivelihood = $conn->prepare("SELECT livelihood FROM livelihood WHERE livelihood = :livelihood");
    $filterLivelihood->bindParam(":livelihood", $currentLivelihood);
    $filterLivelihood->execute();

    if ($filterLivelihood->rowCount() > 0) {
        echo 'existed';
        exit();
    }

    $renameLivelihood = $conn->prepare("UPDATE livelihood SET livelihood = :livelihood WHERE id = :id");
    $renameLivelihood->bindParam(":livelihood", $currentLivelihood);
    $renameLivelihood->bindParam(":id", $livelihoodId);
    $renameLivelihood->execute();

    echo 'updated';
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
