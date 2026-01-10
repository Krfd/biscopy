<?php
// header('Content-Type: application/json');
// include("../config/conn.php");

// date_default_timezone_set('Asia/Manila');

// try {
//     $formQuery = $conn->prepare("SELECT id, branch, modified, target_date, mnth, yr, user_id FROM form WHERE started = 1");
//     $formQuery->execute();
//     $forms = $formQuery->fetchAll(PDO::FETCH_ASSOC);

//     if (empty($forms)) {
//         echo json_encode(['success' => false, 'message' => 'No proposals found']);
//         exit;
//     }

//     $taskQuery = $conn->prepare("SELECT id, prq, supervisor, branch_category, department, modified, duration FROM tasks WHERE prq IS NOT NULL");
//     $taskQuery->execute();
//     $tasks = $taskQuery->fetchAll(PDO::FETCH_ASSOC);

//     $latestPerBranch = [];
//     $delayedBranches = [];

//     foreach ($forms as $form) {
//         $branch = $form['branch'];
//         $latest = new DateTime($form['modified']);

//         foreach ($tasks as $task) {
//             if ($task['prq'] == $form['id']) {
//                 $taskModified = new DateTime($task['modified']);
//                 if ($taskModified > $latest) {
//                     $latest = $taskModified;
//                 }

//                 $currentDate = new DateTime();
//                 $daysPassed = $taskModified->diff($currentDate)->days;

//                 $requiredStatus = ($daysPassed / $task['duration']) * 100;

//                 $branchTaskQuery = $conn->prepare("SELECT task_status FROM branch_tasks WHERE task_id = :task_id AND branch = :branch");
//                 $branchTaskQuery->bindParam(':task_id', $task['prq']);
//                 $branchTaskQuery->bindParam(':branch', $branch);
//                 $branchTaskQuery->execute();

//                 $branchTask = $branchTaskQuery->fetch(PDO::FETCH_ASSOC);
//                 $actualStatus = $branchTask['task_status'] ?? 0;

//                 if ($requiredStatus > $actualStatus) {
//                     $delayedBranches[$branch][] = $form;
//                 }
//             }
//         }

//         if (!isset($latestPerBranch[$branch]) || $latest > $latestPerBranch[$branch]) {
//             $latestPerBranch[$branch] = $latest;
//         }
//     }

//     $updatedBranches = [];

//     foreach ($delayedBranches as $branch => $branchForms) {
//         // Check if the branch has an existing assessment record and if it was modified today
//         $checkAssessment = $conn->prepare("SELECT id, updateCounter, totalPeriod, modified FROM assessment WHERE branch = :branch");
//         $checkAssessment->bindParam(':branch', $branch);
//         $checkAssessment->execute();
//         $existingAssessment = $checkAssessment->fetch(PDO::FETCH_ASSOC);

//         // Get the last modified date and target_date from the form table
//         $formQuery = $conn->prepare("SELECT modified, target_date FROM form WHERE branch = :branch");
//         $formQuery->bindParam(':branch', $branch);
//         $formQuery->execute();
//         $formData = $formQuery->fetch(PDO::FETCH_ASSOC);

//         $lastModified = new DateTime($formData['modified']);
//         $today = new DateTime();
//         $targetDateUpdatedToday = ($formData['target_date'] && $lastModified->format('Y-m-d') === $today->format('Y-m-d'));

//         // If assessment exists and was updated today, skip the update
//         if ($existingAssessment && $existingAssessment['modified'] && (new DateTime($existingAssessment['modified']))->format('Y-m-d') === $today->format('Y-m-d')) {
//             continue; // Skip if it has been updated today
//         }

//         // Process the forms for this branch
//         foreach ($branchForms as $form) {
//             $relatedTask = null;

//             // Find the related task for the form
//             foreach ($tasks as $task) {
//                 if ($task['prq'] == $form['id']) {
//                     $relatedTask = $task;
//                     break;
//                 }
//             }

