<?php

// getYear.php
header('Content-Type: application/json');

// Get month_num from the frontend
$inputData = json_decode(file_get_contents('php://input'), true);
$month_num = isset($inputData['month_num']) ? (int)$inputData['month_num'] : 0;

if ($month_num === null) {
    echo json_encode(['error' => 'Invalid month_num']);
    exit;
}

// Get the current date (current month)
$currentDate = new DateTime();
$currentDate->modify("+$month_num months");
$target_year = $currentDate->format('Y');

// Return the target year as JSON
echo json_encode(['year' => $target_year]);
