<?php

include("../config/conn.php");

$data = json_decode(file_get_contents('php://input'), true);

$taskId = $data['taskId'] ?? null;
$createdModified = $data['createdModified'] ?? null;
$user_id = $data['user_id'] ?? null;
$branch = $data['branch'] ?? null;
$department = $data['department'] ?? null;

try {
    $check = $conn->prepare("SELECT id FROM startingDates WHERE task_id = :task_id AND user_id = :user_id AND branch = :branch AND dept = :dept");
    $check->bindParam(":task_id", $taskId);
    $check->bindParam(":user_id", $user_id);
    $check->bindParam(":branch", $branch);
    $check->bindParam(":dept", $department);
    $check->execute();

    $fetchCheck = $check->fetchAll(PDO::FETCH_OBJ);

    if ($fetchCheck) {
        $update = $conn->prepare("UPDATE startingDates SET modified = :modified WHERE task_id = :task_id AND user_id = :user_id AND branch = :branch");
        $update->bindParam(":modified", $createdModified);
        $update->bindParam(":task_id", $taskId);
        $update->bindParam(":user_id", $user_id);
        $update->bindParam(":branch", $branch);
        $update->execute();

        echo json_encode(['status' => 'success']);
        exit();
    }

    $tapDate = $conn->prepare("INSERT INTO startingDates (task_id, user_id, branch, dept, modified)
    VALUES (:task_id, :user_id, :branch, :dept, :modified)");
    $tapDate->bindParam(":task_id", $taskId);
    $tapDate->bindParam(":user_id", $user_id);
    $tapDate->bindParam(":branch", $branch);
    $tapDate->bindParam(":dept", $department);
    $tapDate->bindParam(":modified", $createdModified);
    $tapDate->execute();

    echo json_encode(['status' => 'success']);
    exit();
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
