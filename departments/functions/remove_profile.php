<?php

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    $servername = "192.168.101.68";
    $db = "IAP_BPHUB";
    $password = "SB1Admin";

    function errorHandler($errno, $errstr, $errfile, $errline)
    {
        $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
        file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
    }

    // Set the error handler
    set_error_handler("errorHandler");

    try {
        $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", "sa", $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        die("Connection failed: " . $e->getMessage());
    }

    $selectProfile = $conn->prepare("SELECT rm, profile FROM [user] WHERE user_id = :user_id");
    $selectProfile->bindParam(":user_id", $user_id);
    $selectProfile->execute();

    $fetchUser = $selectProfile->fetchAll(PDO::FETCH_OBJ);

    try {
        if ($fetchUser) {
            foreach ($fetchUser as $user) {
                $name = $user->rm;
                $userProfile = $user->profile;

                try {
                    $dir = '..\users\\' . $user_id . ' - ' . $name . '\profile\\';

                    if (file_exists($dir)) {
                        unlink($dir . $userProfile);
                    }
                } catch (Exception $e) {
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                }
            }
        }
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
        echo "hi";
    }

    $remove = $conn->prepare("UPDATE [user] SET profile = '' WHERE user_id = :user_id");
    $remove->bindParam(":user_id", $user_id);
    $remove->execute();

    echo "ok";
} else {
    header("location: config.php?logout=true");
}
