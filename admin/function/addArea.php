<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

// ADD LOT AND FLOOR AREA
$lot = $_POST['lot'];
$frontage = $_POST['frontage'];
$region = $_POST['region'];

$checkArea = $conn->prepare("SELECT region FROM area WHERE region = :region");
$checkArea->bindParam(":region", $region);
$checkArea->execute();

$fetchArea = $checkArea->fetchAll(PDO::FETCH_OBJ);

if (count($fetchArea) >= 1) {
    $updateArea = $conn->prepare("UPDATE area SET lot = :lot, frontage = :frontage, removed = 0 WHERE region = :region");
    $updateArea->bindParam(":lot", $lot);
    $updateArea->bindParam(":frontage", $frontage);
    $updateArea->bindParam(":region", $region);
    $updateArea->execute();

    echo "updated";
} else {
    $insertArea = $conn->prepare("INSERT INTO area (lot, frontage, region, removed) VALUES (:lot, :frontage, :region, 0)");
    $insertArea->bindParam(":lot", $lot);
    $insertArea->bindParam(":frontage", $frontage);
    $insertArea->bindParam(":region", $region);
    $insertArea->execute();

    echo "added";
}