//             if ($relatedTask) {
//                 try {
//                     // If no assessment exists for this branch, insert a new one
//                     if (!$existingAssessment) {
//                         // Insert a new assessment record if it doesn't exist
//                         $insertAssessment = $conn->prepare("INSERT INTO assessment 
//                     (user_id, task_id, branch, supervisor, dept, totalPeriod, branchCat, links, updateCounter, modified)
//                     VALUES (:user_id, :task_id, :branch, :supervisor, :dept, :totalPeriod, :branchCat, :links, 1, SYSDATETIME())");

//                         $newTotalPeriod = 1;  // Explicitly set totalPeriod to 1 for new assessments

//                         $insertAssessment->bindParam(":user_id", $form['user_id']);
//                         $insertAssessment->bindParam(":task_id", $form['id']);
//                         $insertAssessment->bindParam(":branch", $branch);
//                         $insertAssessment->bindParam(":supervisor", $relatedTask['supervisor']);
//                         $insertAssessment->bindParam(":dept", $relatedTask['department']);
//                         $insertAssessment->bindParam(":totalPeriod", $newTotalPeriod, PDO::PARAM_INT);
//                         $insertAssessment->bindParam(":branchCat", $relatedTask['branch_category']);
//                         $links = is_array($relatedTask['prq']) ? implode(',', $relatedTask['prq']) : $relatedTask['prq'];
//                         $insertAssessment->bindParam(":links", $links);
//                         $insertAssessment->execute();

//                         // After inserting, update the target_date in the form table if it's not updated today
//                         if (!$targetDateUpdatedToday) {
//                             $updateTargetDateQuery = $conn->prepare("UPDATE form
//                         SET target_date = CASE WHEN target_date = 31 THEN 1 ELSE target_date + 1 END
//                         WHERE branch = :branch");
//                             $updateTargetDateQuery->bindParam(':branch', $branch);
//                             $updateTargetDateQuery->execute();
//                         }
//                     } else {
//                         // If assessment exists, check if an update is needed (e.g., increment totalPeriod)
//                         if ($existingAssessment['modified']) {
//                             $existingAssessmentModified = new DateTime($existingAssessment['modified']);
//                             $existingAssessmentDay = $existingAssessmentModified->format('Y-m-d');

//                             // Only update if the assessment has NOT been modified today
//                             if ($existingAssessmentDay !== $today->format('Y-m-d')) {
//                                 // Ensure totalPeriod is not null. If it's null, set it to 1
//                                 $newTotalPeriod = isset($existingAssessment['totalPeriod']) && $existingAssessment['totalPeriod'] !== null
//                                     ? $existingAssessment['totalPeriod'] + 1
//                                     : 1;

//                                 // Update the totalPeriod only if it has actually changed
//                                 if ($newTotalPeriod != $existingAssessment['totalPeriod']) {
//                                     $newCount = $existingAssessment['updateCounter'] + 1;

//                                     // Update the assessment with the new totalPeriod and updateCounter
//                                     $updateAssessment = $conn->prepare("UPDATE assessment
//                                 SET updateCounter = :count,
//                                     totalPeriod = :totalPeriod,
//                                     modified = SYSDATETIME()
//                                 WHERE id = :id");

//                                     $updateAssessment->bindParam(':count', $newCount, PDO::PARAM_INT);
//                                     $updateAssessment->bindParam(':totalPeriod', $newTotalPeriod, PDO::PARAM_INT);
//                                     $updateAssessment->bindParam(':id', $existingAssessment['id'], PDO::PARAM_INT);
//                                     $updateAssessment->execute();

//                                     // After updating, update the target_date in the form table if it's not updated today
//                                     if (!$targetDateUpdatedToday) {
//                                         $updateTargetDateQuery = $conn->prepare("UPDATE form
//                                     SET target_date = CASE WHEN target_date = 31 THEN 1 ELSE target_date + 1 END
//                                     WHERE branch = :branch");
//                                         $updateTargetDateQuery->bindParam(':branch', $branch);
//                                         $updateTargetDateQuery->execute();
//                                     }
//                                 }
//                             }
//                         }
//                     }
//                 } catch (PDOException $e) {
//                     errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
//                 }
//             }
//         }
//     }











