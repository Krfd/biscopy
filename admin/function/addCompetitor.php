<?php

include("../../config/conn.php");

// ADD COMPETITOR
$competitor = trim($_POST['competitor']);

$checkCompetitor = $conn->prepare("SELECT competitor FROM competitors WHERE competitor = :competitor");
$checkCompetitor->bindParam(":competitor", $competitor);
$checkCompetitor->execute();

$fetchCompetitor = $checkCompetitor->fetchAll(PDO::FETCH_OBJ);

if (count($fetchCompetitor) > 0) {
    echo 'exists';
} else {

    $insertCompe = $conn->prepare("INSERT INTO competitors (competitor, removed) VALUES (:competitor, 0)");
    $insertCompe->bindParam(":competitor", $competitor);
    $insertCompe->execute();
}
echo 'added';
