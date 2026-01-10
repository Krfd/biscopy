<?php

include("../config/conn.php");

$selectedBranch = $_POST['selectedBranch'] ?? null;

// $checkBranchName = $conn->prepare("SELECT branch, isWarehouse FROM branches WHERE branch = ?");
// THIS IS TO CHECK WAREHOUSE 
// $checkBranchName = $conn->prepare("SELECT [branch]
// FROM [WH_SEQUENCE].dbo.WH_INFO WHERE WHTYPE = 'M' AND (LEN(HUB) > 4 OR HUB = 'NWC1') AND branch = ?");
// $checkBranchName->execute([$selectedBranch]);

// $checkBranch = $conn->prepare("SELECT [branch]
// FROM [WH_SEQUENCE].dbo.WH_INFO WHERE LEN(HUB) >= 4 AND ((WHTYPE <> 'M' OR WHTYPE IS NULL) OR (WHTYPE = 'M' AND LEN(HUB) = 4 AND HUB != 'NWC1')) AND branch != 'OTON' AND branch = ?");
// $checkBranch->execute([$selectedBranch]);

// $branchDetails = $checkBranchName->fetch(PDO::FETCH_OBJ);

// if ($branchDetails) {
//     if ($branchDetails->isWarehouse == 1) {
//         echo json_encode([
//             'exists' => true,
//             'isWarehouse' => true
//         ]);
//     } else {
//         echo json_encode([
//             'exists' => true,
//             'isWarehouse' => false
//         ]);
//     }
//     exit;
// } else {
//     echo json_encode([
//         'exists' => false
//     ]);
// }

// THIS IS TO CHECK WAREHOUSE 
$checkBranchName = $conn->prepare("SELECT [branch]
    FROM [WH_SEQUENCE].dbo.WH_INFO
    WHERE WHTYPE = 'M'
      AND (LEN(HUB) > 4 OR HUB = 'NWC1')
      AND branch = ?
");
$checkBranchName->execute([$selectedBranch]);

// THIS IS TO CHECK BRANCH
$checkBranch = $conn->prepare("SELECT [branch]
    FROM [WH_SEQUENCE].dbo.WH_INFO
    WHERE LEN(HUB) >= 4
      AND (
            (WHTYPE <> 'M' OR WHTYPE IS NULL)
            OR (WHTYPE = 'M' AND LEN(HUB) = 4 AND HUB != 'NWC1')
          )
      AND branch != 'OTON'
      AND branch = ?
");
$checkBranch->execute([$selectedBranch]);

$branchDetails = $checkBranchName->fetch(PDO::FETCH_OBJ);
$branchOnly    = $checkBranch->fetch(PDO::FETCH_OBJ);

if ($branchDetails) {
    // Found in warehouse query
    echo json_encode([
        'exists' => true,
        'isWarehouse' => true
    ]);
    exit;
}

if ($branchOnly) {
    // Found in branch query
    echo json_encode([
        'exists' => true,
        'isWarehouse' => false
    ]);
    exit;
}

// Not found in either
echo json_encode([
    'exists' => false
]);
