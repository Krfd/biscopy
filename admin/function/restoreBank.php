<?php

include("../../config/conn.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $remove = $conn->prepare("UPDATE bank SET removed = 0 WHERE id = :id");
    $remove->bindParam(":id", $id);
    $remove->execute();

    echo "restored";
    exit();
} else {
    echo "error";
    exit();
}
