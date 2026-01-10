<?php

include("../../config/conn.php");
include("../../functions/activityLog.php");

$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
$deviceInfo = $hostname;

$viewer = trim(htmlspecialchars($_POST['viewer']));
$pass = trim(htmlspecialchars($_POST['password']));
$key = trim(htmlspecialchars($_POST['key']));
$token = hash_hmac('sha256', 'For login viewer', $key);
try {
    $user = $conn->prepare("SELECT user_id, rm, pass, disabled FROM [user] WHERE rm = :rm");
    $user->bindParam(":rm", $viewer);
    $user->execute();

    $row = $user->fetch(PDO::FETCH_OBJ);

    if (hash_equals($token, htmlspecialchars($_POST['token']))) {
        if ($row) {
            if (password_verify($pass, $row->pass)) {
                if ($row->disabled == 1) {
                    echo "banned";
                    exit();
                } else {
                    if ($row->rm == $viewer) {
                        $_SESSION['id'] = $row->user_id;

                        actLog($deviceInfo, $row->rm, "LOGGED IN - " . $row->rm);
                        echo "authenticate";
                        exit();
                    } else {
                        echo "invalid";
                        exit();
                    }
                }
            } else {
                echo "invalid";
                exit();
            }
        } else {
            echo "unknown";
            exit();
        }
    } else {
        echo 'csrf';
        exit();
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
}
