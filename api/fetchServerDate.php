<?php

include("../config/conn.php");

$query = "SELECT CONVERT(date, GETDATE()) AS server_date";
$stmt = $conn->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode(["date" => $row['server_date']]);
