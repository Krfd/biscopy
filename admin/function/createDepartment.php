<?php

include("../../config/conn.php");

// ADD DEPARTMENT
$dept = trim($_POST['dept']);

try {

    $checkDept = $conn->prepare("SELECT departments FROM dept WHERE departments = :departments");
    $checkDept->bindParam(":departments", $dept);
    $checkDept->execute();

    $fetchDept = $checkDept->fetchAll(PDO::FETCH_OBJ);

    if (count($fetchDept) > 0) {
        echo "exists";
    } else {
        $insertDept = $conn->prepare("INSERT INTO dept (departments, removed) VALUES (:departments, 0)");
        $insertDept->bindParam(":departments", $dept);
        $insertDept->execute();

        echo "added";
    }
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
}
