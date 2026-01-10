<?php

function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('./error_log.txt', $logMessage, FILE_APPEND);
}
set_error_handler("errorHandler");

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";

try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

$password = password_hash("Password", PASSWORD_DEFAULT);
$date = date('Y-m-d H:i:s');
$admins = [
    ['username' => 'KARLALOOO', 'password' => $password, 'modified' => $date],
    ['username' => 'REGINE GALIMBA', 'password' => $password, 'modified' => $date],
    ['username' => 'MERRUEL TUVIDA', 'password' => $password, 'modified' => $date],
];

// SUPER ADMIN
$adminLists = $conn->prepare("INSERT INTO admin (username, password, q1, q2, firstLogin, reset, modified) 
VALUES(:username, :password, '', '', 1, 1, :modified)");
foreach ($admins as $admin) {
    $adminLists->bindParam(":username", $admin['username']);
    $adminLists->bindParam(":password", $admin['password']);
    $adminLists->bindParam(":modified", $admin['modified']);
    $adminLists->execute();

    echo "super admins has been inserted";
}
