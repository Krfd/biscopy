<?php

include("../config/conn.php");

if (isset($_GET['id'])) {
    $draft_id = $_GET['id'];

    $removed = $conn->prepare("UPDATE drafts SET removed = 1 WHERE id = :id");
    $removed->bindParam(":id", $draft_id);
    $removed->execute();
    echo "success";
}
