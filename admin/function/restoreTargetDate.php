<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $restoreTarget = $conn->prepare("UPDATE target_date SET removed = 0 WHERE id = :id");
    $restoreTarget->bindParam(":id", $id);
    $restoreTarget->execute();

    echo "restored";
} else {
    echo "error";
}