//     foreach ($latestPerBranch as $branch => $dt) {
//         $latestPerBranch[$branch] = $dt->format('Y-m-d H:i:s');
//     }

//     echo json_encode(['success' => true, 'Latest Modified' => $latestPerBranch]);
// } catch (PDOException $e) {
//     errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
//     // echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
//     exit;
// }


header('Content-Type: application/json');
include("../config/conn.php");

date_default_timezone_set('Asia/Manila');

try {
    $formQuery = $conn->prepare("SELECT id, branch, modified, target_date, mnth, yr, user_id FROM form WHERE started = 1");
    $formQuery->execute();
    $forms = $formQuery->fetchAll(PDO::FETCH_ASSOC);

    if (empty($forms)) {
        echo json_encode(['success' => false, 'message' => 'No proposals found']);
        exit;
    }

    $taskQuery = $conn->prepare("SELECT id, prq, supervisor, branch_category, department, modified, duration FROM tasks WHERE prq IS NOT NULL");
    $taskQuery->execute();
    $tasks = $taskQuery->fetchAll(PDO::FETCH_ASSOC);

    $latestPerBranch = [];
    $delayedBranches = [];

    foreach ($forms as $form) {
        $branch = $form['branch'];
        $latest = new DateTime($form['modified']);

        foreach ($tasks as $task) {
            if ($task['prq'] == $form['id']) {
                $taskModified = new DateTime($task['modified']);
                if ($taskModified > $latest) {
                    $latest = $taskModified;
                }

                $currentDate = new DateTime();
                $daysPassed = $taskModified->diff($currentDate)->days;

                $requiredStatus = ($daysPassed / $task['duration']) * 100;

                $branchTaskQuery = $conn->prepare("SELECT task_status FROM branch_tasks WHERE task_id = :task_id AND branch = :branch");
                $branchTaskQuery->bindParam(':task_id', $task['prq']);
                $branchTaskQuery->bindParam(':branch', $branch);
                $branchTaskQuery->execute();

                $branchTask = $branchTaskQuery->fetch(PDO::FETCH_ASSOC);
                $actualStatus = $branchTask['task_status'] ?? 0;

                if ($requiredStatus > $actualStatus) {
                    $delayedBranches[$branch][] = $form;
                }
            }
        }

        if (!isset($latestPerBranch[$branch]) || $latest > $latestPerBranch[$branch]) {
            $latestPerBranch[$branch] = $latest;
        }
    }

    $updatedBranches = [];
    foreach ($delayedBranches as $branch => $branchForms) {
        $checkAssessment = $conn->prepare("SELECT id, updateCounter, totalPeriod, modified FROM assessment WHERE branch = :branch");
        $checkAssessment->bindParam(':branch', $branch);
        $checkAssessment->execute();
        $existingAssessment = $checkAssessment->fetch(PDO::FETCH_ASSOC);

        $formQuery = $conn->prepare("SELECT modified, target_date FROM form WHERE branch = :branch");
        $formQuery->bindParam(':branch', $branch);
        $formQuery->execute();
        $formData = $formQuery->fetch(PDO::FETCH_ASSOC);

        $lastModified = new DateTime($formData['modified']);
        $today = new DateTime();
        $targetDateUpdatedToday = ($formData['target_date'] && $lastModified->format('Y-m-d') === $today->format('Y-m-d'));

        if ($existingAssessment && $existingAssessment['modified'] && (new DateTime($existingAssessment['modified']))->format('Y-m-d') === $today->format('Y-m-d')) {
            continue;
        }

        foreach ($branchForms as $form) {
            $relatedTask = null;

            foreach ($tasks as $task) {
                if ($task['prq'] == $form['id']) {
                    $relatedTask = $task;
                    break;
                }
            }

            if ($relatedTask) {
                try {
                    if (!$existingAssessment) {
                        $insertAssessment = $conn->prepare("INSERT INTO assessment 
                            (user_id, task_id, branch, supervisor, dept, totalPeriod, branchCat, links, updateCounter, modified)
                            VALUES (:user_id, :task_id, :branch, :supervisor, :dept, :totalPeriod, :branchCat, :links, 1, SYSDATETIME())");

                        $newTotalPeriod = 1;

                        $insertAssessment->bindParam(":user_id", $form['user_id']);
                        $insertAssessment->bindParam(":task_id", $form['id']);
                        $insertAssessment->bindParam(":branch", $branch);
                        $insertAssessment->bindParam(":supervisor", $relatedTask['supervisor']);
                        $insertAssessment->bindParam(":dept", $relatedTask['department']);
                        $insertAssessment->bindParam(":totalPeriod", $newTotalPeriod, PDO::PARAM_INT);
                        $insertAssessment->bindParam(":branchCat", $relatedTask['branch_category']);
                        $links = is_array($relatedTask['prq']) ? implode(',', $relatedTask['prq']) : $relatedTask['prq'];
                        $insertAssessment->bindParam(":links", $links);
                        $insertAssessment->execute();

                        if (!$targetDateUpdatedToday) {
                            $updateTargetDateQuery = $conn->prepare("UPDATE form
                                SET target_date = CASE WHEN target_date = 31 THEN 1 ELSE target_date + 1 END
                                WHERE branch = :branch");
                            $updateTargetDateQuery->bindParam(':branch', $branch);
                            $updateTargetDateQuery->execute();
                        }
                    } else {
                        if ($existingAssessment['modified']) {
                            $existingAssessmentModified = new DateTime($existingAssessment['modified']);
                            $existingAssessmentDay = $existingAssessmentModified->format('Y-m-d');

                            if ($existingAssessmentDay !== $today->format('Y-m-d')) {
                                $newTotalPeriod = isset($existingAssessment['totalPeriod']) && $existingAssessment['totalPeriod'] !== null
                                    ? $existingAssessment['totalPeriod'] + 1
                                    : 1;

                                if ($newTotalPeriod != $existingAssessment['totalPeriod']) {
                                    $newCount = $existingAssessment['updateCounter'] + 1;

                                    $updateAssessment = $conn->prepare("UPDATE assessment
                                        SET updateCounter = :count,
                                            totalPeriod = :totalPeriod,
                                            modified = SYSDATETIME()
                                        WHERE id = :id");

                                    $updateAssessment->bindParam(':count', $newCount, PDO::PARAM_INT);
                                    $updateAssessment->bindParam(':totalPeriod', $newTotalPeriod, PDO::PARAM_INT);
                                    $updateAssessment->bindParam(':id', $existingAssessment['id'], PDO::PARAM_INT);
                                    $updateAssessment->execute();

                                    if (!$targetDateUpdatedToday) {
                                        $updateTargetDateQuery = $conn->prepare("UPDATE form
                                            SET target_date = CASE WHEN target_date = 31 THEN 1 ELSE target_date + 1 END
                                            WHERE branch = :branch");
                                        $updateTargetDateQuery->bindParam(':branch', $branch);
                                        $updateTargetDateQuery->execute();
                                    }
                                }
                            }
                        }
                    }
                } catch (PDOException $e) {
                    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
                }
            }
        }
    }

    foreach ($latestPerBranch as $branch => $dt) {
        $latestPerBranch[$branch] = $dt->format('Y-m-d H:i:s');
    }

    echo json_encode(['success' => true, 'Latest Modified' => $latestPerBranch]);
} catch (PDOException $e) {
    errorHandler(E_WARNING, $e->getMessage(), $e->getFile(), $e->getLine());
    exit;
}
