<?php

if (isset($_GET['id'])) {
    $file_id = $_GET['id'];

    $servername = "192.168.101.68";
    $db = "BPHUB_TEST";
    $username = "sa";
    $password = "SB1Admin";

    function errorHandler($errno, $errstr, $errfile, $errline)
    {
        $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
        file_put_contents('./error_log.txt', $logMessage, FILE_APPEND);
    }

    // Set the error handler
    set_error_handler("errorHandler");

    // check connection
    try {
        $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        die("Connection failed: " . $e->getMessage());
    }

    $cancel = $conn->prepare("UPDATE form SET cancelled = 1 WHERE id = :id");
    $cancel->bindParam(":id", $file_id);
    $cancel->execute();

    echo "success";
} else {
    header("location: ./config.php?logout=true");
}
