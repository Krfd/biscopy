<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $enable_access = $conn->prepare("UPDATE [user] SET admin = 1, modified = SYSDATETIME() WHERE user_id = :user_id");
    $enable_access->bindParam(":user_id", $id);
    $enable_access->execute();

    echo "ok";
    exit();
} else {
    echo "error";
}
