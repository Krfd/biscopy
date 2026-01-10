<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $restoreCompetitor = $conn->prepare("UPDATE competitors SET removed = 0 WHERE id = :id");
    $restoreCompetitor->bindParam(":id", $id);
    $restoreCompetitor->execute();

    echo "restored";
} else {
    echo "error";
}
