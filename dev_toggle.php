<?php

$authorized_users = ['karlalooo' => 'iap', 'merruel' => 'iap', 'jummie' => 'iap'];
$user = $_SERVER['PHP_AUTH_USER'] ?? '';
$pass = $_SERVER['PHP_AUTH_PW'] ?? '';

if (!isset($authorized_users[$user]) || $authorized_users[$user] !== $pass) {
    // header('WWW-Authenticate: Basic realm="Developer Toggle"');
    $realm = 'Developer Toggle ' . time(); // Use time or session to make it dynamic
    header('WWW-Authenticate: Basic realm="' . $realm . '"');
    header('HTTP/1.0 401 Unauthorized');
    echo 'ASA 😝';
    exit;
}

$action = $_GET['action'] ?? null;

$updateFile = __DIR__ . '/update_in_progress.txt';

ob_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Maintenance Toggle</title>
    <link rel="icon" href="icons/logo.jpg" />
    <link rel="stylesheet" href="lib/css/bootstrap.min.css" />
    <link href="lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow p-4">
            <h2 class="mb-4 text-center"> Maintenance Mode</h2>
            <?php
            if ($action === 'enable') {
                file_put_contents($updateFile, '1');
                setcookie("developer", "true", time() + 86400, "/");
                echo '<div class="alert alert-primary"><i class="bi bi-check-circle-fill text-primary"></i> Maintenance ENABLED. Developer cookie set. <a href="dev_toggle.php" class="text-decoration-none"><button class="btn btn-sm btn-primary text-white float-end">Back</button></a></div>';
            } elseif ($action === 'disable') {
                if (file_exists($updateFile)) unlink($updateFile);
                echo '<div class="alert alert-success"><i class="bi bi-check-circle-fill text-success"></i> Maintenance DISABLED. <a href="dev_toggle.php" class="text-decoration-none"><button class="btn btn-sm btn-success text-white float-end">Back</button></a></div>';
            } elseif ($action === 'cookie') {
                setcookie("developer", "true", time() + 86400, "/");
                echo '<div class="alert alert-info"><i class="bi bi-cookie"></i> Developer cookie set. <a href="dev_toggle.php" class="text-decoration-none"><button class="btn btn-sm btn-info text-white float-end">Back</button></a></div>';
            } else {
            ?>
                <div class="d-grid gap-2 col-6 mx-auto">
                    <a href="?action=enable" class="btn btn-primary"><i class="bi bi-lock-fill"></i> Enable Maintenance</a>
                    <a href="?action=disable" class="btn btn-success"><i class="bi bi-unlock-fill"></i> Disable Maintenance</a>
                    <a href="?action=cookie" class="btn btn-info text-light"><i class="bi bi-cookie"></i> Just Set Developer Cookie</a>
                </div>
            <?php
            }
            ?>
            <a href="user.php" class="text-decoration-underline text-center mt-3 fw-semibold">Log in</a>
        </div>
    </div>
</body>

</html>
<?php
ob_end_flush(); // Send the output
