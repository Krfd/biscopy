<?php

include("../../config/conn.php");

$id = htmlspecialchars($_POST['returnId']);
$region = htmlspecialchars($_POST['returnRegion']);

try {

    $checkRegion = $conn->prepare("SELECT region FROM [user] WHERE region = :region");
    $checkRegion->bindParam(":region", $region);
    $checkRegion->execute();

    $fetchRegion = $checkRegion->fetchAll(PDO::FETCH_OBJ);

    if (count($fetchRegion) >= 1) {

        $status = $conn->prepare("SELECT admin FROM [user] WHERE user_id = :user_id");
        $status->bindParam(":user_id", $id);
        $status->execute();

        $fetchStatus = $status->fetchAll(PDO::FETCH_OBJ);

        foreach ($fetchStatus as $stat) {
            $stat = $stat->admin;

            if ($stat == 0) {
                $stat = 1;
            } else {
                $stat = 0;
            }

            $returnStat = $conn->prepare("UPDATE [user] SET admin = :admin WHERE user_id = :user_id");
            $returnStat->bindParam(":admin", $stat);
            $returnStat->bindParam(":user_id", $id);
            $returnStat->execute();

            echo json_encode(['false' => true]);
            exit();
        }
    } else {

        $addedRegion = $conn->prepare("UPDATE [user] SET region = :region, tempRegion = '' WHERE user_id = :user_id");
        $addedRegion->bindParam(":region", $region);
        $addedRegion->bindParam(":user_id", $id);
        $addedRegion->execute();

        echo json_encode(['success' => true]);
        exit();
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
