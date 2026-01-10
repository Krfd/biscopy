<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $remove = $conn->prepare("UPDATE target_date SET removed = 1 WHERE id = :id");
    $remove->bindParam(":id", $id);
    $remove->execute();

    echo "removed";
    exit();
} else {
    echo "error";
}
