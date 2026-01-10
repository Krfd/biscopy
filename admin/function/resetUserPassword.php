<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $password = password_hash("Password", PASSWORD_DEFAULT);

    $reset = $conn->prepare("UPDATE [user] SET pass = :pass, firstLogin = 1, modified = SYSDATETIME() WHERE user_id = :user_id");
    $reset->bindParam(":pass", $password);
    $reset->bindParam(":user_id", $id);
    $reset->execute();

    echo "reset";
    exit();
} else {
    echo "error";
}
