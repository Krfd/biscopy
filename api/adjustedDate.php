<?php
// include("../config/conn.php");

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$username = "sa";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

$branch = isset($_GET['branch']) ? $_GET['branch'] : '';
$branch_status = isset($_GET['branch_status']) ? $_GET['branch_status'] : '';
$adjustedDate = isset($_GET['adjustedDate']) ? $_GET['adjustedDate'] : 0;
$totalAdjustedDays = ceil($adjustedDate);

$ref = $conn->prepare("SELECT target_date, mnth, yr, refDate 
                       FROM form WHERE branch = :branch AND branch_status = :branch_status AND started = 1");
$ref->bindParam(":branch", $branch);
$ref->bindParam(":branch_status", $branch_status);
$ref->execute();
$branchRef = $ref->fetchAll(PDO::FETCH_OBJ);

$response = [
    'adjustedDate' => $adjustedDate,
    'branch' => $branch,
    'status' => 'no_updates',
    'updatedRows' => 0
];

if ($branchRef) {
    $updatedCount = 0;

    try {
        foreach ($branchRef as $row) {
            $oldRefDate = $row->refDate;
            if (!empty($row->target_date) && !empty($row->mnth) && !empty($row->yr)) { // RECENTLY ADDED
                $targetString = "{$row->target_date} {$row->mnth} {$row->yr}";
                $targetDate = strtotime($targetString);
            } else {
                continue;
            }

            $newRefDate = date('Y-m-d H:i:s', strtotime("+$totalAdjustedDays days", $targetDate));
            $oldDate = date('Y-m-d', strtotime($oldRefDate));
            $newDate = date('Y-m-d', strtotime($newRefDate));

            if ($oldDate !== $newDate) {
                $update = $conn->prepare("UPDATE form 
                                      SET adjustedTarget = :adjusted, refDate = :refDate
                                      WHERE branch = :branch AND branch_status = :branch_status AND started = 1");
                $update->bindParam(":adjusted", $totalAdjustedDays);
                $update->bindParam(":branch", $branch);
                $update->bindParam(":branch_status", $branch_status);
                $update->bindParam(":refDate", $newRefDate);
                $update->execute();
                $updatedCount++;
            }
        }
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }

    if ($updatedCount > 0) {
        $response['status'] = 'ok';
        $response['updatedRows'] = $updatedCount;
    }
}

header('Content-Type: application/json');
echo json_encode($response);
