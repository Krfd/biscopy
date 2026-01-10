<?php

include("../../config/conn.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

try {
    // Step 1: Get all regions from the regionlist
    $regionLists = $conn->prepare("SELECT region FROM regionlist ORDER BY region");
    $regionLists->execute();
    $fetchRegions = $regionLists->fetchAll(PDO::FETCH_OBJ);
    $regionsArray = [];
    $excludedRegions = [];
    $checkNotResigned = $conn->prepare("SELECT DISTINCT region FROM [user] WHERE resigned = 0");
    $checkNotResigned->execute();
    $fetchNotResignedRegions = $checkNotResigned->fetchAll(PDO::FETCH_OBJ);

    // Add regions with resigned = 0 to the exclusion list
    foreach ($fetchNotResignedRegions as $notResignedRegion) {
        $excludedRegions[] = $notResignedRegion->region;

        try {
            $excludedClusters = $conn->prepare("SELECT region FROM [user] WHERE region = :region AND resigned = 1");
            $excludedClusters->bindParam("region", $notResignedRegion->region);
            $excludedClusters->execute();

            $fetchExcludedClusters = $excludedClusters->fetchAll(PDO::FETCH_OBJ);

            foreach ($fetchExcludedClusters as $excluded) {
                $excludedRegions[] = $excluded->region;
            }
        } catch (PDOException $e) {
            errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
            echo json_encode(["error" => "Error occurred: " . $e->getMessage()]);
        }
    }

    // echo json_encode($excludedRegions);
    $excludedRegions = array_unique($excludedRegions);

    // Step 5: Now, include all regions from regionlist that are not in the excluded list
    foreach ($fetchRegions as $region) {
        // if (!in_array($region->region, $excludedRegions) && !in_array($region->region, $regionsArray)) {
        if (!in_array($region->region, $excludedRegions)) {
            $regionsArray[] = $region->region;
        }
    }
    echo json_encode($regionsArray);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode(["error" => "Error occurred: " . $e->getMessage()]);
}
