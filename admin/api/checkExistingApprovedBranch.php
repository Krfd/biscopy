<?php

include("../../config/conn.php");

header('Content-Type: application/json');

$branch = isset($_GET['branch']) ? $_GET['branch'] : '';

try {
    if (!empty($branch)) {

        $checkForm = $conn->prepare("SELECT 1 FROM form WHERE branch = :branch1 AND started = 1 AND status = 'Approved'
        AND branch NOT IN (SELECT branch FROM branch_tasks WHERE branch = :branch2)");
        $checkForm->execute([':branch1' => $branch, ':branch2' => $branch]);

        $hasFormPending = (bool) $checkForm->fetchColumn();

        $checkBranchTasks = $conn->prepare("SELECT 1 FROM branch_tasks bt INNER JOIN form f ON f.branch = bt.branch WHERE bt.branch = :branch 
        AND bt.status < 100 AND f.started = 1 AND f.status = 'Approved'");

        $checkBranchTasks->execute([':branch' => $branch]);

        $hasTaskPending = (bool) $checkBranchTasks->fetchColumn();

        $response['hasPending'] = $hasFormPending || $hasTaskPending;
    }
    echo json_encode($response);
    exit;
} catch (PDOException $e) {
    echo json_encode([
        'hasPending' => false,
        'error' => $e->getMessage()
    ]);
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit;
}
