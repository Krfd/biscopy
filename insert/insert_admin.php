<?php

function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('./error_log.txt', $logMessage, FILE_APPEND);
}
set_error_handler("errorHandler");

$servername = "192.168.101.68";
$db = "BPHUB_TEST";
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


// TELCO
$telcos = [
    ['name' => 'GLOBE'],
    ['name' => 'SMART'],
    ['name' => 'CONVERGE'],
    ['name' => 'PLDT'],
    ['name' => 'STARLINK'],
    ['name' => 'DITO'],
];
$telcoLists = $conn->prepare("INSERT INTO telco (telco, removed, def) VALUES(:telco, 0, 1)");
foreach ($telcos as $telco) {
    $telcoLists->bindParam(":telco", $telco['name']);
    $telcoLists->execute();
}
if ($telcoLists->execute()) {
    echo "Telco Inserted";
}

// COMPETITORS
$competitors = [
    ['name' => 'SM'],
    ['name' => 'ROBINSON'],
    ['name' => 'EMCOR'],
];
$competitorLists = $conn->prepare("INSERT INTO competitors (competitor, removed) VALUES(:competitor, 0)");
foreach ($competitors as $competitor) {
    $competitorLists->bindParam(":competitor", $competitor['name']);
    $competitorLists->execute();
}
if ($competitorLists->execute()) {
    echo "Competitors Inserted";
}

// PROPERTIES
$properties = [
    ['name' => 'TTK Realty'],
    ['name' => 'Urgoña Realty'],
];
$propertyLists = $conn->prepare("INSERT INTO property (name, removed, def) VALUES(:name, 0, 1)");
foreach ($properties as $property) {
    $propertyLists->bindParam(":name", $property['name']);
    $propertyLists->execute();
}
if ($propertyLists->execute()) {
    echo "Properties Inserted";
}

header("Location: ../user.php");
