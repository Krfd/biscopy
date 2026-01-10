<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    $cancel = $conn->prepare("UPDATE [user] SET disabled = 1, resigned = 1 WHERE user_id = :user_id");
    $cancel->bindParam(":user_id", $user_id);
    $cancel->execute();

    echo "done";
    exit();
} else {
    echo "error";
}
