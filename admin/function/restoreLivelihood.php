<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $restoreLivelihood = $conn->prepare("UPDATE livelihood SET removed = 0 WHERE id = :id");
    $restoreLivelihood->bindParam(":id", $id);
    $restoreLivelihood->execute();

    echo "restored";
} else {
    echo "error";
}
