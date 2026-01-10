<?php

include("../config/conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['user_id'])) {
        $user_id = $_POST['user_id'];
        try {
            $truncate = $conn->prepare("DELETE FROM persist_data WHERE user_id = :user_id");
            $truncate->bindParam(":user_id", $user_id);
            $truncate->execute();
            echo json_encode(["status" => "success"]);
        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
