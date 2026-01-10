<?php
// Include your database connection code here
ini_set('display_errors', 1);
error_reporting(E_ALL);
// Database connection parameters
include("../../config/conn.php");

$id = isset($_GET['id']) ? $_GET['id'] : null; // Get the 'id' from the URL parameters

if ($id === null) {
    die("No user id provided.");
}

$sql = "SELECT 
    COUNT(tasks) AS totalTasks, 
    COALESCE(SUM(CASE WHEN status = 100 THEN 1 ELSE 0 END), 0) AS finishedTasks, 
    COALESCE(SUM(CASE WHEN status != 100 THEN 1 ELSE 0 END), 0) AS unfinishedTasks
FROM tasks
WHERE user_id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$data = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($data);

$conn = null;
