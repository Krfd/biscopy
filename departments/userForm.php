<?php
include("functions/config.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proposal</title>
    <!-- Icon -->
    <link rel="icon" href="../icons/logo.jpg" />

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css" />

    <!-- INPUT SHADOW CSS -->
    <link rel="stylesheet" href="css/shadow.css" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../lib/css/bootstrap.min.css" />

    <!-- Alerts -->
    <link rel="stylesheet" href="../lib/sweetalert/dist/sweetalert2.min.css" />

    <!-- BOOTSTRAP ICONS -->
    <link href="../lib/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        .form-control,
        .form-select {
            border: 0px solid transparent;
            outline: 0.3px solid grey;
            box-shadow: 5px 5px transparent;
        }

        .form-control:focus,
        .form-select:focus {
            border: 0px solid #333333;
            outline: 0.3px solid #333333;
            box-shadow: 5px 5px #333333;
        }

        body {
            background: #e4e9f7;
        }
    </style>
</head>

<body>
    <?php

    $taskContainer = $conn->prepare("SELECT id, user_id, supervisor, branch, tasks, prqDept, prq, description, created FROM tasks WHERE user_id = :user_id");
    $taskContainer->bindParam(":user_id", $user_id);
    $taskContainer->execute();

    $fetchTaskLists = $taskContainer->fetchAll(PDO::FETCH_OBJ);

    if ($fetchTaskLists) {
        foreach ($fetchTaskLists as $taskItem) {
            $taskId = $taskItem->id;
            $taskUser_id = $taskItem->user_id;
            $taskSup = $taskItem->supervisor;
            $taskBranch = $taskItem->branch;
            $mainTask = $taskItem->tasks;
            $prqDept = $taskItem->prqDept;
            $prq = $taskItem->prq;
            $description = $taskItem->description;

            if (is_array($prq)) {
                $prq = implode(",", $prq);
            } else {
                $prq = (string) $prq;
            }

            if (is_array($prqDept)) {
                $prqDept = implode(",", $prqDept);
            } else {
                $prqDept = (string) $prqDept;
            }
    ?>
            <div
                class="modal p-4 py-md-5 fade"
                tabindex="-1"
                role="dialog"
                id="task_<?php echo $taskId ?>">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content rounded-3 shadow">
                        <form method="post" id="updateTask_<?php echo $taskId ?>">
                            <input type="hidden" name="taskId" value="<?php echo $taskId ?>">
                            <input type="hidden" name="taskUserId" value="<?php echo $taskUser_id ?>">
                            <div class="modal-body text-start mx-auto">
                                <div class="d-flex justify-content-between w-100">
                                    <h5 class="mb-0 fw-bold text-center w-100">Update Task</h5>
                                </div>
                                <hr>
                                <div class="mt-3 p-2">
                                    <h3 class="fw-semibold">
                                        Task:
                                        <?php echo $mainTask ?>
                                    </h3>
                                    <p class="text-secondary-emphasis"><span class="fw-bold">Note:</span> <?php echo $description ?></p>
                                    <?php

                                    if (empty($prqDept)) {
                                        $sql = "SELECT id, user_id, department, tasks, status FROM tasks WHERE user_id = :user_id AND status != 100";
                                        $checkPrq = $conn->prepare($sql);
                                        $checkPrq->bindParam(":user_id", $prqDept);  // bind single user_id if no $prq
                                    } else {
                                        // Convert the comma-separated string into an array
                                        $prqDeptArray = explode(',', $prqDept);

                                        // Prepare the SQL query with a placeholder for each user_id
                                        $placeholdersUserIds = implode(',', array_fill(0, count($prqDeptArray), '?'));

                                        // Handle $prq (task IDs) - we assume $prq is a comma-separated string of IDs
                                        $prqArray = explode(',', $prq);
                                        $placeholdersTaskIds = implode(',', array_fill(0, count($prqArray), '?'));

                                        // Build the final SQL query
                                        $sql = "SELECT id, user_id, department, tasks, status FROM tasks WHERE user_id IN ($placeholdersUserIds) AND id IN ($placeholdersTaskIds) AND status != 100";

                                        // Prepare the SQL statement
                                        $checkPrq = $conn->prepare($sql);

                                        // Bind the user_id parameters
                                        foreach ($prqDeptArray as $index => $user_Id) {
                                            $checkPrq->bindValue($index + 1, $user_Id, PDO::PARAM_INT);
                                        }

                                        // Bind the task ID parameters
                                        foreach ($prqArray as $index => $task_id) {
                                            $checkPrq->bindValue(count($prqDeptArray) + $index + 1, $task_id, PDO::PARAM_INT);
                                        }
                                    }

                                    $checkPrq->execute();

                                    $fetchPrq = $checkPrq->fetchAll(PDO::FETCH_OBJ);

                                    if ($fetchPrq) {
                                        echo '<h5 class="text-danger fw-bold">Prerequisites:</h5>';
                                        foreach ($fetchPrq as $prerequisite) {
                                            $prq_id = $prerequisite->id;
                                            $prq_userId = $prerequisite->user_id;
                                            $prq_dept = $prerequisite->department;
                                            $prq_tasks = $prerequisite->tasks;
                                            $prq_status = $prerequisite->status;

                                            $target = 100 - $prq_status;

                                            if (isset($prq_status)) {
                                                if ($prq_status <= 33) {
                                                    $bg = 'bg-danger';
                                                } else if ($prq_status <= 66) {
                                                    $bg = 'bg-warning';
                                                } else {
                                                    $bg = 'bg-primary';
                                                }
                                            }
                                            echo '<div class="accordion" id="prq_accordion_' . $prq_userId . '">
                                                    <div class="accordion-item mt-2 shadow-sm">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" aria-expanded="true" data-bs-target="#task_' . $prq_id . '" aria-controls="task_' . $prq_id . '">
                                                                ' . $prq_dept . ' - ' . $prq_tasks . '
                                                            </button>
                                                        </h2>
                                                        <div id="task_' . $prq_id . '" class="accordion-collapse collapse show" data-bs-parent="#prq_accordion_' . $prq_userId . '">
                                                            <div class="accordion-body">
                                                                <div class="d-flex align-items-center rounded-1">
                                                                    <small class="mr-2 mb-0 fw-semibold">Progress:</small>
                                                                    <div class="progress mb-0 ms-2" role="progressbar" aria-label="Animated striped example" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" id="progress-bar" style="flex-grow: 1;">
                                                                        <div class="progress-bar progress-bar-striped progress-bar-animated ' . $bg . '" style="width: ' . $prq_status . '%;">' . $prq_status . '%</div>
                                                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: ' . $target . '%"> Remaining ' . $target . '%</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                 </div>';
                                        }
                                    } else {
                                    ?>
                                        <div class="mt-3 d-flex flex-column flex-md-row">
                                            <h5 class="fw-semibold">Mark this task as:</h5>
                                            <select name="status" class="form-select col ms-md-3" id="status_<?php echo $taskId ?>">
                                                <option value="processing">Processing</option>
                                                <option value="100">Completed</option>
                                            </select>
                                        </div>
                                        <div class="d-flex align-items-center gap-2" id="progressContainer_<?php echo $taskId ?>">
                                            <label for="customRange_<?php echo $taskId ?>" class="form-label">Rate the progress:</label>
                                            <input type="range" class="form-range col" id="customRange_<?php echo $taskId ?>" name="progress">
                                            <span id="progressPercentage_<?php echo $taskId ?>" class="ms-2">0%</span>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                            <?php

                            if (!$fetchPrq) {
                            ?>
                                <div class="modal-footer flex-nowrap p-0">
                                    <button type="submit" name="updateTask" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0 border-end fw-semibold" id="save_<?php echo $taskId ?>">Save</button>
                                    <button type="button" class="btn btn-link fs-6 text-decoration-none col-6 py-3 m-0 rounded-0"
                                        data-bs-dismiss="modal" id="cancel_<?php echo $taskId ?>">Cancel</button>
                                </div>
                            <?php
                            }

                            ?>
                        </form>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                // FOR PROGRESS BAR
                                const rangeInput = document.getElementById('customRange_<?php echo $taskId ?>');
                                const progressPercentage = document.getElementById('progressPercentage_<?php echo $taskId ?>');

                                if (rangeInput) {
                                    rangeInput.value = 0;
                                }


                                if (rangeInput) {
                                    function setTrackColor(value) {
                                        let color;
                                        if (value <= 33) {
                                            color = '#dc3545';
                                        } else if (value <= 66) {
                                            color = '#ffc107';
                                        } else {
                                            color = '#007bff';
                                        }
                                        rangeInput.style.background = `linear-gradient(to right, ${color} ${value}%, #ddd ${value}%)`;
                                    }

                                    rangeInput.addEventListener('input', function() {
                                        const percentage = rangeInput.value;
                                        progressPercentage.textContent = percentage + '%';
                                        setTrackColor(percentage); // Update the track color dynamically
                                    });
                                    setTrackColor(0);
                                }

                                const optionsContainer = document.getElementById('status_<?php echo $taskId ?>');

                                if (optionsContainer) {
                                    optionsContainer.addEventListener("change", function() {
                                        const progressContainer = document.getElementById("progressContainer_<?php echo $taskId ?>");
                                        if (optionsContainer.value === "100") {
                                            progressContainer.classList.add("d-none");
                                        } else {
                                            progressContainer.classList.remove("d-none")
                                        }
                                    })
                                }
                            })
                        </script>
                    </div>
                </div>
            </div>
        <?php
        }
    }

    $rm_id = isset($_GET['rm_id']) ? htmlspecialchars($_GET['rm_id']) : '';
    $proposal_id = isset($_GET['form_id']) ? htmlspecialchars($_GET['form_id']) : '';

    $userProposal = $conn->prepare("SELECT * FROM form WHERE id = :id AND user_id = :user_id");
    $userProposal->bindParam(":id", $proposal_id);
    $userProposal->bindParam(":user_id", $rm_id);
    $userProposal->execute();

    $fetchUserProposal = $userProposal->fetchAll(PDO::FETCH_OBJ);

    if ($fetchUserProposal) {
        foreach ($fetchUserProposal as $form) {

            $userId = $form->user_id;
            $branch = $form->branch;
            $rm = $form->manager;
            $branch_status = $form->branch_status;
            $area = $form->area;
            $ownership = $form->ownership;
            $target_date = $form->target_date;
            $mnth = $form->mnth;
            $yr = $form->yr;
            $company = $form->company;
            $st = $form->street;
            $bldg = $form->building;
            $brgy = $form->brgy;
            $mncplty = $form->municipality;
            $prov = $form->province;
            $zip_code = $form->zip_code;
            $bank = $form->bank;
            $distance = $form->distance;
            $telcom = $form->telcom;
            $lot = $form->lot;
            $frontage = $form->frontage;

            $map = $form->mapView;
            $front = $form->frontView;
            $right = $form->rightView;
            $rear = $form->rearView;
            $left = $form->leftView;
            $landmark = $form->landmark;

            $dissect = explode(", ", $landmark);
            $mapView = '../users/' . $userId . ' - ' . $rm . '/' . $userId . ' - ' . $branch . '/map/' . $map;
            $frontView = '../users/' . $userId . ' - ' . $rm . '/' . $userId . ' - ' . $branch . '/front/' . $front;
            $rightView = '../users/' . $userId . ' - ' . $rm . '/' . $userId . ' - ' . $branch . '/right/' . $right;
            $rearView = '../users/' . $userId . ' - ' . $rm . '/' . $userId . ' - ' . $branch . '/rear/' . $rear;
            $leftView = '../users/' . $userId . ' - ' . $rm . '/' . $userId . ' - ' . $branch . '/left/' . $left;
            $root = '../users/' . $userId . ' - ' . $rm . '/' . $userId . ' - ' . $branch . '/landmark/';
        ?>
            <div class="d-flex flex-column flex-md-row align-items-start mx-auto min-vh-100">
                <div class="d-none d-md-block py-3 py-md-0 px-3 px-md-0 pt-md-5">
                    <a href="proposals.php" class="clearfix ms-1 ms-md-5">
                        <button class="btn bg-light rounded-5 px-3 fw-bold shadow-sm" style="padding: 12px;" data-bs-toggle="popover" title="Return">
                            <i class="bi bi-arrow-left text-dark"></i>
                        </button>
                    </a>
                </div>
                <div class="col-md-11 d-flex flex-column flex-md-row gap-3 justify-content-between align-items-start px-3 px-md-5 py-3 py-md-5">
                    <div class="bg-light d-block rounded-2 shadow-sm col">
                        <div class="p-3">
                            <div class="d-flex flex-row border-3 border-bottom pb-2">
                                <a href="proposals.php" class="d-md-none">
                                    <button class="btn rounded-5 fw-bold shadow-sm" style="padding: 6px 10px;" data-bs-toggle="popover" title="Return">
                                        <i class="bi bi-arrow-left text-dark"></i>
                                    </button>
                                </a>
                                <h1 class="fw-bold ms-4 ms-md-0 p-0">Proposal Info</h1>
                            </div>
                            <div class="d-flex flex-column mt-3">
                                <div class="fw-semibold">
                                    <h4 class="text-start">Target Date: <strong class="text-danger"><?php echo $mnth . ' ' . $target_date . ', ' . $yr ?></strong></p>
                                </div>
                                <div class="d-flex flex-column flex-md-row column-gap-3">
                                    <div class="col d-flex flex-column gap-1">
                                        <div>Branch: <strong><?php echo $branch ?></strong></div>
                                        <div>Branch Type: <strong><?php echo $branch_status ?></strong></div>
                                        <div>Lot Area: <strong><?php echo $lot ?> sqms.</strong></div>
                                        <div>Province: <strong><?php echo $prov ?></strong></div>
                                        <div>Barangay: <strong><?php echo $brgy ?></strong></div>
                                        <div>Street: <strong><?php echo $st ?></strong></div>
                                        <div>Company: <strong><?php echo $company ?></strong></div>
                                        <div>Banks:
                                            <?php

                                            if (!empty($bank)) {
                                                $bank = explode(", ", $bank);
                                                foreach ($bank as $bnk) {
                                                    echo '<strong>' . $bnk . '</strong>';
                                                }
                                            } else {
                                                echo '<strong>N/A</strong>';
                                            }

                                            ?>
                                        </div>
                                        <div>
                                            Telco:
                                            <?php

                                            if (!empty($telcom)) {
                                                $telcom = explode(", ", $telcom);
                                                foreach ($telcom as $tl) {
                                                    echo '<strong>' . $tl . '</strong>';
                                                }
                                            } else {
                                                echo '<strong>N/A</strong>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col d-flex flex-column gap-1">
                                        <div>Area/Region: <strong><?php echo $area ?></strong></div>
                                        <div>Asset: <strong><?php echo $ownership ?></strong></div>
                                        <div>Frontage: <strong><?php echo $frontage ?> sqms.</strong></div>
                                        <div>Municipality: <strong><?php echo $mncplty ?></strong></div>
                                        <div>Zip Code: <strong><?php echo $zip_code ?></strong></div>
                                        <div>Bldg. Name: <strong><?php echo $bldg ?></strong></div>
                                        <div id="accordion">
                                            <div class="card shadow-sm">
                                                <a class="btn" data-bs-toggle="collapse" href="#collapseOne">
                                                    View Images
                                                </a>
                                                <div id="collapseOne" class="collapse" data-bs-parent="#accordion">
                                                    <div class="p-3">
                                                        <div>Google Map: <a href="<?php echo $mapView; ?>" target="_blank"><?php echo $map; ?></a></div>
                                                        <div>Front: <a href="<?php echo $frontView; ?>" target="_blank"><?php echo $front; ?></a></div>
                                                        <div>Right: <a href="<?php echo $rightView; ?>" target="_blank"><?php echo $right; ?></a></div>
                                                        <div>Rear: <a href="<?php echo $rearView; ?>" target="_blank"><?php echo $rear; ?></a></div>
                                                        <div>Left: <a href="<?php echo $leftView; ?>" target="_blank"><?php echo $left; ?></a></div>
                                                        <?php

                                                        for ($i = 0; $i < count($dissect); $i++) {
                                                            echo '<div>Landmark ' . $i + 1 . ': <a href="' . $root . $dissect[$i] . '" target="_blank">' . $dissect[$i] . '</a></div>';
                                                        }

                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-light d-block rounded-2 shadow-sm col">
                        <div class="p-3">
                            <div>
                                <h1 class="fw-bold">Tasks</h1>
                            </div>
                            <hr>
                            <div class="d-flex flex-column">
                                <div class="list-group gap-1">
                                    <?php

                                    $tasksLists = $conn->prepare("SELECT id, user_id, supervisor, branch, tasks, status, description, created FROM tasks WHERE user_id = :user_id AND branch = :branch");
                                    $tasksLists->bindParam(":user_id", $user_id);
                                    $tasksLists->bindParam(":branch", $branch);
                                    $tasksLists->execute();

                                    $fetchTasks = $tasksLists->fetchAll(PDO::FETCH_OBJ);

                                    if ($fetchTasks) {
                                        $counter = 1;
                                        foreach ($fetchTasks as $tasks) {
                                            $id = $tasks->id;
                                            $supervisor = $tasks->supervisor;
                                            $branch = $tasks->branch;
                                            $task = $tasks->tasks;
                                            $status = $tasks->status;
                                            $desc = $tasks->description;
                                            $created = $tasks->created;

                                            $target = 100 - $status;

                                            $timezone = new DateTimeZone('Asia/Manila');

                                            // Create DateTime objects for the created date and the current date
                                            $createdDate = new DateTime($created, $timezone);
                                            $currentDate = new DateTime('now', $timezone); // current date and time
                                            $interval = $currentDate->diff($createdDate); // calculate the difference

                                            if ($interval->d == 0) {
                                                // If created today, display minutes or hours
                                                if ($interval->h >= 1) {
                                                    // Created in the past few hours
                                                    $timeAgo = $interval->h . ' hour' . ($interval->h > 1 ? 's' : '') . ' ago';
                                                } elseif ($interval->i >= 1) {
                                                    // Created in the past few minutes
                                                    $timeAgo = $interval->i . ' minute' . ($interval->i > 1 ? 's' : '') . ' ago';
                                                } else {
                                                    // Created less than a minute ago
                                                    $timeAgo = 'Just now';
                                                }
                                            } elseif (
                                                $interval->d >= 1 && $interval->d < 7
                                            ) {
                                                $timeAgo = $interval->d . ' day' . ($interval->d > 1 ? 's' : '') . ' ago';
                                            } elseif (
                                                $interval->d >= 7 && $interval->d < 30
                                            ) {
                                                $weeks = floor($interval->d / 7); // Calculate the number of weeks
                                                $timeAgo = $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
                                            } elseif ($interval->m >= 1) {
                                                $timeAgo = $interval->m . ' month' . ($interval->m > 1 ? 's' : '') . ' ago';
                                            } else {
                                                $timeAgo = $interval->y . ' year' . ($interval->y > 1 ? 's' : '') . ' ago';
                                            }

                                            $progressColor = $status;

                                            if (isset($progressColor)) {
                                                if ($progressColor == 0) {
                                                    $taskContentBackground = "bg-light";
                                                    $progressBarColor = 'bg-secondary';
                                                } else if ($progressColor <= 33) {
                                                    $taskContentBackground = "bg-light";
                                                    $progressBarColor = 'bg-danger';
                                                } else if ($progressColor <= 66) {
                                                    $taskContentBackground = "bg-light";
                                                    $progressBarColor = 'bg-warning';
                                                } else {
                                                    if ($progressColor == 100) {
                                                        $taskContentBackground = "bg-success-subtle";
                                                        $progressBarColor = 'bg-success';
                                                    } else {
                                                        $taskContentBackground = "bg-light";
                                                        $progressBarColor = 'bg-primary';
                                                    }
                                                }
                                            }
                                    ?>
                                            <a class="list-group-item list-group-item-action <?php echo $taskContentBackground ?>">
                                                <div class="d-flex w-100 justify-content-between gap-md-5">
                                                    <h5 class="mb-1 text-primary icon-link icon-link-hover text-decoration-underline" data-bs-toggle="modal" data-bs-target="#task_<?php echo $id ?>" style="cursor:pointer; <?php echo strlen($task) > 35 ? 'font-size: 1.1rem;' : '' ?>"><?php echo $counter . '. ' ?><?php echo $task ?> <i class="bi bi-arrow-right-short mb-1"></i></h5>
                                                    <small><?php echo $timeAgo ?></small>
                                                </div>
                                                <p class="my-2"><span class="fw-bold">Note: </span><?php echo $desc ? $desc : 'No Description.' ?></p>
                                                <?php

                                                if ($status == 100) {
                                                    echo '<h4 class="text-success fw-bold text-uppercase">Completed</h4>';
                                                } else {
                                                ?>
                                                    <div class="progress mt-3 mb-1" role="progressbar" aria-label="Animated striped example" aria-valuenow="<?php echo $status ?>" aria-valuemin="0" aria-valuemax="100">
                                                        <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $progressBarColor ?>" style="width: <?php echo $status ?>%"><?php echo $status ?>%</div>
                                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: <?php echo $target ?>%">Remaining <?php echo $target ?>%</div>
                                                    </div>
                                                <?php
                                                }
                                                ?>
                                            </a>
                                        <?php
                                            $counter++;
                                        }
                                    } else {
                                        ?>
                                        <a class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#task1" style="cursor:pointer">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h2 class="mb-1 text-secondary">No task for this proposal.</h2>
                                            </div>
                                        </a>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <?php
        }
    }
    ?>
    <!-- Bootstrap JavaScript -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    <!-- JQuery -->
    <script src="../lib/jquery/jquery-3.7.1.min.js"></script>
    <!-- Alerts -->
    <script src="../lib/sweetalert/dist/sweetalert2.all.min.js"></script>
    <!-- AUTO LOGOUT -->
    <script src="js/autoLogout.js"></script>

    <script>
        $(document).on("submit", 'form[id^="updateTask_"]', function(e) {
            e.preventDefault();

            const updateProgress = $(this).serialize();
            const saveBtn = document.querySelector("button[id^='save_']");
            const cancelBtn = document.querySelector("button[id^='cancel_']");

            const modalId = $(this).closest('.modal').attr('id');

            $.ajax({
                type: "POST",
                url: "functions/updateTask.php",
                data: updateProgress,
                success: function(response) {
                    console.log(response)
                    switch (response) {
                        case "updated":
                            Swal.fire({
                                icon: "success",
                                iconColor: "#28a745",
                                title: "Updated successfully",
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                                willClose: () => {
                                    console.log("Closing modal after success"); // Debugging: log when closing
                                    if (modalId) {
                                        let modalElement = document.getElementById(modalId);
                                        if (modalElement) {
                                            modalElement.setAttribute('inert', 'true');
                                            var modal = bootstrap.Modal.getInstance(modalElement);
                                            modal.hide();
                                            console.log("Modal should be hidden now");
                                        }
                                    }
                                },
                                customClass: {
                                    popup: 'small-alert',
                                    title: 'small-title',
                                    content: 'small-content'
                                }
                            }).then(() => {
                                location.reload();
                            })
                            break;
                        default:
                            Swal.fire({
                                icon: "error",
                                title: "Something went wrong.",
                                text: "Please try again.",
                                confirmButtonText: "Try again",
                                confirmButtonColor: "#d33",
                            }).then(() => {
                                console.log("Closing modal after error in default case"); // Debugging: log when closing
                                if (modalId) {
                                    let modalElement = document.getElementById(modalId);
                                    if (modalElement) {
                                        modalElement.setAttribute('inert', 'true');
                                        var modal = bootstrap.Modal.getInstance(modalElement);
                                        modal.hide();
                                    }
                                }
                            });

                    }
                }
            })
        })
    </script>
</body>

</html>