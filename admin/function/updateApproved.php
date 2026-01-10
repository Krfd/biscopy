<?php

include("../../config/conn.php");

$form_id = htmlspecialchars($_POST['approved_id']);
$branch = htmlspecialchars($_POST['branch']);
$month = htmlspecialchars($_POST['target_month']);
$date = htmlspecialchars($_POST['target_date']);
$year = htmlspecialchars($_POST['target_year']);
if (isset($_POST['bm'])) {
    $bm = trim(htmlspecialchars($_POST['bm']));
    $bm_contact = trim(htmlspecialchars($_POST['bm_contact']));
    $cnc = trim(htmlspecialchars($_POST['cnc']));
    $cnc_contact = trim(htmlspecialchars($_POST['cnc_contact']));
}
if (isset($_POST['whsman'])) {
    $whsman = trim(htmlspecialchars($_POST['whsman']));
} else {
    $whsman = "";
}
if (isset($_POST['whsman_contact'])) {
    $whsman_contact = trim(htmlspecialchars($_POST['whsman_contact']));
} else {
    $whsman_contact = "";
}
$region = htmlspecialchars($_POST['region']);

try {

    $getDate = $conn->prepare("SELECT modified FROM form WHERE id = :id");
    $getDate->execute([':id' => $form_id]);
    $fetchDate = $getDate->fetch(PDO::FETCH_OBJ);

    if ($fetchDate && $fetchDate->modified) {
        $proposalDate = new DateTime($fetchDate->modified);
        $proposalDate->modify('+2 months');
        $proposalDate->modify('+1 day');
        $proposalDate->setTime(0, 0, 0);
    } else {
        $proposalDate = new DateTime();
        $proposalDate->modify('+2 months');
        $proposalDate->modify('+1 day');
        $proposalDate->setTime(0, 0, 0);
    }

    $input_date = DateTime::createFromFormat('F j Y', "$month $date $year");
    $input_date->setTime(0, 0, 0);

    $logDate = $proposalDate->format('Y-m-d H:i:s');
    $logFilePath = './proposal_date.log';
    $logEntry = "[" . date('Y-m-d H:i:s') . "] Proposal Target Date: $logDate (Based on 'modified' column)\n";
    file_put_contents($logFilePath, $logEntry, FILE_APPEND);

    if ($input_date < $proposalDate) {
        echo "invalid";
        exit();
    }

    // UPDATE THE TARGET DATE
    $update = "UPDATE form SET mnth = :mnth, target_date = :target_date, yr = :yr";
    if (isset($bm) && !empty($bm)) {
        $update .= ", branch_manager = :branch_manager, bm_contact = :bm_contact, cnc_manager = :cnc_manager, cncm_contact = :cncm_contact";
    }
    if ($whsman) {
        $update .= ", whsman = :whsman";
    }
    if ($whsman_contact) {
        $update .= ", whsman_contact = :whsman_contact";
    }
    $update .= ", modified = SYSDATETIME(), started = 1 WHERE id = :id";

    $stmt = $conn->prepare($update);
    $stmt->bindParam(":mnth", $month);
    $stmt->bindParam(":target_date", $date);
    $stmt->bindParam(":yr", $year);

    if (isset($bm) && !empty($bm)) {
        $stmt->bindParam(":branch_manager", $bm);
        $stmt->bindParam(":bm_contact", $bm_contact);
        $stmt->bindParam(":cnc_manager", $cnc);
        $stmt->bindParam(":cncm_contact", $cnc_contact);
    }
    if ($whsman) {
        $stmt->bindParam(":whsman", $whsman);
    }
    if ($whsman_contact) {
        $stmt->bindParam(":whsman_contact", $whsman_contact);
    }

    $stmt->bindParam(":id", $form_id);
    $stmt->execute();

    $updateLog = $conn->prepare("UPDATE logs SET modified = SYSDATETIME() WHERE branch = :branch");
    $updateLog->bindParam(":branch", $branch);
    $updateLog->execute();

    echo "updated";
    exit();
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo $e->getMessage();
    exit();
}
