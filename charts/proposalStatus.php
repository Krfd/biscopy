<?php
header('Content-Type: application/json');

// Error Handling
function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

set_error_handler("errorHandler");

// Database Connection
$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", "sa", $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["error" => "Database connection failed: " . $e->getMessage()]);
    exit;
}

if (!isset($_GET['user']) || empty($_GET['user'])) {
    echo json_encode(["error" => "User parameter missing"]);
    exit;
}
$user = $_GET['user'];

// Fetch Branches Managed by User
$proposals = $conn->prepare("SELECT DISTINCT branch FROM form WHERE manager = :manager AND status = 'Approved' AND (target_date IS NOT NULL OR target_date != '')");
$proposals->bindParam(":manager", $user);
$proposals->execute();
$fetchProposals = $proposals->fetchAll(PDO::FETCH_ASSOC);

if (!$fetchProposals) {
    echo json_encode(["error" => "No branches found for user"]);
    exit;
}

$results = [];
foreach ($fetchProposals as $proposal) {
    $branch = $proposal['branch'];

    $tasks = $conn->prepare("SELECT AVG(status) AS avgStatus FROM tasks WHERE branch = :branch AND removed = 0");
    $tasks->bindParam(":branch", $branch);
    $tasks->execute();
    $status = $tasks->fetch(PDO::FETCH_ASSOC);

    if ($status && $status['avgStatus'] !== null) {
        $results[] = [
            "branch" => $branch,
            "avgStatus" => round($status['avgStatus'], 2) // Round to 2 decimal places
        ];
    }
}

// Output JSON Response
if (!empty($results)) {
    echo json_encode($results);
} else {
    echo json_encode(["error" => "No task data found"]);
}
