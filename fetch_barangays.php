<?php

include("servers/server.php");
if (isset($_GET['municipalityCode'])) {
    $municipalityCode = $_GET['municipalityCode'];

    $brgyTable = $server->prepare("SELECT Code, Name FROM PHR3 WHERE TCCode = :TCCode ORDER BY Name");
    $brgyTable->bindParam(":TCCode", $municipalityCode);
    $brgyTable->execute();
    $fetchBrgy = $brgyTable->fetchAll(PDO::FETCH_OBJ);

    $barangays = [];
    if ($fetchBrgy) {
        foreach ($fetchBrgy as $brgyName) {
            $barangays[] = [
                'Code' => $brgyName->Code,
                'Name' => $brgyName->Name
            ];
        }
    }

    echo json_encode($barangays);
}
