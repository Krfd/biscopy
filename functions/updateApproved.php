<?php

function errorHandler($errno, $errstr, $errfile, $errline)
{
    date_default_timezone_set('Asia/Manila');
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

set_error_handler("errorHandler");

$servername = "192.168.101.68";
$db = "BPHUB_TEST";
$username = "sa";
$password = "SB1Admin";

try {
    $conn = new PDO("sqlsrv:server=$servername;database=BPHUB_TEST;TrustServerCertificate=true", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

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
    $checkTargetDate = $conn->prepare("SELECT target_month, target_year FROM target_date WHERE region = :region AND removed = 0");
    $checkTargetDate->bindParam(":region", $region);
    $checkTargetDate->execute();

    $fetchTargetDate = $checkTargetDate->fetchAll(PDO::FETCH_OBJ);

    $currentDate = date('j');
    $currentMonth = date("F");
    $currentYear = date("Y");

    // $currentMonthAndYear = date("F Y");

    if ($fetchTargetDate) {
        foreach ($fetchTargetDate as $target) {
            $target_month = $target->target_month;
            $target_year = $target->target_year;
        }
        $target_date = new DateTime("$target_month $currentDate, $target_year");
    } else {
        $target_date = new DateTime("$currentMonth $currentDate, $currentYear");
        $target_date->modify("+2 months");
        if ($target_date->format("j") != $date) {
            $target_date->modify('last day of previous month');
        }
    }
    $target_date->setTime(0, 0);

    $input_date = new DateTime("$month $date, $year");
    $input_date->setTime(0, 0);

    $interval = $input_date->diff($target_date);
    if ($interval->invert == 0) {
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
    $update .= ", modified = SYSDATETIME() WHERE id = :id";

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
