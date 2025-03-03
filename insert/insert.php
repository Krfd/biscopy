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

// TRUNCATE TABLES
$adminTable = $conn->prepare("TRUNCATE TABLE admin");
$adminTable->execute();

$adminRecovery = $conn->prepare("TRUNCATE TABLE admin_recovery");
$adminRecovery->execute();

$userTable = $conn->prepare("TRUNCATE TABLE [user]");
$userTable->execute();

$userRecovery = $conn->prepare("TRUNCATE TABLE questions");
$userRecovery->execute();

$formTable = $conn->prepare("TRUNCATE TABLE form");
$formTable->execute();

$draftsTable = $conn->prepare("TRUNCATE TABLE drafts");
$draftsTable->execute();

$tasksTable = $conn->prepare("TRUNCATE TABLE tasks");
$tasksTable->execute();
// END OF TRUNCATE TABLES

$password = password_hash("Password", PASSWORD_DEFAULT);
$date = date('Y-m-d H:i:s');
$admins = [
    ['username' => 'KARLALOOO', 'password' => $password, 'modified' => $date],
    ['username' => 'JUMMIE CADAPAN', 'password' => $password, 'modified' => $date],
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
}

// USERS
$date = date('Y-m-d H:i:s');
$users = [
    ['rm' => 'WILLIAM GARDUQUE', 'region' => 'SOUTHERN MINDANAO', 'password' => $password, 'modified' => $date],
    ['rm' => 'MARLON MIRAR', 'region' => 'PANAY 2', 'password' => $password, 'modified' => $date],
    ['rm' => 'CHRISTINE GAMUTIN', 'region' => 'NEGROS', 'password' => $password, 'modified' => $date],
    ['rm' => 'GAL PINEDA', 'region' => 'NORTHERN LUZON', 'password' => $password, 'modified' => $date],
    ['rm' => 'MARK ALVIN RELATOR', 'region' => 'PANAY 1', 'password' => $password, 'modified' => $date],
    ['rm' => 'EDWARDO GENZOLA', 'region' => 'SOUTHERN LUZON', 'password' => $password, 'modified' => $date],
    ['rm' => 'ARIS JOEL MATUGUINA', 'region' => 'NORTHERN MINDANAO', 'password' => $password, 'modified' => $date],
    ['rm' => 'JOSE SALAMIDA', 'region' => 'CENTRAL VISAYAS', 'password' => $password, 'modified' => $date],
    ['rm' => 'DARCY SEDIGO', 'region' => 'MINDORO', 'password' => $password, 'modified' => $date],
    ['rm' => 'MELVIN PANGANIBAN', 'region' => 'SOUTH COTABATO & SULTAN KUDARAT', 'password' => $password, 'modified' => $date],
    ['rm' => 'VON REY CAPUNO', 'region' => 'SOUTH NCR & CAVITE', 'password' => $password, 'modified' => $date],
    ['rm' => 'MELMORE AGUSTINES', 'region' => 'ZAMBOANGA', 'password' => $password, 'modified' => $date],
    ['rm' => 'JOCELYN TEJIDA', 'region' => 'ILOILO CITY', 'password' => $password, 'modified' => $date],
    ['rm' => 'CEFERINO SURIAL JR', 'region' => 'BICOL & EASTERN VISAYAS', 'password' => $password, 'modified' => $date],
    ['rm' => 'DEMETRIO OBENA JR', 'region' => 'BOHOL', 'password' => $password, 'modified' => $date],
    ['rm' => 'NINO BRIONES', 'region' => 'PALAWAN', 'password' => $password, 'modified' => $date],
];


$rmLists = $conn->prepare("INSERT INTO [user] (admin, rm, region, pass, disabled, firstLogin, reset, modified) 
VALUES(0, :rm, :region, :pass, 0, 1, 1, :modified)");
foreach ($users as $user) {
    $rmLists->bindParam(":rm", $user['rm']);
    $rmLists->bindParam(":region", $user['region']);
    $rmLists->bindParam(":pass", $user['password']);
    $rmLists->bindParam(":modified", $user['modified']);

    $rmLists->execute();
}
// END OF USERS

// COMPANIES
$companies = [
    ['company' => 'Vic Imperial Appliance Plaza'],
    ['company' => 'Solu Trading Corporation'],
    ['company' => 'Nolu Trading Corporation'],
    ['company' => 'Alphamin Commercial Corporation'],
];


$companyLists = $conn->prepare("INSERT INTO company (companyName, removed, def) 
VALUES(:companyName, 0, 1)");
foreach ($companies as $company) {
    $companyLists->bindParam(":companyName", $company['company']);
    $companyLists->bindParam(":companyName", $company['company']);
    $companyLists->bindParam(":companyName", $company['company']);
    $companyLists->bindParam(":companyName", $company['company']);
    $companyLists->execute();
}
// END OF COMPANIES

// BANKS
$banks = [
    ['name' => 'BDO'],
    ['name' => 'BDO NETWORK BANK'],
    ['name' => 'EASTWEST BANK'],
    ['name' => 'BPI'],
    ['name' => 'METROBANK'],
    ['name' => 'RCBC'],
    ['name' => 'PNB'],
    ['name' => 'SECURITY BANK'],
];


$bankLists = $conn->prepare("INSERT INTO bank (bankName, removed, def) 
VALUES(:bankName, 0, 1)");
foreach ($banks as $bank) {
    $bankLists->bindParam(":bankName", $bank['name']);
    $bankLists->execute();
}
// END OF BANKS

header("Location: ../user.php");
