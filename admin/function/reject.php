<?php

include("config.php");

if (isset($_GET['form_id']) && isset($_GET['user_id'])) {
    $form_id = $_GET['form_id'];
    $user_id = $_GET['user_id'];

    $selectForm = $conn->prepare("SELECT user_id, manager, branch, mapView, frontView, rightView, rearView, leftView, landmark FROM form WHERE user_id = :user_id AND id = :id");
    $selectForm->bindParam(":user_id", $user_id);
    $selectForm->bindParam(":id", $form_id);
    $selectForm->execute();

    $fetchForm = $selectForm->fetchAll(PDO::FETCH_OBJ);

    $root = "../../users/";
    $path = "";
    foreach ($fetchForm as $row) {
        $person_id = $row->user_id;
        $manager = $row->manager;
        $branch = $row->branch;
        $mapView = $row->mapView;
        $frontView = $row->frontView;
        $rightView = $row->rightView;
        $rearView = $row->rearView;
        $leftView = $row->leftView;
        $landmark = $row->landmark;

        $landmark = explode(", ", $landmark);

        $path = $person_id . ' - ' . $manager . '/' . $person_id . ' - ' . $branch . '/';
        unlink($root . $path . 'map/' . $mapView);
        unlink($root . $path . 'front/' . $frontView);
        unlink($root . $path . 'right/' . $rightView);
        unlink($root . $path . 'rear/' . $rearView);
        unlink($root . $path . 'left/' . $leftView);

        for ($i = 0; $i < count($landmark); $i++) {
            unlink($root . $path . 'landmark/' . $landmark[$i]);
        }
        $fileDir = ['map', 'front', 'right', 'rear', 'left', 'landmark'];

        foreach ($fileDir as $subdir) {
            rmdir($root . $path . $subdir);
        }
        rmdir($root . $path);
    }

    $reject = $conn->prepare("UPDATE form SET mapView = '', frontView = '', rightView = '', rearView = '', leftView = '', landmark = '', status = 'Rejected', created = GETDATE() WHERE id = :form_id AND user_id = :user_id");
    $reject->bindParam(":form_id", $form_id);
    $reject->bindParam(":user_id", $user_id);
    $reject->execute();

    echo "updated";
    exit();
} else {
    echo "error";
}
