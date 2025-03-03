<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

// ADD REGION
$user_region = trim($_POST['region']);

$checkRegion = $conn->prepare("SELECT region FROM regionlist WHERE region = :region");
$checkRegion->bindParam(":region", $user_region);
$checkRegion->execute();

$fetchRegion = $checkRegion->fetchAll(PDO::FETCH_OBJ);

if (count($fetchRegion) > 0) {
    echo "exists";
} else {
    $insertRegion = $conn->prepare("INSERT INTO regionlist (region, removed) VALUES (:region, 0)");
    $insertRegion->bindParam(":region", $user_region);
    $insertRegion->execute();

    echo "added";
}
