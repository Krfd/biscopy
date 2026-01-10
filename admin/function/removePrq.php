<?php

include("../../config/conn.php");

if (!isset($_GET['id']) || !isset($_GET['user_id']) || !isset($_GET['task'])) {
    echo "Invalid request";
    exit();
}

$task_id = $_GET['id'];
$user_id = $_GET['user_id'];
$id = $_GET['task'];

// Fetch the prq value from the database
$tasks = $conn->prepare("SELECT prq FROM tasks WHERE user_id = :user_id AND id = :id");
$tasks->bindParam(":user_id", $user_id);
$tasks->bindParam(":id", $id);
$tasks->execute();

$fetchTasks = $tasks->fetchAll(PDO::FETCH_OBJ);

try {
    if ($fetchTasks) {
        foreach ($fetchTasks as $prq) {
            $prq = $prq->prq;

            // Split the prq value based on commas (if prq is a string like '1,2,3')
            $prqArray = explode(',', $prq);

            // Remove the $task_id from the array
            $prqArray = array_filter($prqArray, function ($value) use ($task_id) {
                return trim((string)$value) !== (string)$task_id; // Ensure strict comparison
            });

            // Ensure prqArray is not empty before accessing its first element
            if (!empty($prqArray)) {
                // Check if there's only one value left and it matches the task_id
                if (count($prqArray) == 1 && (int)$prqArray[0] === $task_id) {
                    // Option 1: Set prq to NULL (keep the row, but clear the prq column)
                    $update = $conn->prepare("UPDATE tasks SET prq = '', prqDept = '' WHERE user_id = :user_id AND id = :id");
                } else {
                    // If the array is not empty, join the array back to a string and update prq
                    $updatedPrq = implode(',', $prqArray);

                    // Update the database with the modified prq
                    $update = $conn->prepare("UPDATE tasks SET prq = :prq WHERE user_id = :user_id AND id = :id");
                    $update->bindParam(":prq", $updatedPrq);
                }
            } else {
                // Handle the case where the array is empty (no task_id found)
                $update = $conn->prepare("UPDATE tasks SET prq = '', prqDept = '' WHERE user_id = :user_id AND id = :id");
            }

            // Bind parameters for user_id and id
            $update->bindParam(":user_id", $user_id);
            $update->bindParam(":id", $id);

            // Execute the query
            if (isset($update) && $update->execute()) {
                echo "removed";
            } else {
                echo "error";
            }
        }
    } else {
        echo "No tasks found for the given user_id and id.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
