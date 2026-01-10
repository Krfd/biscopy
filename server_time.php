<?php

include("config.php");

$query = "SELECT GETDATE() AS server_time";
$stmt = $conn->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$server_time = $row['server_time'];
$date = new DateTime($server_time);

$formatted_time = $date->format('F j, Y h:i:s A');
$formatted_date = $date->format('F j, Y');

echo "Server Time: "  . $formatted_time;
echo "<br>";
echo "Server Date: "  . $formatted_date;
