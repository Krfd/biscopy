<?php

include("../config/conn.php");

try {
    $query = "UPDATE tasks SET duration = CAST(CAST(duration AS INT) + 1 AS VARCHAR) WHERE task_status = 'Delayed' OR task_status = 'Waiting'";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    echo json_encode(["message" => "Tasks updated successfully."]);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode(["message" => "Error updating tasks."]);
}
