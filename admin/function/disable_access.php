<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $disable_access = $conn->prepare("UPDATE [user] SET admin = 0, firstLogin = 0, modified = SYSDATETIME() WHERE user_id = :user_id");
    $disable_access->bindParam(":user_id", $id);
    $disable_access->execute();

    echo "ok";
    exit();
} else {
    echo "error";
}
