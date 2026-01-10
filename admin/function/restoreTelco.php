<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $restoreTelco = $conn->prepare("UPDATE telco SET removed = 0 WHERE id = :id");
    $restoreTelco->bindParam(":id", $id);
    $restoreTelco->execute();

    echo "restored";
} else {
    echo "error";
}
