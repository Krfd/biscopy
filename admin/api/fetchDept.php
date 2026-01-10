<?php

include("../../config/conn.php");

$department = isset($_GET['department']) ? $_GET['department'] : null;
$branch_status = isset($_GET['branch_status']) ? $_GET['branch_status'] : null;

try {
    $validDept = [];

    $dept = $conn->prepare("SELECT departments FROM dept");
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
            $placeholders = implode(',', array_fill(0, count($validDept), '?'));
            if (!empty($placeholders)) {
                $checkDeptQuery = "SELECT department FROM tasks WHERE department IN ($placeholders) AND branch_category = ?";
                $checkDept = $conn->prepare($checkDeptQuery);

                foreach ($validDept as $index => $departmentValue) {
                    $checkDept->bindValue($index + 1, $departmentValue);
                }
                $checkDept->bindValue(count($validDept) + 1, $branch_status); // RECENTLY ADDED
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
