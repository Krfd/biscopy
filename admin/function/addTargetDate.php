<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

// ADD TARGET MONTH
$month = $_POST['month'];

$currentMonth = date("F");
$currentYear = date("Y");

$newDate = strtotime("+" . $month . " months");

$newMonth = date("F", $newDate);
$newYear = date("Y", $newDate);

$region = $_POST['region'];

$checkTarget = $conn->prepare("SELECT region FROM target_date WHERE region = :region");
$checkTarget->bindParam(":region", $region);
$checkTarget->execute();

$fetchTarget = $checkTarget->fetchAll(PDO::FETCH_OBJ);

if (count($fetchTarget) >= 1) {
    $updateTarget = $conn->prepare("UPDATE target_date SET month_num = :month_num, target_month = :target_month, target_year = :target_year, removed = 0 WHERE region = :region");
    $updateTarget->bindParam(":month_num", $month);
    $updateTarget->bindParam(":target_month", $newMonth);
    $updateTarget->bindParam(":target_year", $newYear);
    $updateTarget->bindParam(":region", $region);
    $updateTarget->execute();

    echo "updated";
} else {
    // Insert a new record with the calculated target_month
    $insertTarget = $conn->prepare("INSERT INTO target_date (month_num, target_month, target_year, region, removed) VALUES (:month_num, :target_month, :target_year, :region, 0)");
    $insertTarget->bindParam(":month_num", $month);
    $insertTarget->bindParam(":target_month", $newMonth);
    $insertTarget->bindParam(":target_year", $newYear);
    $insertTarget->bindParam(":region", $region);
    $insertTarget->execute();

    echo "added";
}
