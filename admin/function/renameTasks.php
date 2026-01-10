<?php

include("../../config/conn.php");

// Check if the form has been submitted
if (isset($_POST['taskInput'], $_POST['taskId'], $_POST['descInput'], $_POST['month'], $_POST['day'], $_POST['year'])) {
    try {
        $taskId = trim($_POST['taskId']);  // Task ID
        $newTaskName = trim($_POST['taskInput']);  // New task name
        $newDescription = trim($_POST['descInput']);  // New Description
        $newMonth = $_POST['month'];  // New Month
        $newDay = $_POST['day'];  // New Day
        $newYear = $_POST['year'];  // New Year
        $dateObj = DateTime::createFromFormat('Y-n-j', "$newYear-$newMonth-$newDay");
        $proj_date = $dateObj->format('F j, Y');

        $selectedDate = clone $dateObj;
        $selectedDate->setTime(0, 0, 0);

        $currentDate = new DateTime();
        $currentDate->setTime(0, 0, 0);

        // Calculate difference
        $interval = $currentDate->diff($selectedDate);

        // Convert to integer number of days (positive or negative)
        $duration = (int)$interval->format('%r%a');

        $stmt = $conn->prepare("UPDATE tasks SET tasks = :tasks, duration = :duration, status = 0, task_status = NULL, description = :description, proj_date = :proj_date, modified = SYSDATETIME() WHERE id = :id");
        $stmt->bindParam(':tasks', $newTaskName);
        $stmt->bindParam(":duration", $duration);
        $stmt->bindParam(':description', $newDescription);
        $stmt->bindParam(":proj_date", $proj_date);
        $stmt->bindParam(':id', $taskId);
        $stmt->execute();

        echo "updated";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    }
} else {
    echo "Required fields are missing!";
}
