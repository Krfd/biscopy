<?php

$servername = "192.168.101.68";
$db = "BPHUB_TEST";
$username = "sa";
$password = "SB1Admin";

// check connection
try {
    $conn = new PDO("sqlsrv:server=$servername;database=BPHUB_TEST;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$region = "MINDORO";
$checkTargetDate = $conn->prepare("SELECT target_month, target_year FROM target_date WHERE region = :region AND removed = 0");
$checkTargetDate->bindParam(":region", $region);
$checkTargetDate->execute();

$fetchTargetDate = $checkTargetDate->fetchAll(PDO::FETCH_OBJ);

$currentDate = date('j');
$currentMonth = date("F");
$currentYear = date("Y");

if ($fetchTargetDate) {
    foreach ($fetchTargetDate as $target) {
        $month = $target->target_month;
        $year = $target->target_year;
    }
    $target_date = new DateTime("$month $currentDate, $year");
} else {
    $target_date = new DateTime("$currentMonth $currentDate, $currentYear");
    $target_date->modify("+3 months");
    if ($target_date->format("j") != $date) {
        $target_date->modify('last day of previous month');
    }
}
echo "<br>";

$target_date->setTime(0, 0);

$inputDate = 5;
$inputMonth = "January";
$inputYear = date("Y");

$input_date = new DateTime("$inputMonth $inputDate, $inputYear");
$input_date->setTime(0, 0);

echo "<h1>Current: " . $target_date->format("F j, Y") . "</h1>";
echo "<h1>Input: " . $input_date->format("F j, Y") . "</h1>";

$interval = $input_date->diff($target_date);

if ($interval->invert == 0) {
    echo "<h1>Input date is less than or equal to target date</h1>";
} else {
    echo "<h1>Input date is greater than target date</h1>";
}
echo $target_date->format("F j, Y");
