<?php

// Custom error handler to log errors
function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

// Set the custom error handler
set_error_handler("errorHandler");

$region = isset($_GET['region']) ? $_GET['region'] : null;

// Database connection configuration
$servername = "192.168.101.68";
$db = "VIAC_PROD_NEW";
$username = "sa";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

try {
    // Establish connection to the SQL Server database
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", $username, $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Log error and stop script if connection fails
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    die("Connection failed: " . $e->getMessage());
}

$excluded_branches = [
    // 'PALAWAN-TTK',
    // 'BUTUAN-TTK',
    // 'BACOLOD-TTK',
    // 'DAVAO TTK',
    // 'GENSAN WAREHOUSE',
    'SHOWROOM (IHUB)',
    // 'PAMPANGA WAREHOUSE',
    // 'NEW SITE',
    'OTON',
    // 'KAUSWAGAN',
    // 'FUNDIDOR',
    'SERVICE',
    'WEB ONLINE',
    'BORACAY',
    'CLARK',
    'HEADOFFICE',
    'MADISON',
    'MUÑOZ',
    'TAGUM MALL'
];

$excluded_branch_str = "'" . implode("', '", $excluded_branches) . "'";

// SQL query depending on whether a region is provided
if ($region) {
    // Query for branches within a specific region
    $fetch = $conn->prepare(
        "SELECT t1.BranchName, t1.Region
FROM [192.168.101.75].IAP_System.dbo.OBRC t1 WITH (NOLOCK)
LEFT JOIN (
    SELECT LEFT(WhsCode, 4) AS [WHBranch],
           (CASE WHEN ISNULL(U_BRANCHCAT, '') = 'A' THEN 'PREMIUM' 
                 WHEN ISNULL(U_BRANCHCAT, '') = 'B' THEN 'STANDARD' 
                 ELSE '' END) AS [WHType]
    FROM OWHS
    GROUP BY LEFT(WhsCode, 4), 
             (CASE WHEN ISNULL(U_BRANCHCAT, '') = 'A' THEN 'PREMIUM' 
                   WHEN ISNULL(U_BRANCHCAT, '') = 'B' THEN 'STANDARD' 
                   ELSE '' END)
) t2 ON t2.WHBranch = t1.BranchCode COLLATE Database_Default WHERE t1.Region = :U_Region AND 
t1.BranchName NOT IN ($excluded_branch_str) AND t1.Region IS NOT NULL AND t1.Region <> ''
ORDER BY t1.BranchName"
    );
    $fetch->bindParam(":U_Region", $region);
    $fetch->execute();

    // Fetch branches for the given region
    $fetchBranches = $fetch->fetchAll(PDO::FETCH_ASSOC);

    // If no branches found for the specific region, fetch all branches
    if (count($fetchBranches) <= 0) {
        $fetch = $conn->prepare("SELECT t1.BranchName, t1.Region
FROM [192.168.101.75].IAP_System.dbo.OBRC t1 WITH (NOLOCK)
LEFT JOIN (
    SELECT LEFT(WhsCode, 4) AS [WHBranch],
           (CASE WHEN ISNULL(U_BRANCHCAT, '') = 'A' THEN 'PREMIUM' 
                 WHEN ISNULL(U_BRANCHCAT, '') = 'B' THEN 'STANDARD' 
                 ELSE '' END) AS [WHType]
    FROM OWHS
    GROUP BY LEFT(WhsCode, 4), 
             (CASE WHEN ISNULL(U_BRANCHCAT, '') = 'A' THEN 'PREMIUM' 
                   WHEN ISNULL(U_BRANCHCAT, '') = 'B' THEN 'STANDARD' 
                   ELSE '' END)
) t2 ON t2.WHBranch = t1.BranchCode COLLATE Database_Default WHERE t1.BranchName NOT IN ($excluded_branch_str)
AND t1.Region IS NOT NULL AND t1.Region <> ''
ORDER BY t1.BranchName");
        $fetch->execute();
        $fetchBranches = $fetch->fetchAll(PDO::FETCH_ASSOC);
    }
} else {

    // If no region is specified, fetch all branches
    $fetch = $conn->prepare(
        "SELECT t1.BranchName, t1.Region
FROM [192.168.101.75].IAP_System.dbo.OBRC t1 WITH (NOLOCK)
LEFT JOIN (
    SELECT LEFT(WhsCode, 4) AS [WHBranch],
           (CASE WHEN ISNULL(U_BRANCHCAT, '') = 'A' THEN 'PREMIUM' 
                 WHEN ISNULL(U_BRANCHCAT, '') = 'B' THEN 'STANDARD' 
                 ELSE '' END) AS [WHType]
    FROM OWHS
    GROUP BY LEFT(WhsCode, 4), 
             (CASE WHEN ISNULL(U_BRANCHCAT, '') = 'A' THEN 'PREMIUM' 
                   WHEN ISNULL(U_BRANCHCAT, '') = 'B' THEN 'STANDARD' 
                   ELSE '' END)
) t2 ON t2.WHBranch = t1.BranchCode COLLATE Database_Default WHERE t1.BranchName NOT IN ($excluded_branch_str)
AND t1.Region IS NOT NULL AND t1.Region <> '' ORDER BY t1.BranchName"
    );
    $fetch->execute();
    $fetchBranches = $fetch->fetchAll(PDO::FETCH_ASSOC);
}

try {
    foreach ($fetchBranches as $index => $branch) {
        $branchName = $branch['BranchName'];
        $region = $branch['Region'];
        echo $index + 1 . " - " . $branchName . ' - ' . $region . "<br>";
    }
} catch (PDOException $e) {
    echo $e->getMessage();
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
