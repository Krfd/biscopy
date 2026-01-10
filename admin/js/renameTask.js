let currentSaveBtn = null;
const taskInput = document.querySelectorAll(".task");
const desc = document.querySelectorAll(".desc");
// const renameBtn = document.querySelectorAll(".rename");

function renameTask(taskId, branch) {
  const task = document.getElementById("branch_" + branch + "_task_" + taskId);
  const description = document.getElementById(
    "branch_" + branch + "_desc_" + taskId
  );
  const taskContainer = document.getElementById(
    "taskContainer_" + taskId + "_branch_" + branch
  );
  const renameTaskBtn = document.getElementById(
    "taskButton_" + taskId + "_branch_" + branch
  );
  const moveTaskBtn = document.getElementById(
    "moveButton_" + taskId + "_branch_" + branch
  );
  const removeTaskBtn = document.getElementById(
    "removeTaskButton_" + taskId + "_branch_" + branch
  );
  const month = document.getElementById("month_" + taskId);
  const day = document.getElementById("day_" + taskId);
  const year = document.getElementById("year_" + taskId);
  month.disabled = false;
  day.disabled = false;
  year.disabled = false;

  let initialTaskValue = task.value;
  let initialDescription = description.value;
  let initialMonth = month.value;
  let initialDay = day.value;
  let initialYear = year.value;

  taskInput.forEach((input) => {
    if (input !== task) {
      input.disabled = true;
      description.disabled = true;

      const correspondingRenameBtn = document.querySelector(
        `#taskButton_${input.id.split("_")[2]}_branch_${branch}`
      );

      if (correspondingRenameBtn) {
        correspondingRenameBtn.disabled = false;
        moveTaskBtn.disabled = false;
        removeTaskBtn.disabled = false;
      }
    }

    input.addEventListener("input", (e) => {
      e.target.value = e.target.value.replace(/[^a-zA-Z.,\s]/g, "");
    });
    description.addEventListener("input", (e) => {
      e.target.value = e.target.value.replace(/[^a-zA-Z.,\s]/g, "");
    });
  });

  if (currentSaveBtn && currentSaveBtn !== taskContainer.firstChild) {
    currentSaveBtn.remove();
    currentSaveBtn = null;
  }

  task.disabled = false;
  task.focus();
  description.disabled = false;
  description.focus();
  const desc_length = description.value.length;
  description.setSelectionRange(desc_length, desc_length);
  renameTaskBtn.disabled = true;
  moveTaskBtn.disabled = true;
  removeTaskBtn.disabled = true;

  // Check if save button already exists in the task container
  let existingSaveBtn = taskContainer.querySelector(".btn-success");
  if (!existingSaveBtn) {
    const saveBtn = document.createElement("button");
    saveBtn.classList.add("btn", "btn-sm", "btn-success");
    saveBtn.setAttribute("type", "submit");
    saveBtn.innerHTML = '<i class="bi bi-check"></i>';
    saveBtn.setAttribute("data-bs-toggle", "tooltip");
    saveBtn.setAttribute("title", "Save task");
    // Initialize tooltip
    let tooltipInstance;
    tooltipInstance = new bootstrap.Tooltip(saveBtn);
    taskContainer.insertBefore(saveBtn, taskContainer.firstChild);

    // Delay adding event listener to avoid immediate trigger
    setTimeout(() => {
      document.addEventListener("click", handleClickOutside);
    }, 0);

    function handleClickOutside(event) {
      if (
        task.contains(event.target) ||
        description.contains(event.target) ||
        event.target === saveBtn ||
        month.contains(event.target) ||
        day.contains(event.target) ||
        year.contains(event.target)
      ) {
        return;
      }

      if (!taskContainer.contains(event.target) && event.target !== saveBtn) {
        task.value = initialTaskValue;
        description.value = initialDescription;
        // Reset date selects
        month.value = initialMonth;
        day.value = initialDay;
        year.value = initialYear;

        saveBtn.remove();
        task.disabled = true;
        description.disabled = true;
        renameTaskBtn.disabled = false;
        moveTaskBtn.disabled = false;
        removeTaskBtn.disabled = false;
        document.removeEventListener("click", handleClickOutside);
        task.removeEventListener("focus", handleInputFocus);
        description.removeEventListener("focus", handleInputFocus);
        month.disabled = true;
        day.disabled = true;
        year.disabled = true;
      }
    }

    function handleInputFocus(event) {
      // Prevent removing the save button if focus is on either task or description input
      if (currentSaveBtn) {
        currentSaveBtn.classList.add("focus"); // Optional: can add a class to indicate focus if needed
      }
    }

    saveBtn.addEventListener("click", function (e) {
      e.preventDefault();
      e.stopPropagation();

      const newTaskName = task.value;
      const newDescription = description.value;

      // WARNING IF EMPTY
      if (!newTaskName.trim()) {
        Swal.fire({
          icon: "warning",
          title: "Task name cannot be empty!",
          confirmButtonText: "OKAY",
          confirmButtonColor: "#d33",
          iconColor: "#dc3545",
        }).then(() => {
          location.reload();
        });
        return;
      }
      // WARNING IF EMPTY
      if (!newDescription.trim()) {
        Swal.fire({
          icon: "warning",
          title: "Description cannot be empty!",
          confirmButtonText: "OKAY",
          confirmButtonColor: "#d33",
          iconColor: "#dc3545",
        }).then(() => {
          location.reload();
        });
        return;
      }

      Swal.fire({
        title: "Update this task?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes",
        confirmButtonColor: "#45eb45",
        cancelButtonText: "Cancel",
        cancelButtonColor: "#dc3545",
      }).then((res) => {
        if (res.isConfirmed) {
          $.ajax({
            type: "POST",
            url: "./function/renameTasks.php",
            data: {
              taskId: taskId,
              taskInput: newTaskName,
              descInput: newDescription,
              month: month.value,
              day: day.value,
              year: year.value,
            },
            success: function (response) {
              console.log("Server response:" + response);
              if (response.trim() === "updated") {
                Swal.fire({
                  icon: "success",
                  timer: 2000,
                  iconColor: "#28a745",
                  title: "Task has been updated",
                  showConfirmButton: false,
                  timerProgressBar: true,
                  allowOutsideClick: false,
                }).then(() => {
                  location.reload();
                });
              } else {
                Swal.fire({
                  icon: "error",
                  title: response,
                  iconColor: "#dc3545",
                }).then(() => {
                  location.reload();
                });
              }
            },
            error: function (xhr, status, error) {
              console.error("AJAX Error: ", error);
              Swal.fire({
                icon: "error",
                title: "An error occurred while renaming the task.",
                iconColor: "#dc3545",
              });
            },
          });
        } else {
          task.value = initialTaskValue;
          description.value = initialDescription;

          if (tooltipInstance) {
            tooltipInstance.dispose(); // Remove the tooltip
          }
        }
      });

      saveBtn.remove();
      task.disabled = true;
      description.disabled = true;
      renameTaskBtn.disabled = false;
      moveTaskBtn.disabled = false;
      removeTaskBtn.disabled = false;
      // month.disabled = true;
      // day.disabled = true;
      // year.disabled = true;

      document.removeEventListener("mousedown", handleClickOutside);
      task.removeEventListener("focus", handleInputFocus);
      description.removeEventListener("focus", handleInputFocus);
      month.addEventListener("click", handleClickOutside);
      day.addEventListener("click", handleClickOutside);
      year.addEventListener("click", handleClickOutside);
    });
  }
}
