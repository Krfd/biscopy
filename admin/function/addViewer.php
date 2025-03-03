<?php

include("config.php");

if (!isset($_POST['viewer']) || !isset($_POST['viewerKey']) || !isset($_POST['viewerToken'])) {
    header("location: config.php?logout=true");
}

$viewer = htmlspecialchars($_POST['viewer']);
$viewerKey = htmlspecialchars($_POST['viewerKey']);
$viewerToken = hash_hmac('sha256', 'For new viewer', $viewerKey);

try {
    if (hash_equals($viewerToken, $_POST['viewerToken'])) {
        $checkViewer = $conn->prepare("SELECT rm FROM [user] WHERE rm = :rm");
        $checkViewer->bindParam(":rm", $viewer);
        $checkViewer->execute();

        $fetchViewer = $checkViewer->fetchAll(PDO::FETCH_OBJ);

        if (count($fetchViewer) >= 1) {
            echo 'exists';
            exit();
        } else {

            $password = password_hash("Password", PASSWORD_DEFAULT);
            $region = "";
            $profile = "";

            $insert = $conn->prepare("INSERT INTO [user] (admin, rm, region, pass, profile, disabled, firstLogin, reset, modified) 
            VALUES (0, :rm, :region, :pass, :profile, 0, 1, 1, SYSDATETIME())");
            $insert->bindParam(":rm", $viewer);
            $insert->bindParam(":region", $region);
            $insert->bindParam(":pass", $password);
            $insert->bindParam(":profile", $profile);
            $insert->execute();

            echo "created";
            exit();
        }
    } else {
        echo "invalidcsrf";
        exit();
    }
} catch (PDOException $e) {
    echo $e->getMessage();
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
}
