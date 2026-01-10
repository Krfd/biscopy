<?php

include("../../config/conn.php");

$dept_id = $_POST['dept_id'];
$old_dept = trim($_POST['old_dept']);
$new_dept = trim($_POST['new_dept']);

$filterDept = $conn->prepare("SELECT departments FROM dept WHERE departments = :departments");
$filterDept->bindParam(":departments", $new_dept);
$filterDept->execute();
if ($filterDept->rowCount() > 0) {
    echo 'existed';
    exit();
}

if (!empty($new_dept)) {
    $rename_dept = $conn->prepare("UPDATE dept SET departments = :departments WHERE id = :id");
    $rename_dept->bindParam(":departments", $new_dept);
    $rename_dept->bindParam(":id", $dept_id);
    $rename_dept->execute();

    $update_dept = $conn->prepare("UPDATE [user] SET region = :region WHERE region = :old_dept");
    $update_dept->bindParam(":region", $new_dept);
    $update_dept->bindParam(":old_dept", $old_dept);
    $update_dept->execute();

    $tasks = $conn->prepare("UPDATE branch_tasks SET department = :department WHERE department = :old_dept");
    $tasks->bindParam(":department", $new_dept);
    $tasks->bindParam(":old_dept", $old_dept);
    $tasks->execute();

    $branch_tasks = $conn->prepare("UPDATE branch_tasks SET department = :department WHERE department = :old_dept");
    $branch_tasks->bindParam(":department", $new_dept);
    $branch_tasks->bindParam(":old_dept", $old_dept);
    $branch_tasks->execute();

    echo 'updated';
} else {
    echo "invalid";
}
