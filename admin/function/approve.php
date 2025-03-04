<?php

include("config.php");

if (isset($_GET['form_id'])) {
    $form_id = $_GET['form_id'];
    $user_id = $_GET['user_id'];

    $formAddress = $conn->prepare("SELECT province, municipality, brgy FROM form WHERE id = :id AND user_id = :user_id");
    $formAddress->bindParam(":id", $form_id);
    $formAddress->bindParam(":user_id", $user_id);
    $formAddress->execute();

    $fetchFormAddress = $formAddress->fetchAll(PDO::FETCH_OBJ);

    if($fetchFormAddress) {
        foreach($fetchFormAddress as $add) {
            $province = $add->province;
            $municipality = $add->municipality;
            $brgy = $add->brgy;

            $province = trim($province);
            $municipality = trim($municipality);
            $brgy = trim($brgy);

            $checkAddress = $conn->prepare("SELECT province, municipality, brgy FROM form WHERE province = :province AND municipality = :municipality AND brgy = :brgy AND status = 'Approved'");
            $checkAddress->bindParam(":province", $province);
            $checkAddress->bindParam(":municipality", $municipality);
            $checkAddress->bindParam(":brgy", $brgy);
            $checkAddress->execute();

            $fetchAddress = $checkAddress->fetchAll(PDO::FETCH_OBJ);

            if($fetchAddress) {
                echo "existing";
                exit();
            }
        }
    }

    $approve = $conn->prepare("UPDATE form SET status = 'Approved' WHERE id = :form_id AND user_id = :user_id");
    $approve->bindParam(":form_id", $form_id);
    $approve->bindParam(":user_id", $user_id);
    $approve->execute();

    echo "updated";
    exit();

} else {
    echo "error";
}
