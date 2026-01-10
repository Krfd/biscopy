<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    try {
        $enable = $conn->prepare("UPDATE [user] SET disabled = 0, modified = SYSDATETIME() WHERE user_id = :user_id");
        $enable->bindParam(":user_id", $user_id);
        $enable->execute();
    } catch (PDOException $e) {
        echo "error";
        exit();
    }

    echo "ok";
    exit();
} else {
    echo "error";
}
