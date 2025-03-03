<?php

function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the custom error handler
set_error_handler("errorHandler");

$supervisor_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;
$department = isset($_GET['department']) ? $_GET['department'] : null;

// Log the parameters for debugging
error_log("Fetching tasks for user_id: " . $supervisor_id . " and department: " . $department);

if (!$supervisor_id || !$department) {
    echo json_encode(['error' => 'Missing user_id or department']);
    exit;
}

// Database connection configuration
$servername = "192.168.101.68";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

try {
    // Connect to the database
    $conn = new PDO(
        "sqlsrv:server=$servername;database=IAP_BPHUB;TrustServerCertificate=true",
        "sa",
        $password,
        $options
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare and execute the query
    $taskLists = $conn->prepare("SELECT id, user_id, tasks, department FROM tasks WHERE user_id = :user_id AND department = :department");
    $taskLists->bindParam(":user_id", $supervisor_id, PDO::PARAM_INT);
    $taskLists->bindParam(":department", $department, PDO::PARAM_STR);
    $taskLists->execute();

    $fetchTasks = $taskLists->fetchAll(PDO::FETCH_ASSOC);

    if (count($fetchTasks) > 0) {
        // Return the data as JSON
        header('Content-Type: application/json');
        echo json_encode(['tasks' => $fetchTasks]);
    } else {
        echo json_encode(['error' => 'No tasks found for the specified department.']);
    }
} catch (PDOException $e) {
    error_log("Error: " . $e->getMessage());
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode(['error' => 'Failed to execute the database query: ' . $e->getMessage()]);
}
