<?php

include("../../config/conn.php");

if (!isset($_POST['admin'])) {
    header("location: config.php?logout=true");
}

$admin = htmlspecialchars($_POST['admin']);

try {
    $checkAdmin = $conn->prepare("SELECT username FROM admin WHERE username = :username");
    $checkAdmin->bindParam(":username", $admin);
    $checkAdmin->execute();

    $fetchAdmin = $checkAdmin->fetchAll(PDO::FETCH_OBJ);

    if (count($fetchAdmin) >= 1) {
        echo 'exists';
        exit();
    } else {

        $password = password_hash("Password", PASSWORD_DEFAULT);

        $insert = $conn->prepare("INSERT INTO admin (username, password, q1, q2, firstLogin, reset, modified) 
            VALUES (:username, :password, '', '', 1, 1, SYSDATETIME())");
        $insert->bindParam(":username", $admin);
        $insert->bindParam(":password", $password);
        $insert->execute();

        echo "created";
        exit();
    }
} catch (PDOException $e) {
    echo $e->getMessage();
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit();
}
