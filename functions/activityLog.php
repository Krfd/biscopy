<?php

function actLog($PcName, $person, $activity)
{
    $PcName = substr($PcName, 0, 20);

    date_default_timezone_set('Asia/Manila');

    $timestrt = date("H:i:s");
    $software = "BIS";

    $remoteConn = new PDO("sqlsrv:Server=192.168.101.62;Database=IAP_MSRP;Encrypt=yes;TrustServerCertificate=yes", "sa", "SB1Admin");
    $remoteConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $transDate = date("Y-m-d");

    $logStmt = $remoteConn->prepare("INSERT INTO dbo.USRLOG (PcName, TransDate, TimeStrt, Software, UserName, Action) 
    VALUES (:PcName, :TransDate, :TimeStrt, :Software, :UserName, :Action)");
    $logStmt->bindParam(":PcName", $PcName);
    $logStmt->bindParam(":TransDate", $transDate);
    $logStmt->bindParam(":TimeStrt", $timestrt);
    $logStmt->bindParam(":Software", $software);
    $logStmt->bindParam(":UserName", $person);
    $logStmt->bindParam(":Action", $activity);
    $logStmt->execute();
}

function logs($conn, $approverId, $form_id, $username, $manager, $region, $authorRole, $branch, $action, $device, $created)
{
    try {
        $log = $conn->prepare("INSERT INTO logs (user_id, form_id, name, manager, region, role, branch, action, device, created, modified) 
        VALUES (:user_id, :form_id, :name, :manager, :region, :role, :branch, :action, :device, :created, SYSDATETIME())");
        $log->bindParam(":user_id", $approverId);
        $log->bindParam(":form_id", $form_id);
        $log->bindParam(":name", $username);
        $log->bindParam(":manager", $manager);
        $log->bindParam(":region", $region);
        $log->bindParam(":role", $authorRole);
        $log->bindParam(":branch", $branch);
        $log->bindParam(":action", $action);
        $log->bindParam(":device", $device);
        $log->bindParam(":created", $created);
        $log->execute();
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }
}
