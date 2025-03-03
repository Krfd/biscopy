<?php

include("config.php");

if (!$conn) {
    echo "Connection failed!";
}

// Check if the form has been submitted
if (isset($_POST['taskInput'], $_POST['taskId'], $_POST['descInput'])) {
    try {
        $taskId = trim($_POST['taskId']);  // Task ID
        $newTaskName = trim($_POST['taskInput']);  // New task name
        $newDescription = trim($_POST['descInput']);  // New Description

        $stmt = $conn->prepare("UPDATE tasks SET tasks = :tasks, description = :description WHERE id = :id");
        $stmt->bindParam(':tasks', $newTaskName);
        $stmt->bindParam(':description', $newDescription);
        $stmt->bindParam(':id', $taskId);
        $stmt->execute();

        echo "updated";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }
} else {
    echo "Hello world";
}
