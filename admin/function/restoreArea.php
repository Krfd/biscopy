<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $restoreArea = $conn->prepare("UPDATE area SET removed = 0 WHERE id = :id");
    $restoreArea->bindParam(":id", $id);
    $restoreArea->execute();

    echo "restored";
} else {
    echo "error";
}
