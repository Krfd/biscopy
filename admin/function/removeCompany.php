<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $remove = $conn->prepare("UPDATE company SET removed = 1 WHERE company_id = :id");
    $remove->bindParam(":id", $id);
    $remove->execute();

    echo "removed";
    exit();
} else {
    echo "error";
}
