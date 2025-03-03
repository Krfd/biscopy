<?php

session_start();

function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the error handler
set_error_handler("errorHandler");

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

// Check if user is authenticated
// If not, back to login
function redirect($location)
{
    header("location: $location");
    exit();
}

// Fetch user id if authenticated
// if not, back to login
if (!isset($_SESSION['id'])) {
    redirect('../user.php');
}

// user id is stored for session all over the pages
$id = htmlspecialchars($_SESSION['id']);

try {
    $user = $conn->prepare("SELECT id, username, firstLogin, reset, modified FROM admin WHERE id = :id");
    $user->bindParam(":id", $id);
    $user->execute();

    $rows = $user->fetchAll(PDO::FETCH_OBJ);

    if ($rows) {
        foreach ($rows as $row) {
            $user_id = $row->id;
            $username = $row->username;
            $firstLogin = $row->firstLogin;
            $reset = $row->reset;
            $created = $row->modified;
        }
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Logout functionality
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    redirect('../user.php');
    exit();
}
