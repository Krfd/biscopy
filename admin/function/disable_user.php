<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    try {
        $disable = $conn->prepare("UPDATE [user] SET disabled = 1, modified = SYSDATETIME() WHERE user_id = :user_id");
        $disable->bindParam(":user_id", $user_id);
        $disable->execute();
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        exit();
    }

    echo "ok";
    exit();
} else {
    echo "error";
}
