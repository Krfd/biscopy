<?php

include("config.php");

$form_id = htmlspecialchars($_POST['approved_id']);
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
        // Create DateTime object from 'modified' timestamp
        $proposalDate = new DateTime($fetchDate->modified);
        $proposalDate->modify('+2 months');
        $proposalDate->modify('+1 day');
        $proposalDate->setTime(0, 0, 0);
    } else {
        // Fallback to current date +2 months +1 day
        $proposalDate = new DateTime();
        $proposalDate->modify('+2 months');
        $proposalDate->modify('+1 day');
        $proposalDate->setTime(0, 0, 0);
    }

    $input_date = DateTime::createFromFormat('F j Y', "$month $date $year");
    $input_date->setTime(0, 0);

    // Format the proposal date as a readable string
    $logDate = $proposalDate->format('Y-m-d H:i:s');
    // Define log file path
    $logFilePath = './proposal_date.log'; // Adjust path if needed
    // Compose log entry
    $logEntry = "[" . date('Y-m-d H:i:s') . "] Proposal Target Date: $logDate (Based on 'modified' column)\n";
    // Append to the log file
    file_put_contents($logFilePath, $logEntry, FILE_APPEND);

    // Compare input date with the calculated minimum valid target date
    if ($input_date < $proposalDate) {
        echo "invalid"; // Input date is earlier than allowed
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

    echo "updated";
    exit();
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo $e->getMessage();
    exit();
}
