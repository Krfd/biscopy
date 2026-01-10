<?php

include("../../config/conn.php");
include("../../functions/activityLog.php");

$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$hostname = gethostbyaddr($ip) ?: 'UNKNOWN';
$deviceInfo = $hostname;

$dept = trim(htmlspecialchars($_POST['dept']));
$supervisor = trim(htmlspecialchars($_POST['supervisor']));
$pass = trim(htmlspecialchars($_POST['password']));
$key = trim(htmlspecialchars($_POST['key']));
$token = hash_hmac('sha256', 'For login supervisor', $key);

try {
    $user = $conn->prepare("SELECT user_id, pass, rm, disabled FROM [user] WHERE rm = :rm AND region = :region");
    $user->bindParam(":rm", $supervisor);
    $user->bindParam(":region", $dept);
    $user->execute();

    $row = $user->fetchAll(PDO::FETCH_OBJ);

    if (hash_equals($token, htmlspecialchars($_POST['token']))) {
        if ($row) {
            foreach ($row as $row) {
                $userpass = $row->pass;
                $user_id = $row->user_id;
                $rm = $row->rm;
                $disabled = $row->disabled;

                if (password_verify($pass, $userpass)) {
                    if ($disabled == 1) {
                        echo "banned";
                        exit();
                    } else {
                        $_SESSION['id'] = $user_id;

                        actLog($deviceInfo, $row->rm, "LOGGED IN - " . $row->rm);
                        echo 'authenticate';
                        exit();
                    }
                } else {
                    echo 'incorrect';
                    exit();
                }
            }
        } else {
            echo "unknown";
            exit();
        }
    } else {
        echo "csrf";
        exit();
    }
} catch (PDOException $e) {
    echo $e->getMessage();
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
}
