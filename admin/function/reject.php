<?php

include("config.php");

if (isset($_GET['form_id']) && isset($_GET['user_id'])) {
    $form_id = $_GET['form_id'];
    $user_id = $_GET['user_id'];

    $reject = $conn->prepare("UPDATE form SET status = 'Rejected', created = GETDATE() WHERE id = :form_id AND user_id = :user_id");
    $reject->bindParam(":form_id", $form_id);
    $reject->bindParam(":user_id", $user_id);
    $reject->execute();

    echo "updated";
    exit();
} else {
    echo "error";
}
