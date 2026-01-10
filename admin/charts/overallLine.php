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
            'statuses' => []
        ];
    }

    $branches[$branch]['statuses'][] = $status;
}

foreach ($branchNames as $branchName) {
    if (!isset($branches[$branchName])) {
        $branches[$branchName] = [
            'statuses' => []
        ];
    }
}

$data = [];
foreach ($branches as $branchName => $info) {
    $averageStatus = count($info['statuses']) > 0 ? array_sum($info['statuses']) / count($info['statuses']) : 0;
    $data[] = [
        'branch' => $branchName,
        'average_status' => number_format($averageStatus, 2)
    ];
}

echo json_encode($data, JSON_PRETTY_PRINT);
