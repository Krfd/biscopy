<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include("../../config/conn.php");

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode([]);
    exit;
}

$sqlBranches = "SELECT branch FROM form WHERE started = 1";
$stmtBranches = $conn->prepare($sqlBranches);
$stmtBranches->execute();

$allBranches = $stmtBranches->fetchAll(PDO::FETCH_ASSOC);
$branchNames = array_map(function ($row) {
    return $row['branch'];
}, $allBranches);

$sql = "SELECT LTRIM(RTRIM(branch)) AS branch, status
    FROM branch_tasks
    WHERE user_id = :user_id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":user_id", $user_id, PDO::PARAM_INT);
$stmt->execute();

$branches = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $branch = $row['branch'];
    $status = (float)$row['status'];

    if (!isset($branches[$branch])) {
        $branches[$branch] = [
            'task_count' => 0,
            'statuses' => []
        ];
    }

    $branches[$branch]['task_count']++;
    $branches[$branch]['statuses'][] = $status;
}

foreach ($branchNames as $branchName) {
    if (!isset($branches[$branchName])) {
        $branches[$branchName] = [
            'task_count' => 0,
            'statuses' => []
        ];
    }
}

$totalTasks = array_sum(array_column($branches, 'task_count'));
$data = [];

foreach ($branches as $branchName => $info) {
    $percentage = ($info['task_count'] / $totalTasks) * 100;
    $averageStatus = $info['task_count'] > 0 ? array_sum($info['statuses']) / count($info['statuses']) : 0;

    $data[] = [
        'branch' => $branchName,
        'task_count' => $info['task_count'],
        'percentage' => number_format($percentage, 2),
        'average_status' => number_format($averageStatus, 2)
    ];
}

echo json_encode($data, JSON_PRETTY_PRINT);
