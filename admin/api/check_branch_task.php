<?php

include("../../config/conn.php");

$checkBranchTasks = $conn->prepare("SELECT branch FROM tasks WHERE branch = :branch");
$checkBranchTasks->bindParam(":branch", $branch);
$checkBranchTasks->execute();

$result = '';
