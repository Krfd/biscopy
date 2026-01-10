<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $restoreCompany = $conn->prepare("UPDATE company SET removed = 0 WHERE company_id = :id");
    $restoreCompany->bindParam(":id", $id);
    $restoreCompany->execute();

    echo "restored";
} else {
    echo "error";
}
