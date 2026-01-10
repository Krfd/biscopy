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
        $query_res = "SELECT * FROM form WHERE id = $file_id";
        $res = $conn->query($query_res);

        while ($row = $res->fetch(PDO::FETCH_ASSOC)) {
            $id = $row['id'];
        }

        $reserve = "UPDATE form SET cancelled = 0, status = 'Processing' WHERE id = $id";
        $conn->exec($reserve);

        actLog($deviceInfo, $user, 'RECOVER A PROPOSAL (' . $branch . ')');

        echo "ok";
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }
} else {
    echo "error";
}
