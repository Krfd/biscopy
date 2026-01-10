<?php

include("../../config/conn.php");

// RENAME COMPETITOR
$competitorId = $_POST['competitorId'];
$currentCompetitor = $_POST['competitor'];

try {
    $filterCompetitor = $conn->prepare("SELECT competitor FROM competitors WHERE competitor = :competitor");
    $filterCompetitor->bindParam(":competitor", $currentCompetitor);
    $filterCompetitor->execute();

    if ($filterCompetitor->rowCount() > 0) {
        echo 'existed';
        exit();
    }

    $renameCompetitor = $conn->prepare("UPDATE competitors SET competitor = :competitor WHERE id = :id");
    $renameCompetitor->bindParam(":competitor", $currentCompetitor);
    $renameCompetitor->bindParam(":id", $competitorId);
    $renameCompetitor->execute();

    echo 'updated';
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
