<?php

include("../config/conn.php");
header('Content-Type: application/json');

$branch = $_GET['branch'] ?? null;
$branch_status = $_GET['branch_status'] ?? null;

try {
    $approved = $conn->prepare("SELECT modified FROM form WHERE branch = :branch AND branch_status = :branch_status AND status = 'Approved' AND target_date != ''");
    $approved->bindParam(":branch", $branch);
    $approved->bindParam(":branch_status", $branch_status);
    $approved->execute();

    $data = $approved->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        "modified" => $data['modified'] ?? null,
        "success" => true
    ]);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
