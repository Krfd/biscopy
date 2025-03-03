<?php

include("config.php");

if (!isset($_POST['dept']) || !isset($_POST['deptKey']) || !isset($_POST['deptToken'])) {
    header("location: config.php?logout=true");
}

$dept = trim(htmlspecialchars($_POST['dept']));
$supervisor = trim(htmlspecialchars($_POST['supervisor']));
$deptKey = trim(htmlspecialchars($_POST['deptKey']));
$deptToken = hash_hmac('sha256', 'For new department', $deptKey);

try {
    if (hash_equals($deptToken, $_POST['deptToken'])) {
        $checkDept = $conn->prepare("SELECT rm FROM [user] WHERE rm = :rm");
        $checkDept->bindParam(":rm", $supervisor);
        $checkDept->execute();

        $fetchDept = $checkDept->fetchAll(PDO::FETCH_OBJ);

        if (count($fetchDept) >= 1) {
            echo 'exists';
            exit();
        } else {

            $password = password_hash("Password", PASSWORD_DEFAULT);
            $profile = "";

            $insert = $conn->prepare("INSERT INTO [user] (admin, rm, region, pass, profile, disabled, firstLogin, reset, modified) 
            VALUES (0, :rm, :region, :pass, :profile, 0, 1, 1, SYSDATETIME())");
            $insert->bindParam(":rm", $supervisor);
            $insert->bindParam(":region", $dept);
            $insert->bindParam(":pass", $password);
            $insert->bindParam(":profile", $profile);
            $insert->execute();
            echo "created";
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
