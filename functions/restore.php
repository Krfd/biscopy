<?php

$servername = "192.168.101.68";
$db = "BPHUB_TEST";
$username = "sa";
$password = "SB1Admin";

// check connection
try {
    $conn = new PDO("sqlsrv:server=$servername;database=BPHUB_TEST;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if (isset($_GET['id'])) {
    $file_id = $_GET['id'];

    // Query for restoring reservation
    $query_res = "SELECT * FROM form WHERE id = $file_id";
    $res = $conn->query($query_res);

    while ($row = $res->fetch(PDO::FETCH_ASSOC)) {
        $id = $row['id'];
    }

    $reserve = "UPDATE form SET cancelled = 0 WHERE id = $id";
    $conn->exec($reserve);

    echo "ok";
} else {
    echo "error";
}
