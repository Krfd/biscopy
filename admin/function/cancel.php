<?php

include("../../config/conn.php");

if (isset($_GET['form_id'])) {
    $form_id = $_GET['form_id'];
    $user_id = $_GET['user_id'];

    $cancel = $conn->prepare("UPDATE form SET status = 'Dismissed', created = GETDATE() WHERE id = :form_id AND user_id = :user_id");
    $cancel->bindParam(":form_id", $form_id);
    $cancel->bindParam(":user_id", $user_id);
    $cancel->execute();

    echo "cancelled";
    exit();
} else {
    echo "error";
}
