<?php

// include("../config/conn.php");

// $branch = isset($_GET['branch']) ? $_GET['branch'] : null;
// $branch_status = isset($_GET['branch_status']) ? $_GET['branch_status'] : null;

// try {

//     $getDate = $conn->prepare("SELECT modified FROM form WHERE branch = :branch AND branch_status = :branch_status");
//     $getDate->execute([':branch' => $branch, ':branch_status' => $branch_status]);
//     $default = $getDate->fetch(PDO::FETCH_OBJ);

//     echo json_encode([
//         'status' => 'success',
//         'data' => $default
//     ]);
// } catch (PDOException $e) {

//     errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
// }


include("../config/conn.php");

$branch = isset($_GET['branch']) ? $_GET['branch'] : null;
$branch_status = isset($_GET['branch_status']) ? $_GET['branch_status'] : null;

$formBranchStatus = ($branch_status == 'Transfer Branch' || $branch_status == 'Transfer Warehouse')
    ? 'Transfer'
    : $branch_status;

try {
    $getDate = $conn->prepare("SELECT modified FROM form WHERE branch = :branch AND branch_status = :branch_status");
    $getDate->execute([':branch' => $branch, ':branch_status' => $formBranchStatus]);
    $default = $getDate->fetch(PDO::FETCH_OBJ);

    $modifiedValue = $default ? $default->modified : null;

    echo json_encode([
        'status' => 'success',
        'data' => ['modified' => $modifiedValue]
    ]);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
