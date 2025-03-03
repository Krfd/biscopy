<?php

function errorHandler($errno, $errstr, $errfile, $errline)
{
    $logMessage = "[" . date("Y-m-d H:i:s") . "] Error: [$errno] $errstr in $errfile on line $errline" . PHP_EOL;
    file_put_contents('error_log.txt', $logMessage, FILE_APPEND);
}

set_error_handler("errorHandler");

$department = isset($_GET['department']) ? $_GET['department'] : null;
$branch = isset($_GET['branch']) ? $_GET['branch'] : null;

$servername = "192.168.101.68";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);

try {
    // Connect to the database
    $conn = new PDO(
        "sqlsrv:server=$servername;database=IAP_BPHUB;TrustServerCertificate=true",
        "sa",
        $password,
        $options
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $validDept = [];

    // FETCH DEPARTMENTS
    // $dept = $conn->prepare("SELECT departments FROM dept WHERE departments <> :departments");
    $dept = $conn->prepare("SELECT departments FROM dept");
    // $dept->bindParam(":departments", $department);
    $dept->execute();

    $fetchDept = $dept->fetchAll(PDO::FETCH_OBJ);

    if ($fetchDept) {
        foreach ($fetchDept as $dprt) {
            $validDept[] = $dprt->departments;
        }
    }

    $validDepartments = [];

    try {
        if (!empty($validDept)) {
            $placeholders = implode(',', array_fill(0, count($validDept), '?'));  // Generate placeholders for IN clause
            if (!empty($placeholders)) {
                $checkDeptQuery = "SELECT department FROM tasks WHERE department IN ($placeholders) AND branch = ?";
                $checkDept = $conn->prepare($checkDeptQuery);

                foreach ($validDept as $index => $departmentValue) {
                    $checkDept->bindValue($index + 1, $departmentValue);
                }
                $checkDept->bindValue(count($validDept) + 1, $branch);
                $checkDept->execute();

                $existingDepartments = $checkDept->fetchAll(PDO::FETCH_COLUMN);
            } else {
                $existingDepartments = [];
            }
        } else {
            $existingDepartments = [];
        }
    } catch (PDOException $e) {
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }

    if (isset($existingDepartments)) {
        $validDepartments = $existingDepartments; // Update the validDepartments array

        // Create a department container with placeholders for the valid departments
        $deptContainer = implode(',', array_fill(0, count($validDepartments), '?'));

        if (!empty($deptContainer)) {
            // Prepare the query to fetch users for the valid departments
            $fetch = $conn->prepare("SELECT user_id, region FROM [user] WHERE region IN ($deptContainer) AND region != '' ORDER BY region");

            // Bind the valid departments to the prepared statement
            foreach ($validDepartments as $index => $departmentValue) {
                $fetch->bindValue(
                    $index + 1,
                    $departmentValue
                );
            }

            $fetch->execute();

            $fetchDepartments = $fetch->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $fetchDepartments = [];
        }

        header('Content-Type: application/json');
        echo json_encode(['options' => $fetchDepartments]);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['options' => []]);
    }
} catch (PDOException $e) {
    error_log("Department Fetched: " . $department);
    echo json_encode(['error' => 'Failed to execute the database query: ' . $e->getMessage()]);
}
