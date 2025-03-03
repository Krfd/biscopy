<?php
include("servers/server.php");
if (isset($_GET['provinceCode'])) {
    $provinceCode = $_GET['provinceCode'];

    $mncTable = $server->prepare("SELECT Code, Name FROM PHR2 WHERE PRVCode = :PRVCode ORDER BY Name");
    $mncTable->bindParam(":PRVCode", $provinceCode);
    $mncTable->execute();
    $fetchMnc = $mncTable->fetchAll(PDO::FETCH_OBJ);

    $municipalities = [];
    if ($fetchMnc) {
        foreach ($fetchMnc as $mncplty) {
            $municipalities[] = [
                'Code' => $mncplty->Code,
                'Name' => $mncplty->Name
            ];
        }
    }

    echo json_encode($municipalities);
}
