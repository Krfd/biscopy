<?php

include("config.php");

if (isset($_GET['form_id'])) {
    $form_id = $_GET['form_id'];
    $user_id = $_GET['user_id'];

    $approve = $conn->prepare("UPDATE form SET status = 'Approved' WHERE id = :form_id AND user_id = :user_id");
    $approve->bindParam(":form_id", $form_id);
    $approve->bindParam(":user_id", $user_id);
    $approve->execute();

    echo "updated";
    exit();
} else {
    echo "error";
}
