<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    $disable = $conn->prepare("UPDATE [user] SET disabled = 1, modified = SYSDATETIME() WHERE user_id = :user_id");
    $disable->bindParam(":user_id", $user_id);
    $disable->execute();

    echo "ok";
} else {
    echo "error";
}
