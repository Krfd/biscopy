<?php
include("../config/conn.php");
include("../functions/activityLog.php");
$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
$deviceInfo = $hostname;

if (isset($_GET['id'])) {
    $file_id = $_GET['id'];
    $user = $_GET['user'];
    $branch = $_GET['branch'];

    try {
        $cancel = $conn->prepare("UPDATE form SET tagged = 1, modified = SYSDATETIME() WHERE id = :id");
        $cancel->bindParam(":id", $file_id);
        $cancel->execute();

        actLog($deviceInfo, $user, 'APPROVED A PROPOSAL (' . $branch . ')');

        echo "success";
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }
} else {
    header("location: ./config.php?logout=true");
}
